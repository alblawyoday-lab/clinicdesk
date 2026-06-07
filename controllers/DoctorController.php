<?php
require_once __DIR__ . '/../core/BaseController.php';
require_once __DIR__ . '/../models/AppointmentModel.php';

class DoctorController extends BaseController
{
    private $apptModel;

    public function __construct()
    {
        if (session_status() === PHP_SESSION_NONE) session_start();
        
        $this->requireLogin();
        if ($_SESSION['user']['role'] !== 'doctor') {
            $this->redirect("index.php?page=auth&action=login");
        }

        $this->apptModel = new AppointmentModel();
    }

    public function myAppointments()
    {
        $doctor_id = $_SESSION['user']['id']; 
        $appointments = $this->apptModel->getAppointmentsByDoctor($doctor_id);
        
        $this->view('doctors/appointments', ['appointments' => $appointments]);
    }

    public function updateStatus()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = intval($_POST['id']);
            $status = $_POST['status']; 
            
            if ($this->apptModel->updateStatus($id, $status)) {
                $this->redirect("index.php?page=doctor&action=myAppointments&success=updated");
            } else {
                $this->redirect("index.php?page=doctor&action=myAppointments&error=failed");
            }
        }
    }
}