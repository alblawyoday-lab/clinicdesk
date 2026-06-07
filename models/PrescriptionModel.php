<?php

class PrescriptionModel extends BaseModel
{

    public function findByAppointmentId($apptId)
    {
        $sql = "SELECT * FROM prescriptions WHERE appointment_id = ?";
        $stmt = $this->execute($sql, "i", [$apptId]);
        return $stmt->get_result()->fetch_assoc();
    }

    public function create($data)
    {
        $sql = "INSERT INTO prescriptions (appointment_id, notes, file_path) VALUES (?, ?, ?)";
        $this->execute($sql, "iss", [
            $data['appointment_id'],
            $data['notes'],
            $data['file_path'] ?? null
        ]);
        return $this->db->insert_id;
    }
}
