<?php
require_once "model/admin/AdminDashboard.php";
require_once "model/user/profile/User.php";
require_once "model/user/rating/Rating.php";
require_once "model/user/exchange/Exchange.php";
require_once "model/user/skills/Skill.php";
class AdminController
{
    private $conn, $userModel, $ratingModel, $exchangeModel, $skillModel, $dashboardModel;
    public function __construct($conn) {
        $this->conn = $conn;
        $this->userModel    = new User($conn);
        $this->ratingModel  = new Rating($conn);
        $this->exchangeModel= new Exchange($conn);
        $this->skillModel   = new Skill($conn);
        $this->dashboardModel = new AdminDashboard($conn);
    }
    private function guard() {
        if (empty($_SESSION["user_id"]) || ($_SESSION["role"] ?? "") !== "Admin") {
            header("Location: index.php?page=login"); exit;
        }
    }
    private function counters() {
        return [
            "comments" => $this->ratingModel->compterVisibles(),
            "skills"   => $this->skillModel->compterTotal(),
        ];
    }
    private function uploadAvatar($userId) {
        if (empty($_FILES["avatar"]["name"])) return null;
        $f = $_FILES["avatar"];
        if ($f["error"] !== 0) return null;
        if ($f["size"] > 2*1024*1024) return null;
        if (!@getimagesize($f["tmp_name"])) return null;
        $ext = strtolower(pathinfo($f["name"], PATHINFO_EXTENSION));
        if (!in_array($ext, ["jpg","jpeg","png","gif","webp"])) return null;
        $folder = dirname(__DIR__) . "/public/uploads/avatars/";
        if (!is_dir($folder)) mkdir($folder, 0755, true);
        $name = "u{$userId}_" . time() . ".$ext";
        if (!move_uploaded_file($f["tmp_name"], $folder.$name)) return null;
        return "public/uploads/avatars/$name";
    }
    private function deleteAvatar($path) {
        if (!$path) return;
        $full = dirname(__DIR__) . "/" . $path;
        if (is_file($full)) @unlink($full);
    }
    public function dashboard() {
        $this->guard();
        $stats = $this->dashboardModel->statistics();

        // Default to the last 7 calendar days, including today.
        $defaultEnd = date("Y-m-d");
        $defaultStart = date("Y-m-d", strtotime("-6 days"));
        $startDate = $_GET["start_date"] ?? $defaultStart;
        $endDate = $_GET["end_date"] ?? $defaultEnd;

        $validDate = function ($value) {
            if (!is_string($value)) return false;
            $date = DateTime::createFromFormat("!Y-m-d", $value);
            return $date && $date->format("Y-m-d") === $value;
        };

        $dateError = "";
        if (!$validDate($startDate) || !$validDate($endDate) || $startDate > $endDate) {
            $dateError = "Please select a valid date range.";
            $startDate = $defaultStart;
            $endDate = $defaultEnd;
        }

        $rangeDays = (int)((strtotime($endDate) - strtotime($startDate)) / 86400) + 1;
        if ($rangeDays > 366) {
            $dateError = "The selected period cannot exceed 366 days.";
            $startDate = $defaultStart;
            $endDate = $defaultEnd;
        }

        $daily = $this->dashboardModel->exchangeActivityBetween($startDate, $endDate);
        $counters = $this->counters();
        require "views/admin/dashboard.php";
    }
    public function users() {
        $this->guard();
        if ($_SERVER["REQUEST_METHOD"] === "POST") {
            csrf_check();
            $id = (int)$_POST["id"]; $action = $_POST["action"] ?? "";
            if ($action === "block") {
                $b = (int)$_POST["blocked"];
                $this->userModel->changerBlocage($id, $b);
                flash("success", $b ? "User blocked." : "User unblocked.");
            }
            if ($action === "delete") {
                if (count($this->exchangeModel->parUtilisateur($id)) > 0) {
                    flash("error", "Cannot delete: user has exchanges.");
                } else {
                    $p = $this->userModel->getProfile($id);
                    if ($p && $p["avatar"]) $this->deleteAvatar($p["avatar"]);
                    $this->userModel->supprimer($id);
                    flash("success", "User deleted.");
                }
            }
            header("Location: index.php?page=users"); exit;
        }
        $search = trim($_GET["search"] ?? "");
        $filter = $_GET["filter"] ?? "all";
        $total  = $this->userModel->compterUtilisateurs($search, $filter);
        list($page, $pages, $offset) = paginate($total, $_GET["p"] ?? 1, 20);
        $users  = $this->userModel->tousLesUtilisateurs($search, $filter, 20, $offset);
        $counters = $this->counters();
        require "views/admin/users.php";
    }
    public function userJson($id) {
        $this->guard();
        header("Content-Type: application/json");
        $user = $this->userModel->chercherParId($id);
        if (!$user) { echo json_encode(["error"=>1]); exit; }
        $profile = $this->userModel->getProfile($id) ?: [];
        $ratings = $this->ratingModel->parUtilisateur($id);
        $avg = 0;
        if (count($ratings)) {
            $sum = 0; foreach ($ratings as $r) $sum += $r["rating"];
            $avg = round($sum / count($ratings), 1);
        }
        echo json_encode([
            "user" => ["id"=>(int)$user["id"],"first_name"=>$user["first_name"],
                       "last_name"=>$user["last_name"],"email"=>$user["email"],
                       "created_at"=>$user["created_at"],"is_blocked"=>(int)$user["is_blocked"]],
            "profile" => ["bio"=>$profile["bio"]??"","location"=>$profile["location"]??"",
                          "phone"=>$profile["phone"]??"","avatar"=>$profile["avatar"]??""],
            "skills_count"    => count($this->userModel->skillsParUtilisateur($id)),
            "exchanges_count" => count($this->exchangeModel->parUtilisateur($id)),
            "ratings_count"   => count($ratings),
            "avg"             => $avg,
        ]);
        exit;
    }
    public function addUser() {
        $this->guard();
        $error = ""; $isEdit = false;
        $user    = ["first_name"=>"","last_name"=>"","email"=>""];
        $profile = ["bio"=>"","location"=>"","phone"=>"","avatar"=>""];
        if ($_SERVER["REQUEST_METHOD"] === "POST") {
            csrf_check();
            $user["first_name"] = trim($_POST["first_name"] ?? "");
            $user["last_name"]  = trim($_POST["last_name"] ?? "");
            $user["email"]      = trim($_POST["email"] ?? "");
            $profile["bio"]      = trim($_POST["bio"] ?? "");
            $profile["location"] = trim($_POST["location"] ?? "");
            $profile["phone"]    = trim($_POST["phone"] ?? "");
            $pw = $_POST["password"] ?? "";
            if (!$user["first_name"] || !$user["last_name"] || !$user["email"] || !$pw) $error = "All fields are required.";
            elseif (!filter_var($user["email"], FILTER_VALIDATE_EMAIL)) $error = "Invalid email.";
            elseif (strlen($pw) < 6) $error = "Password must be at least 6 characters.";
            elseif ($this->userModel->emailExiste($user["email"])) $error = "Email already used.";
            else {
                $this->userModel->ajouter($user["first_name"], $user["last_name"], $user["email"],
                                          password_hash($pw, PASSWORD_DEFAULT), "User");
                $newId = $this->conn->lastInsertId();
                $av = $this->uploadAvatar($newId);
                $this->userModel->saveProfile($newId, $profile["bio"], $profile["location"], $profile["phone"], $av);
                flash("success", "User added.");
                header("Location: index.php?page=users"); exit;
            }
        }
        $counters = $this->counters();
        require "views/admin/user_form.php";
    }
    public function editUser($id) {
        $this->guard();
        $user = $this->userModel->chercherParId($id);
        if (!$user) { http_response_code(404); require "views/404.php"; return; }
        $isEdit = true;
        $profile = $this->userModel->getProfile($id) ?: ["bio"=>"","location"=>"","phone"=>"","avatar"=>""];
        $error = "";
        if ($_SERVER["REQUEST_METHOD"] === "POST") {
            csrf_check();
            $user["first_name"]  = trim($_POST["first_name"] ?? "");
            $user["last_name"]   = trim($_POST["last_name"] ?? "");
            $user["email"]       = trim($_POST["email"] ?? "");
            $profile["bio"]      = trim($_POST["bio"] ?? "");
            $profile["location"] = trim($_POST["location"] ?? "");
            $profile["phone"]    = trim($_POST["phone"] ?? "");
            $pw = $_POST["password"] ?? "";
            $dup = $this->userModel->chercherParEmail($user["email"]);
            if (!$user["first_name"] || !$user["last_name"] || !$user["email"]) $error = "Name and email required.";
            elseif (!filter_var($user["email"], FILTER_VALIDATE_EMAIL)) $error = "Invalid email.";
            elseif ($dup && $dup["id"] != $id) $error = "Email already used.";
            elseif ($pw !== "" && strlen($pw) < 6) $error = "Password must be at least 6 characters.";
            else {
                if ($pw !== "") $this->userModel->modifierAvecMdp($id, $user["first_name"], $user["last_name"], $user["email"], password_hash($pw, PASSWORD_DEFAULT));
                else           $this->userModel->modifier($id, $user["first_name"], $user["last_name"], $user["email"]);
                $old = $profile["avatar"];
                $new = $this->uploadAvatar($id);
                if ($new) { $this->deleteAvatar($old); } else { $new = $old; }
                $this->userModel->saveProfile($id, $profile["bio"], $profile["location"], $profile["phone"], $new);
                flash("success", "User updated.");
                header("Location: index.php?page=users"); exit;
            }
        }
        $counters = $this->counters();
        require "views/admin/user_form.php";
    }
    public function skills() {
        $this->guard();
        if ($_SERVER["REQUEST_METHOD"] === "POST") {
            csrf_check();
            $id = (int)$_POST["id"]; $action = $_POST["action"] ?? "";
            if ($action === "toggle") $this->skillModel->changerStatut($id, (int)$_POST["active"]);
            if ($action === "delete") $this->skillModel->supprimer($id);
            flash("success", "Skill updated.");
            header("Location: index.php?page=skills"); exit;
        }
        $search   = trim($_GET["search"] ?? "");
        $category = (int)($_GET["category"] ?? 0);
        $level    = $_GET["level"] ?? "";
        $active   = $_GET["active"] ?? "all";
        $total    = $this->skillModel->compter($search, $category, $level, $active);
        list($page, $pages, $offset) = paginate($total, $_GET["p"] ?? 1, 20);
        $skills = $this->skillModel->tousLesSkills($search, $category, $level, $active, 20, $offset);
        $categories = $this->skillModel->categories();
        $counters = $this->counters();
        require "views/admin/skills.php";
    }
    public function skillJson($id) {
        $this->guard();
        header("Content-Type: application/json");
        $s = $this->skillModel->detail($id);
        if (!$s) { echo json_encode(["error"=>1]); exit; }
        $s["owner"] = $s["owner_first"] . " " . $s["owner_last"];
        echo json_encode(["skill" => $s]); exit;
    }
    public function comments() {
        $this->guard();
        if ($_SERVER["REQUEST_METHOD"] === "POST") {
            csrf_check();
            $id = (int)$_POST["id"]; $action = $_POST["action"] ?? "";
            if ($action === "hide")    $this->ratingModel->masquer($id);
            if ($action === "restore") $this->ratingModel->retablir($id);
            flash("success", "Comment updated.");
            header("Location: index.php?page=comments"); exit;
        }
        $filter = $_GET["filter"] ?? "all";
        $search = trim($_GET["search"] ?? "");
        $total  = $this->ratingModel->compterCommentaires($filter, $search);
        list($page, $pages, $offset) = paginate($total, $_GET["p"] ?? 1, 20);
        $comments = $this->ratingModel->tousLesCommentaires($filter, $search, 20, $offset);
        $counters = $this->counters();
        require "views/admin/comments.php";
    }
    public function exchanges() {
        $this->guard();
        $status = $_GET["status"] ?? "all";
        $total  = $this->exchangeModel->compterDemandes($status);
        list($page, $pages, $offset) = paginate($total, $_GET["p"] ?? 1, 20);
        $exchanges = $this->exchangeModel->toutesLesDemandes($status, 20, $offset);
        $counters = $this->counters();
        require "views/admin/exchanges.php";
    }
    public function exchangeJson($id) {
        $this->guard();
        header("Content-Type: application/json");
        $x = $this->exchangeModel->detail($id);
        if (!$x) { echo json_encode(["error"=>1]); exit; }
        list($lbl, $cls) = status_label($x["status"]);
        $x["status_label"] = $lbl; $x["status_class"] = $cls;
        echo json_encode(["exchange" => $x]); exit;
    }
}