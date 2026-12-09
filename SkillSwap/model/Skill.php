<?php
class Skill
{
    private $conn;
    public function __construct($conn) { $this->conn = $conn; }
    public function compter($search, $category, $level, $active) {
        $sql = "SELECT COUNT(*) FROM skills s JOIN users u ON s.user_id = u.id WHERE 1=1";
        $params = [];
        if ($search != "") {
            $sql = $sql . " AND (s.name LIKE ? OR s.description LIKE ? OR u.first_name LIKE ? OR u.last_name LIKE ?)";
            $like = "%" . $search . "%";
            $params[] = $like; $params[] = $like; $params[] = $like; $params[] = $like;
        }
        if ($category > 0) { $sql = $sql . " AND s.category_id = ?"; $params[] = $category; }
        if ($level != "") { $sql = $sql . " AND s.level = ?"; $params[] = $level; }
        if ($active == "active") { $sql = $sql . " AND s.is_active = 1"; }
        if ($active == "inactive") { $sql = $sql . " AND s.is_active = 0"; }
        $request = $this->conn->prepare($sql);
        $request->execute($params);
        return $request->fetchColumn();
    }
    public function tousLesSkills($search, $category, $level, $active, $limit, $offset) {
        $sql = "SELECT s.*, u.first_name AS owner_first, u.last_name AS owner_last, u.id AS owner_id, c.name AS category_name FROM skills s JOIN users u ON s.user_id = u.id LEFT JOIN categories c ON s.category_id = c.id WHERE 1=1";
        $params = [];
        if ($search != "") {
            $sql = $sql . " AND (s.name LIKE ? OR s.description LIKE ? OR u.first_name LIKE ? OR u.last_name LIKE ?)";
            $like = "%" . $search . "%";
            $params[] = $like; $params[] = $like; $params[] = $like; $params[] = $like;
        }
        if ($category > 0) { $sql = $sql . " AND s.category_id = ?"; $params[] = $category; }
        if ($level != "") { $sql = $sql . " AND s.level = ?"; $params[] = $level; }
        if ($active == "active") { $sql = $sql . " AND s.is_active = 1"; }
        if ($active == "inactive") { $sql = $sql . " AND s.is_active = 0"; }
        $sql = $sql . " ORDER BY s.created_at DESC LIMIT " . $limit . " OFFSET " . $offset;
        $request = $this->conn->prepare($sql);
        $request->execute($params);
        return $request->fetchAll(PDO::FETCH_ASSOC);
    }
    public function detail($id) {
        $sql = "SELECT s.*, u.first_name AS owner_first, u.last_name AS owner_last, u.id AS owner_id, u.email AS owner_email, c.name AS category_name FROM skills s JOIN users u ON s.user_id = u.id LEFT JOIN categories c ON s.category_id = c.id WHERE s.id = ?";
        $request = $this->conn->prepare($sql);
        $request->execute([$id]);
        return $request->fetch(PDO::FETCH_ASSOC);
    }
    public function categories() {
        $sql = "SELECT * FROM categories ORDER BY name";
        $result = $this->conn->query($sql);
        return $result->fetchAll(PDO::FETCH_ASSOC);
    }
    public function compterTotal() {
        $sql = "SELECT COUNT(*) FROM skills";
        $result = $this->conn->query($sql);
        return $result->fetchColumn();
    }
    public function changerStatut($id, $active) {
        $sql = "UPDATE skills SET is_active = ? WHERE id = ?";
        $request = $this->conn->prepare($sql);
        return $request->execute([$active, $id]);
    }
    public function supprimer($id) {
        $sql = "DELETE FROM skills WHERE id = ?";
        $request = $this->conn->prepare($sql);
        return $request->execute([$id]);
    }
}