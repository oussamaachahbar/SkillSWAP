<?php
session_start();
require_once __DIR__ . '/controllers/SkillController.php';

// Automatically detect base path (works in both htdocs/ and htdocs/subfolder/)
$scriptDir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME']));
$baseUrl = ($scriptDir === '/' || $scriptDir === '.') ? '' : rtrim($scriptDir, '/');
define('BASE_URL', $baseUrl);

$controller = new SkillController();

// Parse URL segments (e.g., "login/myskills" -> ['login', 'myskills'])
$url = isset($_GET['url']) ? trim($_GET['url'], '/') : 'login';
$segments = explode('/', $url);

$route  = $segments[0] ?? 'login';
$action = $segments[1] ?? 'index';
$param  = $segments[2] ?? null;

if ($route === 'login') {
    switch ($action) {
        case 'index':
            $controller->loginPage();        // /login
            break;
        case 'select':
            $controller->selectUser($param); // /login/select/1
            break;
        case 'myskills':
            $controller->mySkills();         // /login/myskills
            break;
        case 'add':
            $controller->addSkill();         // /login/add
            break;
        case 'edit':
            $controller->editSkill($param);  // /login/edit/5
            break;
        case 'delete':
            $controller->deleteSkill($param);// /login/delete/5
            break;
        default:
            $controller->loginPage();
            break;
    }
} else {
    header('Location: ' . BASE_URL . '/login');
    exit;
}
