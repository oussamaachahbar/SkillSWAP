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
        // Statistiques générales du tableau de bord.
        $stats = [
            "users"      => $this->userModel->compter(),
            "blocked"    => $this->userModel->compterBloques(),
            "exchanges"  => $this->exchangeModel->compter(),
            "pending"    => $this->exchangeModel->compterDemandes("Pending"),
            "comments"   => $this->ratingModel->compterCommentairesTotal(),
            "avg_rating" => $this->ratingModel->moyenneGenerale(),
            "skills"     => $this->skillModel->compterTotal(),
        ];

        // Période par défaut : les 7 derniers jours, aujourd'hui inclus.
        $defaultEnd = date("Y-m-d");
        $defaultStart = date("Y-m-d", strtotime("-6 days"));

        $startDate = $_GET["start_date"] ?? $defaultStart;
        $endDate = $_GET["end_date"] ?? $defaultEnd;

        $validDate = function ($value) {
            if (!is_string($value)) {
                return false;
            }

            $date = DateTime::createFromFormat("!Y-m-d", $value);
            return $date && $date->format("Y-m-d") === $value;
        };

        $dateError = "";

        if (!$validDate($startDate) || !$validDate($endDate) || $startDate > $endDate) {
            $dateError = "Please select a valid date range.";
            $startDate = $defaultStart;
            $endDate = $defaultEnd;
        }

        $rangeDays = (int) ((strtotime($endDate) - strtotime($startDate)) / 86400) + 1;

        if ($rangeDays > 366) {
            $dateError = "The selected period cannot exceed 366 days.";
            $startDate = $defaultStart;
            $endDate = $defaultEnd;
        }

        // Activité des échanges sur la période sélectionnée.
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