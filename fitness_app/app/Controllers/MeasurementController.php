<?php
namespace App\Controllers;

use App\Models\Measurement;

class MeasurementController {

    public function index() {
        $this->checkAuth();
        $measurementModel = new Measurement();
        $measurements = $measurementModel->getAllByUserId($_SESSION['user_id']);
        require_once __DIR__ . '/../Views/measurements/index.php';
    }

    public function create() {
        $this->checkAuth();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $measurementModel = new Measurement();
            $measurementModel->create(
                $_SESSION['user_id'],
                $_POST['weight'],
                $_POST['height'],
                $_POST['waist'],
                $_POST['chest'],
                $_POST['age'],
                $_POST['date']
            );
            header('Location: ' . BASE_URL . '/measurements');
            exit;
        } else {
            require_once __DIR__ . '/../Views/measurements/create.php';
        }
    }

    public function delete() {
        $this->checkAuth();
        if (isset($_GET['id'])) {
            (new Measurement())->delete($_GET['id'], $_SESSION['user_id']);
        }
        header('Location: ' . BASE_URL . '/measurements');
        exit;
    }

    private function checkAuth() {
        if (!isset($_SESSION['user_id'])) {
            header('Location: ' . BASE_URL . '/login');
            exit;
        }
    }
}