<?php
require_once __DIR__ . '/../config/Database.php';

class SkillModel {
    private $db;

    public function __construct() {
        $this->db = Database::getConnection();
    }

    // Fetch all users from `users` table for simulated /login
    public function getAllUsers() {
        $stmt = $this->db->query("SELECT id, first_name, last_name, email, role, is_blocked FROM users ORDER BY id ASC");
        return $stmt->fetchAll();
    }

    // Fetch all categories from `categories` table
    public function getAllCategories() {
        $stmt = $this->db->query("SELECT id, name FROM categories ORDER BY name ASC");
        return $stmt->fetchAll();
    }

    // READ: Get all skills belonging to a specific user (joins `categories` on `id`)
    public function getSkillsByUser($userId) {
        $sql = "SELECT s.*, c.name AS category_name 
                FROM skills s 
                LEFT JOIN categories c ON s.category_id = c.id 
                WHERE s.user_id = :user_id 
                ORDER BY s.id DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':user_id' => $userId]);
        return $stmt->fetchAll();
    }

    // READ ONE: Get a single skill by `id` for editing (verified against `user_id`)
    public function getSkillById($skillId, $userId) {
        $sql = "SELECT * FROM skills WHERE id = :id AND user_id = :user_id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':id'      => $skillId,
            ':user_id' => $userId
        ]);
        return $stmt->fetch();
    }

    // CREATE: Add a new skill for the logged-in user
    public function createSkill($data) {
        $sql = "INSERT INTO skills (name, description, level, category_id, user_id, is_active) 
                VALUES (:name, :description, :level, :category_id, :user_id, :is_active)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':name'        => $data['name'],
            ':description' => $data['description'],
            ':level'       => $data['level'],
            ':category_id' => !empty($data['category_id']) ? $data['category_id'] : null,
            ':user_id'     => $data['user_id'],
            ':is_active'   => isset($data['is_active']) ? (int)$data['is_active'] : 1
        ]);
    }

    // UPDATE: Edit an existing skill
    public function updateSkill($skillId, $userId, $data) {
        $sql = "UPDATE skills 
                SET name = :name, 
                    description = :description, 
                    level = :level, 
                    category_id = :category_id,
                    is_active = :is_active
                WHERE id = :id AND user_id = :user_id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':name'        => $data['name'],
            ':description' => $data['description'],
            ':level'       => $data['level'],
            ':category_id' => !empty($data['category_id']) ? $data['category_id'] : null,
            ':is_active'   => isset($data['is_active']) ? (int)$data['is_active'] : 1,
            ':id'          => $skillId,
            ':user_id'     => $userId
        ]);
    }

    // DELETE: Remove a skill by `id`
    public function deleteSkill($skillId, $userId) {
        $sql = "DELETE FROM skills WHERE id = :id AND user_id = :user_id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':id'      => $skillId,
            ':user_id' => $userId
        ]);
    }
}
