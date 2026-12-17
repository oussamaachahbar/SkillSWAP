<?php
require_once __DIR__ . "/UserControllerBase.php";

class SkillController extends UserControllerBase
{
    public function browse()
    {
        $this->guard();
        $userId = $_SESSION["user_id"];

        if ($_SERVER["REQUEST_METHOD"] === "POST") {
            csrf_check();
            $skillId = (int)($_POST["skill_id"] ?? 0);
            $skill = $this->skillModel->detail($skillId);

            if (!$skill || (int)$skill["user_id"] === (int)$userId) {
                flash("error", "Invalid skill request.");
                header("Location: index.php?page=user_browse");
                exit;
            }

            $message = trim($_POST["message"] ?? "");
            $this->exchangeModel->creer($userId, $skill["user_id"], $skillId, $message);
            flash("success", "Request sent.");
            header("Location: index.php?page=user_browse");
            exit;
        }

        $search = trim($_GET["search"] ?? "");
        $category = (int)($_GET["category"] ?? 0);
        $level = $_GET["level"] ?? "";
        $total = $this->skillModel->compterBrowse($search, $category, $level, $userId);
        list($page, $pages, $offset) = paginate($total, $_GET["p"] ?? 1, 12);
        $skills = $this->skillModel->browse($search, $category, $level, $userId, 12, $offset);
        $categories = $this->skillModel->categories();
        $counters = $this->userCounters();
        require "views/user/skills/browse.php";
    }

    public function mySkills()
    {
        $this->guard();
        $userId = $_SESSION["user_id"];

        if ($_SERVER["REQUEST_METHOD"] === "POST") {
            csrf_check();
            $skillId = (int)($_POST["skill_id"] ?? 0);
            $name = trim($_POST["name"] ?? "");
            $description = trim($_POST["description"] ?? "");
            $categoryId = (int)($_POST["category_id"] ?? 0);
            $level = $_POST["level"] ?? "Intermediate";

            if ($name === "") {
                flash("error", "Skill name is required.");
                header("Location: index.php?page=user_my_skills");
                exit;
            }

            if ($skillId > 0) {
                $existing = $this->skillModel->detail($skillId);
                if (!$existing || (int)$existing["user_id"] !== (int)$userId) {
                    http_response_code(404);
                    require "views/404.php";
                    return;
                }
                $this->skillModel->modifierPourUser($skillId, $userId, $name, $description, $categoryId, $level);
                flash("success", "Skill updated.");
            } else {
                $this->skillModel->creer($userId, $name, $description, $categoryId, $level);
                flash("success", "Skill added.");
            }

            header("Location: index.php?page=user_my_skills");
            exit;
        }

        $skills = $this->skillModel->mesSkills($userId);
        $categories = $this->skillModel->categories();
        $counters = $this->userCounters();
        require "views/user/skills/index.php";
    }

    public function skillForm()
    {
        $this->guard();
        $userId = $_SESSION["user_id"];
        $skillId = (int)($_GET["id"] ?? 0);
        $isEdit = $skillId > 0;
        $skill = ["name" => "", "description" => "", "category_id" => 0, "level" => "Intermediate"];
        $error = "";

        if ($isEdit) {
            $existing = $this->skillModel->detail($skillId);
            if (!$existing || $existing["user_id"] != $userId) {
                http_response_code(404);
                require "views/404.php";
                return;
            }
            $skill = $existing;
        }

        if ($_SERVER["REQUEST_METHOD"] === "POST") {
            csrf_check();
            $skill["name"] = trim($_POST["name"] ?? "");
            $skill["description"] = trim($_POST["description"] ?? "");
            $skill["category_id"] = (int)($_POST["category_id"] ?? 0);
            $skill["level"] = $_POST["level"] ?? "Intermediate";

            if (!$skill["name"]) {
                $error = "Skill name is required.";
            } else {
                if ($isEdit) {
                    $this->skillModel->modifierPourUser($skillId, $userId, $skill["name"], $skill["description"], $skill["category_id"], $skill["level"]);
                    flash("success", "Skill updated.");
                } else {
                    $this->skillModel->creer($userId, $skill["name"], $skill["description"], $skill["category_id"], $skill["level"]);
                    flash("success", "Skill added.");
                }
                header("Location: index.php?page=user_my_skills");
                exit;
            }
        }

        $categories = $this->skillModel->categories();
        $counters = $this->userCounters();
        require "views/user/skills/form.php";
    }

    public function deleteSkill()
    {
        $this->guard();
        $this->skillModel->supprimerPourUser((int)($_GET["id"] ?? 0), $_SESSION["user_id"]);
        flash("success", "Skill deleted.");
        header("Location: index.php?page=user_my_skills");
        exit;
    }
}
