<?php
namespace App\Controllers;
use App\Models\Workout;

class ApiController {

    public function getWorkouts() {
        // Header beállítása JSON-re
        header('Content-Type: application/json');

        // Egyszerűsített API auth
        $userId = $_GET['user_id'] ?? 1;

        $workoutModel = new Workout();
        $data = $workoutModel->getAllByUserId($userId);

        echo json_encode([
            'status' => 'success',
            'data' => $data
        ]);
        exit;
    }
}