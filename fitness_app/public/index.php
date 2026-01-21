<?php
session_start();

// 1. CONFIG
define('BASE_URL', '/fitness_app/public');

// 2. BETÖLTÉSEK
require_once __DIR__ . '/../app/Core/Database.php';

// Modellek
require_once __DIR__ . '/../app/Models/User.php';
require_once __DIR__ . '/../app/Models/Workout.php';
require_once __DIR__ . '/../app/Models/Measurement.php';
// Vezérlők
require_once __DIR__ . '/../app/Controllers/UserController.php';
require_once __DIR__ . '/../app/Controllers/WorkoutController.php';
require_once __DIR__ . '/../app/Controllers/MeasurementController.php';

use App\Controllers\UserController;
use App\Controllers\WorkoutController;
use App\Controllers\MeasurementController;

// 3. ROUTER LOGIKA
$requestUri = $_SERVER['REQUEST_URI'];
$path = parse_url($requestUri, PHP_URL_PATH);

if (strpos($path, BASE_URL) === 0) {
    $path = substr($path, strlen(BASE_URL));
}
if ($path === '/index.php') $path = '/';
if ($path == '') $path = '/';

// 4. ÚTVÁLASZTÓ
switch ($path) {
    // Főoldal -> Ha nincs belépve, loginra küld
    case '/':
    case '/home':
        header('Location: ' . BASE_URL . '/login');
        break;

    // Regisztráció
    case '/register':
        (new UserController())->register();
        break;

    // Bejelentkezés
    case '/login':
        (new UserController())->login();
        break;

    // Kijelentkezés
    case '/logout':
        (new UserController())->logout();
        break;

    // --- EDZÉSEK ---
    case '/workouts':
        (new WorkoutController())->index();
        break;

    case '/workouts/create':
        (new WorkoutController())->create();
        break;

    case '/workouts/delete':
        (new WorkoutController())->delete();
        break;

    // --- MÉRÉSEK (Measurements) ---
    case '/measurements':
        (new MeasurementController())->index();
        break;

    case '/measurements/create':
        (new MeasurementController())->create();
        break;

    case '/measurements/delete':
        (new MeasurementController())->delete();
        break;

    default:
        echo "404 - Az oldal nem található";
        break;
}