<?php
class User
{
    private $conn;
    public function __construct($conn) { $this->conn = $conn; }

    public function chercherParEmail($email) {
        $sql = "SELECT * FROM users WHERE email = ?";
        $request = $this->conn->prepare($sql);
        $request->execute([$email]);
        return $request->fetch(PDO::FETCH_ASSOC);
    }
    public function chercherParId($id) {
        $sql = "SELECT * FROM users WHERE id = ?";
        $request = $this->conn->prepare($sql);
        $request->execute([$id]);
        return $request->fetch(PDO::FETCH_ASSOC);
    }
    public function emailExiste($email) {
        $sql = "SELECT id FROM users WHERE email = ?";
        $request = $this->conn->prepare($sql);
        $request->execute([$email]);
        return $request->fetch();
    }
    public function ajouter($firstName, $lastName, $email, $password, $role) {
        $sql = "INSERT INTO users (first_name, last_name, email, password, role) VALUES (?, ?, ?, ?, ?)";
        $request = $this->conn->prepare($sql);
        return $request->execute([$firstName, $lastName, $email, $password, $role]);
    }
    public function modifier($id, $firstName, $lastName, $email) {
        $sql = "UPDATE users SET first_name = ?, last_name = ?, email = ? WHERE id = ? AND role = 'User'";
        $request = $this->conn->prepare($sql);
        return $request->execute([$firstName, $lastName, $email, $id]);
    }
    public function modifierAvecMdp($id, $firstName, $lastName, $email, $password) {
        $sql = "UPDATE users SET first_name = ?, last_name = ?, email = ?, password = ? WHERE id = ? AND role = 'User'";
        $request = $this->conn->prepare($sql);
        return $request->execute([$firstName, $lastName, $email, $password, $id]);
    }
    public function supprimer($id) {
        $sql = "DELETE FROM users WHERE id = ? AND role = 'User'";
        $request = $this->conn->prepare($sql);
        return $request->execute([$id]);
    }
    public function compter() {
        $sql = "SELECT COUNT(*) FROM users WHERE role = 'User'";
        $result = $this->conn->query($sql);
        return $result->fetchColumn();
    }
    public function compterBloques() {
        $sql = "SELECT COUNT(*) FROM users WHERE is_blocked = 1";
        $result = $this->conn->query($sql);
        return $result->fetchColumn();
    }
    public function compterUtilisateurs($search, $filter) {
        $sql = "SELECT COUNT(*) FROM users WHERE role = 'User'";
        $params = [];
        if ($search != "") {
            $sql = $sql . " AND (first_name LIKE ? OR last_name LIKE ? OR email LIKE ?)";
            $like = "%" . $search . "%";
            $params[] = $like; $params[] = $like; $params[] = $like;
        }
        if ($filter == "active") { $sql = $sql . " AND is_blocked = 0"; }
        if ($filter == "blocked") { $sql = $sql . " AND is_blocked = 1"; }
        $request = $this->conn->prepare($sql);
        $request->execute($params);
        return $request->fetchColumn();
    }
    public function tousLesUtilisateurs($search, $filter, $limit, $offset) {
        $sql = "SELECT u.*, p.avatar AS avatar_path FROM users u LEFT JOIN profiles p ON p.user_id = u.id WHERE u.role = 'User'";
        $params = [];
        if ($search != "") {
            $sql = $sql . " AND (u.first_name LIKE ? OR u.last_name LIKE ? OR u.email LIKE ?)";
            $like = "%" . $search . "%";
            $params[] = $like; $params[] = $like; $params[] = $like;
        }
        if ($filter == "active") { $sql = $sql . " AND u.is_blocked = 0"; }
        if ($filter == "blocked") { $sql = $sql . " AND u.is_blocked = 1"; }
        $sql = $sql . " ORDER BY u.created_at DESC LIMIT " . $limit . " OFFSET " . $offset;
        $request = $this->conn->prepare($sql);
        $request->execute($params);
        return $request->fetchAll(PDO::FETCH_ASSOC);
    }
    public function changerBlocage($id, $blocked) {
        $sql = "UPDATE users SET is_blocked = ? WHERE id = ? AND role = 'User'";
        $request = $this->conn->prepare($sql);
        return $request->execute([$blocked, $id]);
    }
    public function changerMotDePasse($id, $hash) {
        $sql = "UPDATE users SET password = ? WHERE id = ?";
        $request = $this->conn->prepare($sql);
        return $request->execute([$hash, $id]);
    }
    public function skillsParUtilisateur($id) {
        $sql = "SELECT * FROM skills WHERE user_id = ? ORDER BY name";
        $request = $this->conn->prepare($sql);
        $request->execute([$id]);
        return $request->fetchAll(PDO::FETCH_ASSOC);
    }
    public function getProfile($id) {
        $sql = "SELECT * FROM profiles WHERE user_id = ?";
        $request = $this->conn->prepare($sql);
        $request->execute([$id]);
        return $request->fetch(PDO::FETCH_ASSOC);
    }
    public function saveProfile($id, $bio, $location, $phone, $avatar) {
        $existing = $this->getProfile($id);
        if ($existing) {
            $sql = "UPDATE profiles SET bio = ?, location = ?, phone = ?, avatar = ? WHERE user_id = ?";
            $request = $this->conn->prepare($sql);
            return $request->execute([$bio, $location, $phone, $avatar, $id]);
        }
        $sql = "INSERT INTO profiles (user_id, bio, location, phone, avatar) VALUES (?, ?, ?, ?, ?)";
        $request = $this->conn->prepare($sql);
        return $request->execute([$id, $bio, $location, $phone, $avatar]);
    }
}