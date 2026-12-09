<?php
session_start();
require_once "helpers.php";
require_once "config.php";
require_once "model/User.php";
require_once "model/Rating.php";
require_once "model/Exchange.php";
require_once "model/Skill.php";
require_once "controller/AuthController.php";
require_once "controller/AdminController.php";

try {
    $dsn = "mysql:host=" . $DB_HOST . ";dbname=" . $DB_NAME . ";charset=utf8mb4";
    $conn = new PDO($dsn, $DB_USER, $DB_PASS);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $ex) {
    die("Connection error: " . $ex->getMessage());
}

$page = $_GET["page"] ?? "login";
$auth = new AuthController($conn);
$admin = new AdminController($conn);

if ($page == "login") { $auth->login(); }
elseif ($page == "register") { $auth->register(); }
elseif ($page == "logout") { $auth->logout(); }
elseif ($page == "dashboard") { $admin->dashboard(); }
elseif ($page == "users") { $admin->users(); }
elseif ($page == "user_json") { $admin->userJson((int)$_GET["id"]); }
elseif ($page == "user_add") { $admin->addUser(); }
elseif ($page == "user_edit") { $admin->editUser((int)$_GET["id"]); }
elseif ($page == "skills") { $admin->skills(); }
elseif ($page == "skill_json") { $admin->skillJson((int)$_GET["id"]); }
elseif ($page == "comments") { $admin->comments(); }
elseif ($page == "account") { $admin->account(); }
else { http_response_code(404); require "view/404.php"; }