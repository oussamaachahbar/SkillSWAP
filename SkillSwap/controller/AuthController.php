<?php
require_once "model/user/profile/User.php";
class AuthController
{
    private $conn; private $userModel;
    public function __construct($conn) { $this->conn = $conn; $this->userModel = new User($conn); }

    public function login() {
        $error = "";
        if ($_SERVER["REQUEST_METHOD"] === "POST") {
            $email = trim($_POST["email"] ?? "");
            $pw    = $_POST["password"] ?? "";
            $user  = $this->userModel->chercherParEmail($email);
            if ($user && password_verify($pw, $user["password"])) {
                if ((int)$user["is_blocked"] === 1) {
                    $error = "Your account is blocked.";
                } else {
                    $_SESSION["user_id"]   = $user["id"];
                    $_SESSION["user_name"] = $user["first_name"] . " " . $user["last_name"];
                    $_SESSION["role"]      = $user["role"];
                    $dest = $user["role"] === "Admin" ? "index.php?page=dashboard" : "index.php?page=user_browse";
                    header("Location: $dest"); exit;
                }
            } else {
                $error = "Invalid email or password.";
            }
        }
        require "views/auth/login.php";
    }

    public function register() {
        $error = ""; $success = "";
        if ($_SERVER["REQUEST_METHOD"] === "POST") {
            $fn = trim($_POST["first_name"] ?? "");
            $ln = trim($_POST["last_name"] ?? "");
            $em = trim($_POST["email"] ?? "");
            $pw = $_POST["password"] ?? "";
            if (!$fn || !$ln || !$em || !$pw)         $error = "All fields are required.";
            elseif (!filter_var($em, FILTER_VALIDATE_EMAIL)) $error = "Invalid email.";
            elseif (strlen($pw) < 6)                  $error = "Password must be at least 6 characters.";
            elseif ($this->userModel->emailExiste($em)) $error = "Email already in use.";
            else {
                $this->userModel->ajouter($fn, $ln, $em, password_hash($pw, PASSWORD_DEFAULT), "User");
                $success = "Account created. You can sign in.";
            }
        }
        require "views/auth/register.php";
    }

    public function logout() {
        session_unset(); session_destroy();
        header("Location: index.php?page=login"); exit;
    }
}