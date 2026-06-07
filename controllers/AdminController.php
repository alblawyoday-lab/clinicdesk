<?php

require_once __DIR__ . '/../models/BaseModel.php';
require_once __DIR__ . '/../models/UserModel.php';
require_once __DIR__ . '/../models/PatientModel.php';
require_once __DIR__ . '/../models/DoctorModel.php';
require_once __DIR__ . '/../models/SpecializationModel.php';
require_once __DIR__ . '/../models/AppointmentModel.php'; // ⭐ مهم جداً

class AdminController
{
    private $userModel;
    private $specModel;
    private $doctorModel;
    private $patientModel;
    private $appointmentModel;

    public function __construct()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
            header("Location: index.php?page=auth&action=login");
            exit();
        }

        $this->userModel = new UserModel();
        $this->specModel = new SpecializationModel();
        $this->doctorModel = new DoctorModel();
        $this->patientModel = new PatientModel();
        $this->appointmentModel = new AppointmentModel();
    }

    /* ================= DASHBOARD ================= */
    public function dashboard()
    {
        $stats = [
            'total_doctors'  => $this->userModel->countAll('doctor'),
            'total_patients' => $this->userModel->countAll('patient'),
            'total_appts'    => count($this->appointmentModel->getAll()) // ⭐ تعديل مهم
        ];

        require_once __DIR__ . '/../views/admin/dashboard.php';
    }

    /* ================= SPECIALIZATIONS ================= */
    public function specializations()
    {
        $specializations = $this->specModel->getAll();
        require_once __DIR__ . '/../views/admin/specializations.php';
    }

    public function addSpecialization()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!isset($_POST['csrf_token']) || !CSRF::validateToken($_POST['csrf_token'])) die("خطأ أمني.");

            $name = trim($_POST['name'] ?? '');

            if (!empty($name) && $this->specModel->create($name)) {
                header("Location: index.php?page=admin&action=specializations&success=added");
            } else {
                header("Location: index.php?page=admin&action=specializations&error=failed");
            }

            exit();
        }
    }

    /* ================= DOCTORS ================= */
    public function doctors()
    {
        $doctors = $this->doctorModel->getAll();
        $specializations = $this->specModel->getAll();

        require_once __DIR__ . '/../views/admin/doctors.php';
    }

    public function addDoctor()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            if (!isset($_POST['csrf_token']) || !CSRF::validateToken($_POST['csrf_token'])) die("خطأ أمني.");

            $email = trim($_POST['email'] ?? '');

            if (!$this->userModel->findByEmail($email)) {

                $userData = [
                    'name' => $_POST['name'],
                    'email' => $email,
                    'role' => 'doctor',
                    'password' => password_hash($_POST['password'], PASSWORD_BCRYPT),
                    'profile_image' => 'default.png',
                    'status' => 'active'
                ];

                $userId = $this->userModel->create($userData);
                $this->doctorModel->create($userId, $_POST['specialization_id']);

                header("Location: index.php?page=admin&action=doctors&success=added");

            } else {
                header("Location: index.php?page=admin&action=doctors&error=email_exists");
            }

            exit();
        }
    }

    /* ================= PATIENTS ================= */
    public function patients()
    {
        $patients = $this->patientModel->getAll();
        require_once __DIR__ . '/../views/admin/patients.php';
    }

    public function deletePatient()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header("Location: index.php?page=admin&action=patients");
            exit();
        }

        if (!isset($_POST['csrf_token']) || !CSRF::validateToken($_POST['csrf_token'])) {
            die("خطأ أمني.");
        }

        $id = (int)($_POST['id'] ?? 0);

        if ($id > 0) {
            $this->patientModel->delete($id);
            header("Location: index.php?page=admin&action=patients&success=deleted");
        } else {
            header("Location: index.php?page=admin&action=patients&error=failed");
        }

        exit();
    }

    public function editPatient()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            if (!isset($_POST['csrf_token']) || !CSRF::validateToken($_POST['csrf_token'])) {
                die("خطأ أمني.");
            }

            $id = (int)$_POST['id'];

            $data = [
                'name'  => trim($_POST['name']),
                'email' => trim($_POST['email'])
            ];

            if ($this->userModel->update($id, $data)) {
                header("Location: index.php?page=admin&action=patients&success=updated");
            } else {
                header("Location: index.php?page=admin&action=edit_patient&id=$id&error=failed");
            }

            exit();
        }

        $patient_id = (int)($_GET['id'] ?? 0);
        $patient = $this->userModel->find($patient_id);

        if (!$patient) die("المريض غير موجود.");

        require_once __DIR__ . '/../views/admin/edit_patient.php';
    }

    public function addPatient()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'GET') {
            require_once __DIR__ . '/../views/admin/add_patient.php';
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $name = trim($_POST['name'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';

            if (empty($name) || empty($email) || empty($password)) {
                header("Location: index.php?page=admin&action=add_patient&error=missing_data");
                exit();
            }

            $userData = [
                'name' => $name,
                'email' => $email,
                'password' => password_hash($password, PASSWORD_BCRYPT),
                'role' => 'patient',
                'status' => 'active'
            ];

            $userId = $this->userModel->create($userData);

            if ($userId) {
                $this->patientModel->create($userId);
                header("Location: index.php?page=admin&action=patients&success=added");
            } else {
                header("Location: index.php?page=admin&action=add_patient&error=failed");
            }

            exit();
        }
    }

    /* ================= APPOINTMENTS ================= */

    public function appointments()
    {
        $appointments = $this->appointmentModel->getAll();

        // ❌ تم إزالة die لأنه كان يوقف الصفحة حتى لو فيه بيانات
        require_once __DIR__ . '/../views/admin/appointments.php';
    }

    /* ================= ADD APPOINTMENT ================= */
    public function addAppointment()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'GET') {

            $patients = $this->patientModel->getAll();
            $doctors  = $this->doctorModel->getAll();

            require_once __DIR__ . '/../views/admin/add_appointment.php';
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $this->appointmentModel->create([
                'patient_id' => $_POST['patient_id'],
                'doctor_id'  => $_POST['doctor_id'],
                'appt_date'  => $_POST['appt_date'],
                'appt_time'  => $_POST['appt_time']
            ]);

            header("Location: index.php?page=admin&action=appointments&success=added");
            exit();
        }
    }

    /* ================= UPDATE STATUS ================= */
    public function updateStatus()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $id = $_POST['id'];
            $status = $_POST['status'];

            $this->appointmentModel->updateStatus($id, $status);

            header("Location: index.php?page=admin&action=appointments");
            exit();
        }
    }
}