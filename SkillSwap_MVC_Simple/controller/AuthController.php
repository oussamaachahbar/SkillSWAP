<?php
require_once "model/User.php";

class AuthController
{
    private $conn;
    private $userModel;

    public function __construct($conn) {
        $this->conn = $conn;
        $this->userModel = new User($conn);
    }

    public function login() {
        $error = "";
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $email = trim($_POST["email"] ?? "");
            $password = $_POST["password"] ?? "";
            $user = $this->userModel->chercherParEmail($email);
            if ($user && password_verify($password, $user["password"])) {
                $isBlocked = (int)$user["is_blocked"] == 1;
                if ($isBlocked) {
                    $error = "Your account is blocked.";
                } else {
                    $_SESSION["user_id"] = $user["id"];
                    $_SESSION["user_name"] = $user["first_name"] . " " . $user["last_name"];
                    $_SESSION["role"] = $user["role"];
                    if ($user["role"] == "Admin") { header("Location: index.php?page=dashboard"); }
                    else { $error = "This version is admin only."; session_destroy(); }
                    exit;
                }
            } else { $error = "Invalid email or password."; }
        }
        require "view/auth/login.php";
    }

    public function register() {
        $error = "";
        $success = "";
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $firstName = trim($_POST["first_name"] ?? "");
            $lastName = trim($_POST["last_name"] ?? "");
            $email = trim($_POST["email"] ?? "");
            $password = $_POST["password"] ?? "";
            if ($firstName == "" || $lastName == "" || $email == "" || $password == "") { $error = "All fields are required."; }
            elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) { $error = "Invalid email."; }
            elseif (strlen($password) < 6) { $error = "Password must be at least 6 characters."; }
            elseif ($this->userModel->emailExiste($email)) { $error = "Email already in use."; }
            else {
                $hash = password_hash($password, PASSWORD_DEFAULT);
                $this->userModel->ajouter($firstName, $lastName, $email, $hash, "User");
                $success = "Account created. You can sign in.";
            }
        }
        require "view/auth/register.php";
    }

    public function logout() {
        session_unset();
        session_destroy();
        header("Location: index.php?page=login");
        exit;
    }
}