<?php
namespace App\Models;

use App\Core\Database;
use PDO;

class Measurement {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    // Mérések lekérése dátum szerint csökkenő sorrendben
    public function getAllByUserId($userId) {
        $stmt = $this->db->prepare("SELECT * FROM measurements WHERE user_id = ? ORDER BY date DESC");
        $stmt->execute([$userId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Új mérés mentése
    public function create($userId, $weight, $height, $waist, $chest, $age, $date) {
        $stmt = $this->db->prepare("INSERT INTO measurements (user_id, weight, height, waist, chest, age, date) VALUES (?, ?, ?, ?, ?, ?, ?)");
        return $stmt->execute([$userId, $weight, $height, $waist, $chest, $age, $date]);
    }

    // Törlés
    public function delete($id, $userId) {
        $stmt = $this->db->prepare("DELETE FROM measurements WHERE id = ? AND user_id = ?");
        return $stmt->execute([$id, $userId]);
    }
}