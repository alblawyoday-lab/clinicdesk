<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);

if (session_status() === PHP_SESSION_NONE) {
    $session_lifetime = 86400;
    session_set_cookie_params($session_lifetime);
    session_start();
}

/* ================= AUTOLOAD ================= */
spl_autoload_register(function ($className) {
    $dirs = ['core/', 'models/', 'controllers/'];
    foreach ($dirs as $dir) {
        $file = __DIR__ . '/' . $dir . $className . '.php';
        if (file_exists($file)) {
            require_once $file;
            return;
        }
    }
});

/* ================= MANUAL LOAD (important) ================= */
require_once __DIR__ . '/models/BaseModel.php';
require_once __DIR__ . '/models/UserModel.php';
require_once __DIR__ . '/models/SpecializationModel.php';
require_once __DIR__ . '/models/DoctorModel.php';
require_once __DIR__ . '/models/PatientModel.php';
require_once __DIR__ . '/models/AppointmentModel.php'; // ⭐ مهم

/* ================= ROUTING ================= */

$page = isset($_GET['page']) ? trim($_GET['page']) : 'auth';
$action = isset($_GET['action']) ? trim($_GET['action']) : 'login';

switch ($page) {

    /* ================= AUTH ================= */
    case 'auth':

        $controller = new AuthController();

        if ($action === 'login' && $_SERVER['REQUEST_METHOD'] === 'GET') {
            $controller->showLogin();

        } elseif ($action === 'login' && $_SERVER['REQUEST_METHOD'] === 'POST') {
            $controller->handleLogin();

        } elseif ($action === 'logout') {
            $controller->logout();
        }

        break;

    /* ================= ADMIN ================= */
    case 'admin':

        if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
            header("Location: index.php?page=auth&action=login");
            exit();
        }

        $controller = new AdminController();

        if ($action === 'dashboard') {
            $controller->dashboard();
        }

        elseif ($action === 'specializations') {
            $controller->specializations();
        }

        elseif ($action === 'add_specialization') {
            $controller->addSpecialization();
        }

        elseif ($action === 'doctors') {
            $controller->doctors();
        }

        elseif ($action === 'add_doctor') {
            $controller->addDoctor();
        }

        elseif ($action === 'patients') {
            $controller->patients();
        }

        elseif ($action === 'add_patient') {
            $controller->addPatient();
        }

        elseif ($action === 'edit_patient') {
            $controller->editPatient();
        }

        elseif ($action === 'delete_patient') {
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                $controller->deletePatient();
            } else {
                header("Location: index.php?page=admin&action=patients");
            }
        }

        /* ================= APPOINTMENTS ================= */
        elseif ($action === 'appointments') {
            $controller->appointments();
        }

        elseif ($action === 'add_appointment') {
            $controller->addAppointment();
        }

        elseif ($action === 'updateStatus') {
            $controller->updateStatus();
        }

        break;

    /* ================= DEFAULT ================= */
    default:
        header("Location: index.php?page=auth&action=login");
        exit();
}