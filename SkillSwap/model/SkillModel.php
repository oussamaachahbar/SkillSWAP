<?php
require_once __DIR__ . '/../config/Database.php';

class SkillModel {
    private $db;

    public function __construct() {
        $this->db = Database::getConnection();
    }

    // Fetch all users for the simulated /login page
    public function getAllUsers() {
        $stmt = $this->db->query("SELECT * FROM user");
        return $stmt->fetchAll();
    }

    // Fetch all categories for dropdowns
    public function getAllCategories() {
        $stmt = $this->db->query("SELECT * FROM category");
        return $stmt->fetchAll();
    }

    // READ: Get all skills belonging to a specific user
    public function getSkillsByUser($userId) {
        $sql = "SELECT s.*, c.name AS category_name 
                FROM skills s 
                LEFT JOIN category c ON s.category_id = c.category_id 
                WHERE s.user_id = :user_id 
                ORDER BY s.skill_id DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':user_id' => $userId]);
        return $stmt->fetchAll();
    }

    // READ ONE: Get a single skill for editing (verified against user_id)
    public function getSkillById($skillId, $userId) {
        $sql = "SELECT * FROM skills WHERE skill_id = :skill_id AND user_id = :user_id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':skill_id' => $skillId,
            ':user_id'  => $userId
        ]);
        return $stmt->fetch();
    }

    // CREATE: Add a new skill for the logged-in user
    public function createSkill($data) {
        $sql = "INSERT INTO skills (name, Description, level, category_id, user_id) 
                VALUES (:name, :description, :level, :category_id, :user_id)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':name'        => $data['name'],
            ':description' => $data['description'],
            ':level'       => $data['level'],
            ':category_id' => !empty($data['category_id']) ? $data['category_id'] : null,
            ':user_id'     => $data['user_id']
        ]);
    }

    // UPDATE: Edit an existing skill
    public function updateSkill($skillId, $userId, $data) {
        $sql = "UPDATE skills 
                SET name = :name, 
                    Description = :description, 
                    level = :level, 
                    category_id = :category_id 
                WHERE skill_id = :skill_id AND user_id = :user_id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':name'        => $data['name'],
            ':description' => $data['description'],
            ':level'       => $data['level'],
            ':category_id' => !empty($data['category_id']) ? $data['category_id'] : null,
            ':skill_id'    => $skillId,
            ':user_id'     => $userId
        ]);
    }

    // DELETE: Remove a skill
    public function deleteSkill($skillId, $userId) {
        $sql = "DELETE FROM skills WHERE skill_id = :skill_id AND user_id = :user_id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':skill_id' => $skillId,
            ':user_id'  => $userId
        ]);
    }
}
