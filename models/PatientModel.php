<?php

class PatientModel extends BaseModel {

public function getAll() {
    $sql = "SELECT u.id, u.name, u.email, u.status, p.id as patient_id 
            FROM users u 
            JOIN patients p ON u.id = p.user_id";
    return $this->execute($sql)->fetchAll();
}

    public function create($userId) {
        $sql = "INSERT INTO patients (user_id) VALUES (?)";
        return $this->execute($sql, [$userId]);
    }
    
public function delete($id) {
    try {
        $sqlAppts = "DELETE FROM appointments WHERE patient_id = :id";
        $stmtAppts = $this->db->prepare($sqlAppts);
        $stmtAppts->execute(['id' => $id]);

        $sqlPatient = "DELETE FROM patients WHERE user_id = :id"; 
        $stmtPatient = $this->db->prepare($sqlPatient);
        $stmtPatient->execute(['id' => $id]);

        $sqlUser = "DELETE FROM users WHERE id = :id";
        $stmtUser = $this->db->prepare($sqlUser);
        $stmtUser->execute(['id' => $id]);

        return true;
    } catch (PDOException $e) {
        return false;
    }
}
}
