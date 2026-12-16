<?php
require_once __DIR__ . "/UserControllerBase.php";

class ProfileController extends UserControllerBase
{
    private function uploadAvatar($userId)
    {
        if (empty($_FILES["avatar"]["name"])) return null;
        $file = $_FILES["avatar"];
        if (($file["error"] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) return null;
        if ($file["size"] > 2 * 1024 * 1024 || !@getimagesize($file["tmp_name"])) return null;
        $extension = strtolower(pathinfo($file["name"], PATHINFO_EXTENSION));
        if (!in_array($extension, ["jpg", "jpeg", "png", "gif", "webp"], true)) return null;
        $folder = dirname(__DIR__, 2) . "/public/uploads/avatars/";
        if (!is_dir($folder)) mkdir($folder, 0755, true);
        $name = "u{$userId}_" . time() . ".$extension";
        if (!move_uploaded_file($file["tmp_name"], $folder . $name)) return null;
        return "public/uploads/avatars/$name";
    }

    private function deleteAvatar($path)
    {
        if (!$path) return;
        $fullPath = dirname(__DIR__, 2) . "/" . $path;
        if (is_file($fullPath)) @unlink($fullPath);
    }

    public function myProfile()
    {
        $this->guard();
        $userId = $_SESSION["user_id"];
        $user = $this->userModel->chercherParId($userId);
        $profile = $this->userModel->getProfile($userId) ?: ["bio" => "", "location" => "", "phone" => "", "avatar" => ""];
        $error = "";

        if ($_SERVER["REQUEST_METHOD"] === "POST") {
            csrf_check();
            $fn = trim($_POST["first_name"] ?? "");
            $ln = trim($_POST["last_name"] ?? "");
            $bio = trim($_POST["bio"] ?? "");
            $loc = trim($_POST["location"] ?? "");
            $ph = trim($_POST["phone"] ?? "");

            if (!$fn || !$ln) {
                $error = "Name is required.";
            } else {
                $this->userModel->modifier($userId, $fn, $ln, $user["email"]);
                $old = $profile["avatar"];
                $new = $this->uploadAvatar($userId);
                if ($new) {
                    $this->deleteAvatar($old);
                } else {
                    $new = $old;
                }
                $this->userModel->saveProfile($userId, $bio, $loc, $ph, $new);
                $_SESSION["user_name"] = $fn . " " . $ln;
                flash("success", "Profile updated.");
                header("Location: index.php?page=user_profile");
                exit;
            }

            $user["first_name"] = $fn;
            $user["last_name"] = $ln;
            $profile["bio"] = $bio;
            $profile["location"] = $loc;
            $profile["phone"] = $ph;
        }

        $skills = $this->skillModel->mesSkills($userId);
        $avg = $this->ratingModel->moyennePourUtilisateur($userId);
        $ratings = $this->ratingModel->parUtilisateur($userId);
        $counters = $this->userCounters();
        require "views/user/profile/index.php";
    }

    public function editMyProfile()
    {
        $this->guard();
        $userId  = $_SESSION["user_id"];
        $user    = $this->userModel->chercherParId($userId);
        $profile = $this->userModel->getProfile($userId) ?: ["bio" => "", "location" => "", "phone" => "", "avatar" => ""];
        $error = "";
        if ($_SERVER["REQUEST_METHOD"] === "POST") {
            csrf_check();
            $fn = trim($_POST["first_name"] ?? "");
            $ln = trim($_POST["last_name"] ?? "");
            $bio = trim($_POST["bio"] ?? "");
            $loc = trim($_POST["location"] ?? "");
            $ph  = trim($_POST["phone"] ?? "");
            if (!$fn || !$ln) $error = "Name is required.";
            else {
                $this->userModel->modifier($userId, $fn, $ln, $user["email"]);
                $old = $profile["avatar"];
                $new = $this->uploadAvatar($userId);
                if ($new) {
                    $this->deleteAvatar($old);
                } else {
                    $new = $old;
                }
                $this->userModel->saveProfile($userId, $bio, $loc, $ph, $new);
                $_SESSION["user_name"] = $fn . " " . $ln;
                flash("success", "Profile updated.");
                header("Location: index.php?page=user_profile");
                exit;
            }
        }
        $counters = $this->userCounters();
        require "views/user/profile/edit.php";
    }

    public function viewUser($id)
    {
        $this->guard();
        $cur = $_SESSION["user_id"];
        if ($id == $cur) {
            header("Location: index.php?page=user_profile");
            exit;
        }
        $user = $this->userModel->chercherParId($id);
        if (!$user) {
            http_response_code(404);
            require "views/404.php";
            return;
        }
        $profile = $this->userModel->getProfile($id) ?: ["bio" => "", "location" => "", "phone" => "", "avatar" => ""];
        $skills  = $this->skillModel->skillsActifsParUtilisateur($id);
        $avg     = $this->ratingModel->moyennePourUtilisateur($id);
        $ratings = $this->ratingModel->parUtilisateur($id);
        $counters = $this->userCounters();
        require "views/user/profile/show.php";
    }

    public function account()
    {
        $this->guard();
        $userId = $_SESSION["user_id"];
        $error = "";
        $success = "";
        if ($_SERVER["REQUEST_METHOD"] === "POST") {
            csrf_check();
            $user = $this->userModel->chercherParId($userId);
            $old  = $_POST["old_password"] ?? "";
            $new  = $_POST["new_password"] ?? "";
            $cfm  = $_POST["confirm_password"] ?? "";
            if (!$user || !password_verify($old, $user["password"])) $error = "Current password incorrect.";
            elseif (strlen($new) < 6) $error = "Password must be at least 6 characters.";
            elseif ($new !== $cfm)   $error = "Passwords do not match.";
            else {
                $this->userModel->changerMotDePasse($user["id"], password_hash($new, PASSWORD_DEFAULT));
                $success = "Password updated.";
            }
        }
        $counters = $this->userCounters();
        require "views/user/profile/account.php";
    }
}
