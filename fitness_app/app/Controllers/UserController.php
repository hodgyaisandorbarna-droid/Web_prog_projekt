<?php
namespace App\Controllers;

use App\Models\User;

class UserController {

    // Regisztráció kezelése
    public function register() {
        // Ha csak megnyitja az oldalt
        if ($_SERVER['REQUEST_METHOD'] === 'GET') {
            require_once __DIR__ . '/../Views/auth/register.php';
        }
        // Ha elküldi az űrlapot
        else {
            $userModel = new User();
            // Megpróbáljuk létrehozni
            try {
                $userModel->create($_POST['name'], $_POST['email'], $_POST['password']);
                // Ha sikerült, irány a bejelentkezés
                header('Location: ' . BASE_URL . '/login?success=1');
                exit;
            } catch (\Exception $e) {
                echo "Hiba történt: Már létezik ilyen email cím!";
            }
        }
    }

    // Bejelentkezés kezelése
    public function login() {
        if ($_SERVER['REQUEST_METHOD'] === 'GET') {
            require_once __DIR__ . '/../Views/auth/login.php';
        } else {
            $userModel = new User();
            $user = $userModel->findByEmail($_POST['email']);

            // Jelszó ellenőrzés
            if ($user && password_verify($_POST['password'], $user['password'])) {
                // SIKERES BELÉPÉS -> MENTJÜK A SESSION-BE
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_name'] = $user['name'];

                // Edzések
                header('Location: ' . BASE_URL . '/workouts');
                exit;
            } else {
                // Hibás adatok
                $error = "Hibás email vagy jelszó!";
                require_once __DIR__ . '/../Views/auth/login.php';
            }
        }
    }

    // Kijelentkezés
    public function logout() {
        session_destroy();
        header('Location: ' . BASE_URL . '/login');
        exit;
    }
}