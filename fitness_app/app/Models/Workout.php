<?php
namespace App\Models;

use App\Core\Database;
use PDO;

class Workout {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    // Összes edzés lekérése egy adott felhasználónak
    public function getAllByUserId($userId) {
        $stmt = $this->db->prepare("SELECT * FROM workouts WHERE user_id = ? ORDER BY date DESC, created_at DESC");
        $stmt->execute([$userId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Új edzés mentése
    public function create($userId, $type, $duration, $calories, $date) {
        $stmt = $this->db->prepare("INSERT INTO workouts (user_id, type, duration, calories, date) VALUES (?, ?, ?, ?, ?)");
        return $stmt->execute([$userId, $type, $duration, $calories, $date]);
    }

    // Edzés törlése
    public function delete($id, $userId) {
        $stmt = $this->db->prepare("DELETE FROM workouts WHERE id = ? AND user_id = ?");
        return $stmt->execute([$id, $userId]);
    }
}