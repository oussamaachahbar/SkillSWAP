<?php
class Rating
{
    private $conn;
    public function __construct($conn) { $this->conn = $conn; }
    public function compterCommentairesTotal() {
        $sql = "SELECT COUNT(*) FROM ratings WHERE comment IS NOT NULL AND comment <> ''";
        $result = $this->conn->query($sql);
        return $result->fetchColumn();
    }
    public function compterVisibles() {
        $sql = "SELECT COUNT(*) FROM ratings WHERE is_hidden = 0 AND comment IS NOT NULL AND comment <> ''";
        $result = $this->conn->query($sql);
        return $result->fetchColumn();
    }
    public function moyenneGenerale() {
        $sql = "SELECT AVG(rating) FROM ratings";
        $result = $this->conn->query($sql);
        $value = $result->fetchColumn();
        if (!$value) { return 0; }
        return round($value, 1);
    }
    public function compterCommentaires($filter, $search) {
        $sql = "SELECT COUNT(*) FROM ratings r JOIN users a ON r.rater_id = a.id JOIN users b ON r.reviewed_user_id = b.id WHERE 1=1";
        $params = [];
        if ($filter == "visible") { $sql = $sql . " AND r.is_hidden = 0"; }
        if ($filter == "hidden") { $sql = $sql . " AND r.is_hidden = 1"; }
        if ($search != "") {
            $sql = $sql . " AND (a.first_name LIKE ? OR a.last_name LIKE ? OR b.first_name LIKE ? OR r.comment LIKE ?)";
            $like = "%" . $search . "%";
            $params[] = $like; $params[] = $like; $params[] = $like; $params[] = $like;
        }
        $request = $this->conn->prepare($sql);
        $request->execute($params);
        return $request->fetchColumn();
    }
    public function tousLesCommentaires($filter, $search, $limit, $offset) {
        $sql = "SELECT r.*, a.first_name AS auteur, a.last_name AS auteur_nom, b.first_name AS cible FROM ratings r JOIN users a ON r.rater_id = a.id JOIN users b ON r.reviewed_user_id = b.id WHERE 1=1";
        $params = [];
        if ($filter == "visible") { $sql = $sql . " AND r.is_hidden = 0"; }
        if ($filter == "hidden") { $sql = $sql . " AND r.is_hidden = 1"; }
        if ($search != "") {
            $sql = $sql . " AND (a.first_name LIKE ? OR a.last_name LIKE ? OR b.first_name LIKE ? OR r.comment LIKE ?)";
            $like = "%" . $search . "%";
            $params[] = $like; $params[] = $like; $params[] = $like; $params[] = $like;
        }
        $sql = $sql . " ORDER BY r.created_at DESC LIMIT " . $limit . " OFFSET " . $offset;
        $request = $this->conn->prepare($sql);
        $request->execute($params);
        return $request->fetchAll(PDO::FETCH_ASSOC);
    }
    public function masquer($id) {
        $sql = "UPDATE ratings SET is_hidden = 1 WHERE id = ?";
        $request = $this->conn->prepare($sql);
        return $request->execute([$id]);
    }
    public function retablir($id) {
        $sql = "UPDATE ratings SET is_hidden = 0 WHERE id = ?";
        $request = $this->conn->prepare($sql);
        return $request->execute([$id]);
    }
    public function parUtilisateur($id) {
        $sql = "SELECT r.*, a.first_name AS auteur FROM ratings r JOIN users a ON r.rater_id = a.id WHERE r.reviewed_user_id = ? ORDER BY r.created_at DESC";
        $request = $this->conn->prepare($sql);
        $request->execute([$id]);
        return $request->fetchAll(PDO::FETCH_ASSOC);
    }
}