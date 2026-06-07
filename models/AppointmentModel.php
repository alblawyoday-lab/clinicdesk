<?php

require_once __DIR__ . '/BaseModel.php';

class AppointmentModel extends BaseModel {

    // 📌 جلب كل المواعيد
    public function getAll() {
        $sql = "SELECT a.*, u.name as patient_name 
                FROM appointments a
                JOIN users u ON a.patient_id = u.id
                ORDER BY a.appt_date DESC, a.appt_time DESC";

        return $this->execute($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    // 📌 جلب مواعيد طبيب معين
    public function getAppointmentsByDoctor($doctor_id) {
        $sql = "SELECT a.*, u.name as patient_name, u.email as patient_email 
                FROM appointments a
                JOIN users u ON a.patient_id = u.id
                WHERE a.doctor_id = ?
                ORDER BY a.appt_date ASC, a.appt_time ASC";

        return $this->execute($sql, [$doctor_id])->fetchAll(PDO::FETCH_ASSOC);
    }

    // 📌 تغيير حالة الموعد
    public function updateStatus($id, $status) {
        $sql = "UPDATE appointments 
                SET status = ? 
                WHERE id = ?";

        return $this->execute($sql, [$status, $id]);
    }

    // ⭐⭐⭐ الإضافة المهمة: إنشاء موعد جديد
    public function create($data) {
        $sql = "INSERT INTO appointments 
                (patient_id, doctor_id, appt_date, appt_time, status)
                VALUES (?, ?, ?, ?, ?)";

        return $this->execute($sql, [
            $data['patient_id'],
            $data['doctor_id'],
            $data['appt_date'],
            $data['appt_time'],
            'pending'
        ]);
    }

    // 📌 (اختياري مهم) جلب موعد واحد
    public function getById($id) {
        $sql = "SELECT * FROM appointments WHERE id = ?";
        return $this->execute($sql, [$id])->fetch(PDO::FETCH_ASSOC);
    }

    // 📌 (اختياري) حذف موعد
    public function delete($id) {
        $sql = "DELETE FROM appointments WHERE id = ?";
        return $this->execute($sql, [$id]);
    }
}