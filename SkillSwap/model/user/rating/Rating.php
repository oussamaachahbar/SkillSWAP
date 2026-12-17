<?php
class Rating
{
    private $conn;
    public function __construct($conn) { $this->conn = $conn; }

    public function compterCommentairesTotal() {
        return $this->conn->query("SELECT COUNT(*) FROM ratings WHERE comment IS NOT NULL AND comment<>''")->fetchColumn();
    }
    public function compterVisibles() {
        return $this->conn->query("SELECT COUNT(*) FROM ratings WHERE is_hidden=0 AND comment IS NOT NULL AND comment<>''")->fetchColumn();
    }
    public function moyenneGenerale() {
        $v = $this->conn->query("SELECT AVG(rating) FROM ratings")->fetchColumn();
        return $v ? round($v, 1) : 0;
    }
    public function compterCommentaires($filter, $search) {
        $sql = "SELECT COUNT(*) FROM ratings r
                JOIN users a ON r.rater_id=a.id
                JOIN users b ON r.reviewed_user_id=b.id WHERE 1=1";
        $p = [];
        if ($filter == "visible") $sql .= " AND r.is_hidden=0";
        if ($filter == "hidden")  $sql .= " AND r.is_hidden=1";
        if ($search != "") {
            $sql .= " AND (a.first_name LIKE ? OR a.last_name LIKE ? OR b.first_name LIKE ? OR r.comment LIKE ?)";
            $l = "%$search%"; $p = [$l,$l,$l,$l];
        }
        $r = $this->conn->prepare($sql); $r->execute($p); return $r->fetchColumn();
    }
    public function tousLesCommentaires($filter, $search, $limit, $offset) {
        $sql = "SELECT r.*, a.first_name AS auteur, a.last_name AS auteur_nom, b.first_name AS cible
                FROM ratings r JOIN users a ON r.rater_id=a.id JOIN users b ON r.reviewed_user_id=b.id WHERE 1=1";
        $p = [];
        if ($filter == "visible") $sql .= " AND r.is_hidden=0";
        if ($filter == "hidden")  $sql .= " AND r.is_hidden=1";
        if ($search != "") {
            $sql .= " AND (a.first_name LIKE ? OR a.last_name LIKE ? OR b.first_name LIKE ? OR r.comment LIKE ?)";
            $l = "%$search%"; $p = [$l,$l,$l,$l];
        }
        $sql .= " ORDER BY r.created_at DESC LIMIT $limit OFFSET $offset";
        $r = $this->conn->prepare($sql); $r->execute($p);
        return $r->fetchAll(PDO::FETCH_ASSOC);
    }
    public function masquer($id)  { $r = $this->conn->prepare("UPDATE ratings SET is_hidden=1 WHERE id=?"); return $r->execute([$id]); }
    public function retablir($id) { $r = $this->conn->prepare("UPDATE ratings SET is_hidden=0 WHERE id=?"); return $r->execute([$id]); }
    public function parUtilisateur($id) {
        $r = $this->conn->prepare("SELECT r.*, a.first_name AS auteur FROM ratings r
                                   JOIN users a ON r.rater_id=a.id
                                   WHERE r.reviewed_user_id=? ORDER BY r.created_at DESC");
        $r->execute([$id]); return $r->fetchAll(PDO::FETCH_ASSOC);
    }
    public function moyennePourUtilisateur($id) {
        $r = $this->conn->prepare("SELECT AVG(rating) FROM ratings WHERE reviewed_user_id=? AND is_hidden=0");
        $r->execute([$id]); $v = $r->fetchColumn();
        return $v ? round($v, 1) : 0;
    }
    public function dejaNote($ex, $rater) {
        $r = $this->conn->prepare("SELECT id FROM ratings WHERE exchange_id=? AND rater_id=?");
        $r->execute([$ex, $rater]); return $r->fetch();
    }
    public function ajouter($ex, $rater, $reviewed, $rating, $comment) {
        $r = $this->conn->prepare("INSERT INTO ratings (exchange_id,rater_id,reviewed_user_id,rating,comment) VALUES (?,?,?,?,?)");
        return $r->execute([$ex, $rater, $reviewed, $rating, $comment]);
    }
}