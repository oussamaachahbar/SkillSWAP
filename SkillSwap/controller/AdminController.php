<?php
require_once "model/User.php";
require_once "model/Rating.php";
require_once "model/Exchange.php";
require_once "model/Skill.php";

class AdminController
{
    private $conn;
    private $userModel;
    private $ratingModel;
    private $exchangeModel;
    private $skillModel;

    public function __construct($conn) {
        $this->conn = $conn;
        $this->userModel = new User($conn);
        $this->ratingModel = new Rating($conn);
        $this->exchangeModel = new Exchange($conn);
        $this->skillModel = new Skill($conn);
    }

    private function guard() {
        $loggedIn = !empty($_SESSION["user_id"]);
        $isAdmin = ($_SESSION["role"] ?? "") == "Admin";
        if (!$loggedIn || !$isAdmin) { header("Location: index.php?page=login"); exit; }
    }

    private function counters() {
        $comments = $this->ratingModel->compterVisibles();
        $skills = $this->skillModel->compterTotal();
        return ["comments" => $comments, "skills" => $skills];
    }

    private function uploadAvatar($userId) {
        if (empty($_FILES["avatar"])) { return null; }
        $file = $_FILES["avatar"];
        if ($file["error"] != 0) { return null; }
        if ($file["size"] > 2 * 1024 * 1024) { return null; }
        if (!@getimagesize($file["tmp_name"])) { return null; }
        $extension = strtolower(pathinfo($file["name"], PATHINFO_EXTENSION));
        $allowed = ["jpg", "jpeg", "png", "gif", "webp"];
        if (!in_array($extension, $allowed)) { return null; }
        $folder = dirname(__DIR__) . "/public/uploads/avatars/";
        if (!is_dir($folder)) { mkdir($folder, 0755, true); }
        $filename = "u" . $userId . "_" . time() . "." . $extension;
        $destination = $folder . $filename;
        if (!move_uploaded_file($file["tmp_name"], $destination)) { return null; }
        return "public/uploads/avatars/" . $filename;
    }

    private function deleteAvatar($path) {
        if (!$path) { return; }
        $fullPath = dirname(__DIR__) . "/" . $path;
        if (is_file($fullPath)) { @unlink($fullPath); }
    }

    public function dashboard() {
        $this->guard();
        $counters = $this->counters();
        $stats = [
            "users" => $this->userModel->compter(),
            "blocked" => $this->userModel->compterBloques(),
            "exchanges" => $this->exchangeModel->compter(),
            "pending" => $this->exchangeModel->compterDemandes("Pending"),
            "comments" => $this->ratingModel->compterCommentairesTotal(),
            "avg_rating" => $this->ratingModel->moyenneGenerale(),
            "skills" => $this->skillModel->compterTotal(),
        ];
        $daily = $this->exchangeModel->demandesRecentes(7);
        require "view/admin/dashboard.php";
    }

    public function users() {
        $this->guard();
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            csrf_check();
            $id = (int)$_POST["id"];
            $action = $_POST["action"] ?? "";
            if ($action == "block") {
                $blocked = (int)$_POST["blocked"];
                $this->userModel->changerBlocage($id, $blocked);
                if ($blocked == 1) { flash("success", "User blocked."); } else { flash("success", "User unblocked."); }
            }
            if ($action == "delete") {
                $userExchanges = $this->exchangeModel->parUtilisateur($id);
                if (count($userExchanges) > 0) { flash("error", "Cannot delete: user has exchanges."); }
                else {
                    $profile = $this->userModel->getProfile($id);
                    if ($profile && $profile["avatar"]) { $this->deleteAvatar($profile["avatar"]); }
                    $this->userModel->supprimer($id);
                    flash("success", "User deleted.");
                }
            }
            header("Location: index.php?page=users"); exit;
        }
        $search = trim($_GET["search"] ?? "");
        $filter = $_GET["filter"] ?? "all";
        $total = $this->userModel->compterUtilisateurs($search, $filter);
        list($page, $pages, $offset) = paginate($total, $_GET["p"] ?? 1, 20);
        $users = $this->userModel->tousLesUtilisateurs($search, $filter, 20, $offset);
        $counters = $this->counters();
        require "view/admin/users.php";
    }

    public function userJson($id) {
        $this->guard();
        header("Content-Type: application/json");
        $user = $this->userModel->chercherParId($id);
        if (!$user) { echo json_encode(["error" => 1]); exit; }
        $profile = $this->userModel->getProfile($id);
        if (!$profile) { $profile = []; }
        $ratings = $this->ratingModel->parUtilisateur($id);
        $avg = 0;
        if (count($ratings) > 0) {
            $sum = 0;
            foreach ($ratings as $r) { $sum = $sum + $r["rating"]; }
            $avg = round($sum / count($ratings), 1);
        }
        $skillsCount = count($this->userModel->skillsParUtilisateur($id));
        $exchangesCount = count($this->exchangeModel->parUtilisateur($id));
        $data = [
            "user" => ["id" => (int)$user["id"], "first_name" => $user["first_name"], "last_name" => $user["last_name"], "email" => $user["email"], "created_at" => $user["created_at"], "is_blocked" => (int)$user["is_blocked"]],
            "profile" => ["bio" => $profile["bio"] ?? "", "location" => $profile["location"] ?? "", "phone" => $profile["phone"] ?? "", "avatar" => $profile["avatar"] ?? ""],
            "skills_count" => $skillsCount,
            "exchanges_count" => $exchangesCount,
            "ratings_count" => count($ratings),
            "avg" => $avg,
        ];
        echo json_encode($data);
        exit;
    }

    public function addUser() {
        $this->guard();
        $error = "";
        $isEdit = false;
        $user = ["first_name" => "", "last_name" => "", "email" => ""];
        $profile = ["bio" => "", "location" => "", "phone" => "", "avatar" => ""];
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            csrf_check();
            $user["first_name"] = trim($_POST["first_name"] ?? "");
            $user["last_name"] = trim($_POST["last_name"] ?? "");
            $user["email"] = trim($_POST["email"] ?? "");
            $profile["bio"] = trim($_POST["bio"] ?? "");
            $profile["location"] = trim($_POST["location"] ?? "");
            $profile["phone"] = trim($_POST["phone"] ?? "");
            $password = $_POST["password"] ?? "";
            if ($user["first_name"] == "" || $user["last_name"] == "" || $user["email"] == "" || $password == "") { $error = "All fields are required."; }
            elseif (!filter_var($user["email"], FILTER_VALIDATE_EMAIL)) { $error = "Invalid email."; }
            elseif (strlen($password) < 6) { $error = "Password must be at least 6 characters."; }
            elseif ($this->userModel->emailExiste($user["email"])) { $error = "Email already used."; }
            else {
                $hash = password_hash($password, PASSWORD_DEFAULT);
                $this->userModel->ajouter($user["first_name"], $user["last_name"], $user["email"], $hash, "User");
                $newId = $this->conn->lastInsertId();
                $avatarPath = $this->uploadAvatar($newId);
                $this->userModel->saveProfile($newId, $profile["bio"], $profile["location"], $profile["phone"], $avatarPath);
                flash("success", "User added.");
                header("Location: index.php?page=users"); exit;
            }
        }
        $counters = $this->counters();
        require "view/admin/user_form.php";
    }

    public function editUser($id) {
        $this->guard();
        $user = $this->userModel->chercherParId($id);
        if (!$user) { http_response_code(404); require "view/404.php"; return; }
        $isEdit = true;
        $profile = $this->userModel->getProfile($id);
        if (!$profile) { $profile = ["bio" => "", "location" => "", "phone" => "", "avatar" => ""]; }
        $error = "";
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            csrf_check();
            $user["first_name"] = trim($_POST["first_name"] ?? "");
            $user["last_name"] = trim($_POST["last_name"] ?? "");
            $user["email"] = trim($_POST["email"] ?? "");
            $profile["bio"] = trim($_POST["bio"] ?? "");
            $profile["location"] = trim($_POST["location"] ?? "");
            $profile["phone"] = trim($_POST["phone"] ?? "");
            $password = $_POST["password"] ?? "";
            $duplicate = $this->userModel->chercherParEmail($user["email"]);
            if ($user["first_name"] == "" || $user["last_name"] == "" || $user["email"] == "") { $error = "Name and email required."; }
            elseif (!filter_var($user["email"], FILTER_VALIDATE_EMAIL)) { $error = "Invalid email."; }
            elseif ($duplicate && $duplicate["id"] != $id) { $error = "Email already used."; }
            elseif ($password != "" && strlen($password) < 6) { $error = "Password must be at least 6 characters."; }
            else {
                if ($password != "") {
                    $hash = password_hash($password, PASSWORD_DEFAULT);
                    $this->userModel->modifierAvecMdp($id, $user["first_name"], $user["last_name"], $user["email"], $hash);
                } else {
                    $this->userModel->modifier($id, $user["first_name"], $user["last_name"], $user["email"]);
                }
                $oldAvatar = $profile["avatar"];
                $newAvatar = $this->uploadAvatar($id);
                if ($newAvatar != null) { $this->deleteAvatar($oldAvatar); } else { $newAvatar = $oldAvatar; }
                $this->userModel->saveProfile($id, $profile["bio"], $profile["location"], $profile["phone"], $newAvatar);
                flash("success", "User updated.");
                header("Location: index.php?page=users"); exit;
            }
        }
        $counters = $this->counters();
        require "view/admin/user_form.php";
    }

    public function skills() {
        $this->guard();
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            csrf_check();
            $id = (int)$_POST["id"];
            $action = $_POST["action"] ?? "";
            if ($action == "toggle") {
                $active = (int)$_POST["active"];
                $this->skillModel->changerStatut($id, $active);
                flash("success", "Skill status updated.");
            }
            if ($action == "delete") {
                $this->skillModel->supprimer($id);
                flash("success", "Skill deleted.");
            }
            header("Location: index.php?page=skills"); exit;
        }
        $search = trim($_GET["search"] ?? "");
        $category = (int)($_GET["category"] ?? 0);
        $level = $_GET["level"] ?? "";
        $active = $_GET["active"] ?? "all";
        $total = $this->skillModel->compter($search, $category, $level, $active);
        list($page, $pages, $offset) = paginate($total, $_GET["p"] ?? 1, 20);
        $skills = $this->skillModel->tousLesSkills($search, $category, $level, $active, 20, $offset);
        $categories = $this->skillModel->categories();
        $counters = $this->counters();
        require "view/admin/skills.php";
    }

    public function skillJson($id) {
        $this->guard();
        header("Content-Type: application/json");
        $skill = $this->skillModel->detail($id);
        if (!$skill) { echo json_encode(["error" => 1]); exit; }
        $skill["owner"] = $skill["owner_first"] . " " . $skill["owner_last"];
        echo json_encode(["skill" => $skill]);
        exit;
    }

    public function comments() {
        $this->guard();
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            csrf_check();
            $id = (int)$_POST["id"];
            $action = $_POST["action"] ?? "";
            if ($action == "hide") { $this->ratingModel->masquer($id); flash("success", "Comment hidden."); }
            if ($action == "restore") { $this->ratingModel->retablir($id); flash("success", "Comment restored."); }
            header("Location: index.php?page=comments"); exit;
        }
        $filter = $_GET["filter"] ?? "all";
        $search = trim($_GET["search"] ?? "");
        $total = $this->ratingModel->compterCommentaires($filter, $search);
        list($page, $pages, $offset) = paginate($total, $_GET["p"] ?? 1, 20);
        $comments = $this->ratingModel->tousLesCommentaires($filter, $search, 20, $offset);
        $counters = $this->counters();
        require "view/admin/comments.php";
    }

    public function account() {
        $this->guard();
        $error = "";
        $success = "";
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            csrf_check();
            $user = $this->userModel->chercherParId($_SESSION["user_id"]);
            $old = $_POST["old_password"] ?? "";
            $new = $_POST["new_password"] ?? "";
            $confirm = $_POST["confirm_password"] ?? "";
            if (!$user || !password_verify($old, $user["password"])) { $error = "Current password incorrect."; }
            elseif (strlen($new) < 6) { $error = "Password must be at least 6 characters."; }
            elseif ($new != $confirm) { $error = "Passwords do not match."; }
            else {
                $hash = password_hash($new, PASSWORD_DEFAULT);
                $this->userModel->changerMotDePasse($user["id"], $hash);
                $success = "Password updated.";
            }
        }
        $counters = $this->counters();
        require "view/admin/account.php";
    }
}