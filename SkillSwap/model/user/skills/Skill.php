<?php
class Skill
{
    private $conn;
    public function __construct($conn) { $this->conn = $conn; }

    public function compter($search, $category, $level, $active) {
        $sql = "SELECT COUNT(*) FROM skills s JOIN users u ON s.user_id=u.id WHERE 1=1";
        $p = [];
        if ($search != "") {
            $sql .= " AND (s.name LIKE ? OR s.description LIKE ? OR u.first_name LIKE ? OR u.last_name LIKE ?)";
            $l = "%$search%"; $p = [$l,$l,$l,$l];
        }
        if ($category > 0) { $sql .= " AND s.category_id=?"; $p[] = $category; }
        if ($level != "")  { $sql .= " AND s.level=?";       $p[] = $level; }
        if ($active == "active")   $sql .= " AND s.is_active=1";
        if ($active == "inactive") $sql .= " AND s.is_active=0";
        $r = $this->conn->prepare($sql); $r->execute($p); return $r->fetchColumn();
    }
    public function tousLesSkills($search, $category, $level, $active, $limit, $offset) {
        $sql = "SELECT s.*, u.first_name AS owner_first, u.last_name AS owner_last,
                       u.id AS owner_id, c.name AS category_name
                FROM skills s JOIN users u ON s.user_id=u.id
                LEFT JOIN categories c ON s.category_id=c.id WHERE 1=1";
        $p = [];
        if ($search != "") {
            $sql .= " AND (s.name LIKE ? OR s.description LIKE ? OR u.first_name LIKE ? OR u.last_name LIKE ?)";
            $l = "%$search%"; $p = [$l,$l,$l,$l];
        }
        if ($category > 0) { $sql .= " AND s.category_id=?"; $p[] = $category; }
        if ($level != "")  { $sql .= " AND s.level=?";       $p[] = $level; }
        if ($active == "active")   $sql .= " AND s.is_active=1";
        if ($active == "inactive") $sql .= " AND s.is_active=0";
        $sql .= " ORDER BY s.created_at DESC LIMIT $limit OFFSET $offset";
        $r = $this->conn->prepare($sql); $r->execute($p);
        return $r->fetchAll(PDO::FETCH_ASSOC);
    }
    public function detail($id) {
        $sql = "SELECT s.*, u.first_name AS owner_first, u.last_name AS owner_last,
                       u.id AS owner_id, u.email AS owner_email, c.name AS category_name
                FROM skills s JOIN users u ON s.user_id=u.id
                LEFT JOIN categories c ON s.category_id=c.id WHERE s.id=?";
        $r = $this->conn->prepare($sql); $r->execute([$id]);
        return $r->fetch(PDO::FETCH_ASSOC);
    }
    public function categories() { return $this->conn->query("SELECT * FROM categories ORDER BY name")->fetchAll(PDO::FETCH_ASSOC); }
    public function compterTotal() { return $this->conn->query("SELECT COUNT(*) FROM skills")->fetchColumn(); }
    public function changerStatut($id, $active) {
        $r = $this->conn->prepare("UPDATE skills SET is_active=? WHERE id=?");
        return $r->execute([$active, $id]);
    }
    public function supprimer($id) {
        $r = $this->conn->prepare("DELETE FROM skills WHERE id=?");
        return $r->execute([$id]);
    }
    public function browse($search, $category, $level, $excludeUserId, $limit, $offset) {
        $sql = "SELECT s.*, u.first_name AS owner_first, u.last_name AS owner_last,
                       u.id AS owner_id, c.name AS category_name, p.avatar AS owner_avatar
                FROM skills s JOIN users u ON s.user_id=u.id
                LEFT JOIN categories c ON s.category_id=c.id
                LEFT JOIN profiles p ON p.user_id=u.id
                WHERE s.is_active=1 AND s.user_id<>?";
        $p = [$excludeUserId];
        if ($search != "") {
            $sql .= " AND (s.name LIKE ? OR s.description LIKE ? OR u.first_name LIKE ? OR u.last_name LIKE ?)";
            $l = "%$search%"; $p = array_merge($p, [$l,$l,$l,$l]);
        }
        if ($category > 0) { $sql .= " AND s.category_id=?"; $p[] = $category; }
        if ($level != "")  { $sql .= " AND s.level=?";       $p[] = $level; }
        $sql .= " ORDER BY s.created_at DESC LIMIT $limit OFFSET $offset";
        $r = $this->conn->prepare($sql); $r->execute($p);
        return $r->fetchAll(PDO::FETCH_ASSOC);
    }
    public function compterBrowse($search, $category, $level, $excludeUserId) {
        $sql = "SELECT COUNT(*) FROM skills s JOIN users u ON s.user_id=u.id WHERE s.is_active=1 AND s.user_id<>?";
        $p = [$excludeUserId];
        if ($search != "") {
            $sql .= " AND (s.name LIKE ? OR s.description LIKE ? OR u.first_name LIKE ? OR u.last_name LIKE ?)";
            $l = "%$search%"; $p = array_merge($p, [$l,$l,$l,$l]);
        }
        if ($category > 0) { $sql .= " AND s.category_id=?"; $p[] = $category; }
        if ($level != "")  { $sql .= " AND s.level=?";       $p[] = $level; }
        $r = $this->conn->prepare($sql); $r->execute($p); return $r->fetchColumn();
    }
    public function mesSkills($userId) {
        $sql = "SELECT s.*, c.name AS category_name FROM skills s
                LEFT JOIN categories c ON s.category_id=c.id
                WHERE s.user_id=? ORDER BY s.created_at DESC";
        $r = $this->conn->prepare($sql); $r->execute([$userId]);
        return $r->fetchAll(PDO::FETCH_ASSOC);
    }
    public function skillsActifsParUtilisateur($userId) {
        $r = $this->conn->prepare("SELECT * FROM skills WHERE user_id=? AND is_active=1 ORDER BY name");
        $r->execute([$userId]); return $r->fetchAll(PDO::FETCH_ASSOC);
    }
    public function creer($userId, $name, $description, $categoryId, $level) {
        $r = $this->conn->prepare("INSERT INTO skills (user_id,name,description,category_id,level,is_active)
                                   VALUES (?,?,?,?,?,1)");
        return $r->execute([$userId, $name, $description, $categoryId, $level]);
    }
    public function modifierPourUser($id, $userId, $name, $description, $categoryId, $level) {
        $r = $this->conn->prepare("UPDATE skills SET name=?,description=?,category_id=?,level=?
                                   WHERE id=? AND user_id=?");
        return $r->execute([$name, $description, $categoryId, $level, $id, $userId]);
    }
    public function supprimerPourUser($id, $userId) {
        $r = $this->conn->prepare("DELETE FROM skills WHERE id=? AND user_id=?");
        return $r->execute([$id, $userId]);
    }
}