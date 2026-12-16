<?php
class User
{
    private $conn;
    public function __construct($conn) { $this->conn = $conn; }

    public function chercherParEmail($email) {
        $r = $this->conn->prepare("SELECT * FROM users WHERE email = ?");
        $r->execute([$email]); return $r->fetch(PDO::FETCH_ASSOC);
    }
    public function chercherParId($id) {
        $r = $this->conn->prepare("SELECT * FROM users WHERE id = ?");
        $r->execute([$id]); return $r->fetch(PDO::FETCH_ASSOC);
    }
    public function emailExiste($email) {
        $r = $this->conn->prepare("SELECT id FROM users WHERE email = ?");
        $r->execute([$email]); return $r->fetch();
    }
    public function ajouter($fn, $ln, $email, $pw, $role) {
        $r = $this->conn->prepare("INSERT INTO users (first_name,last_name,email,password,role) VALUES (?,?,?,?,?)");
        return $r->execute([$fn, $ln, $email, $pw, $role]);
    }
    public function modifier($id, $fn, $ln, $email) {
        $r = $this->conn->prepare("UPDATE users SET first_name=?,last_name=?,email=? WHERE id=? AND role='User'");
        return $r->execute([$fn, $ln, $email, $id]);
    }
    public function modifierAvecMdp($id, $fn, $ln, $email, $pw) {
        $r = $this->conn->prepare("UPDATE users SET first_name=?,last_name=?,email=?,password=? WHERE id=? AND role='User'");
        return $r->execute([$fn, $ln, $email, $pw, $id]);
    }
    public function supprimer($id) {
        $r = $this->conn->prepare("DELETE FROM users WHERE id=? AND role='User'");
        return $r->execute([$id]);
    }
    public function compter() {
        return $this->conn->query("SELECT COUNT(*) FROM users WHERE role='User'")->fetchColumn();
    }
    public function compterBloques() {
        return $this->conn->query("SELECT COUNT(*) FROM users WHERE is_blocked=1")->fetchColumn();
    }
    public function compterUtilisateurs($search, $filter) {
        $sql = "SELECT COUNT(*) FROM users WHERE role='User'";
        $p = [];
        if ($search != "") {
            $sql .= " AND (first_name LIKE ? OR last_name LIKE ? OR email LIKE ?)";
            $l = "%$search%"; $p = [$l,$l,$l];
        }
        if ($filter == "active")  $sql .= " AND is_blocked=0";
        if ($filter == "blocked") $sql .= " AND is_blocked=1";
        $r = $this->conn->prepare($sql); $r->execute($p); return $r->fetchColumn();
    }
    public function tousLesUtilisateurs($search, $filter, $limit, $offset) {
        $sql = "SELECT u.*, p.avatar AS avatar_path FROM users u
                LEFT JOIN profiles p ON p.user_id=u.id WHERE u.role='User'";
        $p = [];
        if ($search != "") {
            $sql .= " AND (u.first_name LIKE ? OR u.last_name LIKE ? OR u.email LIKE ?)";
            $l = "%$search%"; $p = [$l,$l,$l];
        }
        if ($filter == "active")  $sql .= " AND u.is_blocked=0";
        if ($filter == "blocked") $sql .= " AND u.is_blocked=1";
        $sql .= " ORDER BY u.created_at DESC LIMIT $limit OFFSET $offset";
        $r = $this->conn->prepare($sql); $r->execute($p);
        return $r->fetchAll(PDO::FETCH_ASSOC);
    }
    public function changerBlocage($id, $b) {
        $r = $this->conn->prepare("UPDATE users SET is_blocked=? WHERE id=? AND role='User'");
        return $r->execute([$b, $id]);
    }
    public function changerMotDePasse($id, $hash) {
        $r = $this->conn->prepare("UPDATE users SET password=? WHERE id=?");
        return $r->execute([$hash, $id]);
    }
    public function skillsParUtilisateur($id) {
        $r = $this->conn->prepare("SELECT * FROM skills WHERE user_id=? ORDER BY name");
        $r->execute([$id]); return $r->fetchAll(PDO::FETCH_ASSOC);
    }
    public function getProfile($id) {
        $r = $this->conn->prepare("SELECT * FROM profiles WHERE user_id=?");
        $r->execute([$id]); return $r->fetch(PDO::FETCH_ASSOC);
    }
    public function saveProfile($id, $bio, $loc, $phone, $avatar) {
        if ($this->getProfile($id)) {
            $r = $this->conn->prepare("UPDATE profiles SET bio=?,location=?,phone=?,avatar=? WHERE user_id=?");
            return $r->execute([$bio, $loc, $phone, $avatar, $id]);
        }
        $r = $this->conn->prepare("INSERT INTO profiles (user_id,bio,location,phone,avatar) VALUES (?,?,?,?,?)");
        return $r->execute([$id, $bio, $loc, $phone, $avatar]);
    }
}