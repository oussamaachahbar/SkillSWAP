<?php
require_once __DIR__ . '/../models/SkillModel.php';

class SkillController {
    private $model;

    public function __construct() {
        $this->model = new SkillModel();
    }

    // 1. Show clickable user hyperlinks at /login
    public function loginPage() {
        $users = $this->model->getAllUsers();
        require __DIR__ . '/../views/login.php';
    }

    // 2. Simulate login when user hyperlink is clicked, then redirect to /login/myskills
    public function selectUser($userId) {
        if ($userId) {
            $_SESSION['user_id'] = (int)$userId;
            header('Location: ' . BASE_URL . '/login/myskills');
            exit;
        }
        header('Location: ' . BASE_URL . '/login');
        exit;
    }

    // 3. List all skills for the active user at /login/myskills
    public function mySkills() {
        if (!isset($_SESSION['user_id'])) {
            header('Location: ' . BASE_URL . '/login');
            exit;
        }
        $userId = $_SESSION['user_id'];
        $skills = $this->model->getSkillsByUser($userId);
        require __DIR__ . '/../views/myskills.php';
    }

    // 4. Add a new skill
    public function addSkill() {
        if (!isset($_SESSION['user_id'])) {
            header('Location: ' . BASE_URL . '/login');
            exit;
        }
        $userId = $_SESSION['user_id'];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->model->createSkill([
                'name'        => trim($_POST['name']),
                'description' => trim($_POST['description']),
                'level'       => trim($_POST['level']),
                'category_id' => $_POST['category_id'] ?? null,
                'user_id'     => $userId,
                'is_active'   => isset($_POST['is_active']) ? 1 : 0
            ]);
            header('Location: ' . BASE_URL . '/login/myskills');
            exit;
        }

        $categories = $this->model->getAllCategories();
        $skill = null; // Empty for Add mode
        require __DIR__ . '/../views/skill_form.php';
    }

    // 5. Edit an existing skill
    public function editSkill($skillId) {
        if (!isset($_SESSION['user_id']) || !$skillId) {
            header('Location: ' . BASE_URL . '/login');
            exit;
        }
        $userId = $_SESSION['user_id'];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->model->updateSkill($skillId, $userId, [
                'name'        => trim($_POST['name']),
                'description' => trim($_POST['description']),
                'level'       => trim($_POST['level']),
                'category_id' => $_POST['category_id'] ?? null,
                'is_active'   => isset($_POST['is_active']) ? 1 : 0
            ]);
            header('Location: ' . BASE_URL . '/login/myskills');
            exit;
        }

        $skill = $this->model->getSkillById($skillId, $userId);
        if (!$skill) {
            header('Location: ' . BASE_URL . '/login/myskills');
            exit;
        }

        $categories = $this->model->getAllCategories();
        require __DIR__ . '/../views/skill_form.php';
    }

    // 6. Delete a skill
    public function deleteSkill($skillId) {
        if (isset($_SESSION['user_id']) && $skillId) {
            $this->model->deleteSkill($skillId, $_SESSION['user_id']);
        }
        header('Location: ' . BASE_URL . '/login/myskills');
        exit;
    }
}
