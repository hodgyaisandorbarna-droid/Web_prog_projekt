<?php
namespace App\Controllers;

use App\Models\Workout;

class WorkoutController {

    // Lista oldal
    public function index() {
        $this->checkAuth(); // Csak belépve!

        $workoutModel = new Workout();
        $workouts = $workoutModel->getAllByUserId($_SESSION['user_id']);

        // Betöltjük a nézetet, és átadjuk neki az adatokat
        require_once __DIR__ . '/../Views/workouts/index.php';
    }

    // Hozzáadás oldal és mentés
    public function create() {
        $this->checkAuth();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $workoutModel = new Workout();
            $workoutModel->create(
                $_SESSION['user_id'],
                $_POST['type'],
                $_POST['duration'],
                $_POST['calories'],
                $_POST['date']
            );
            // Vissza a listára
            header('Location: ' . BASE_URL . '/workouts');
            exit;
        } else {
            // Űrlap megjelenítése
            require_once __DIR__ . '/../Views/workouts/create.php';
        }
    }

    // Törlés
    public function delete() {
        $this->checkAuth();

        if (isset($_GET['id'])) {
            $workoutModel = new Workout();
            // Fontos: átadjuk a user_id-t is, nehogy mást töröljünk ki!
            $workoutModel->delete($_GET['id'], $_SESSION['user_id']);
        }

        header('Location: ' . BASE_URL . '/workouts');
        exit;
    }

    // Segédfüggvény: Ha nincs belépve, dobjuk ki
    private function checkAuth() {
        if (!isset($_SESSION['user_id'])) {
            header('Location: ' . BASE_URL . '/login');
            exit;
        }
    }
}
?>