<?php

require_once __DIR__ . '/BaseModel.php';

class DoctorModel extends BaseModel
{
    public function getAll()
    {
        $sql = "SELECT 
                    d.id,
                    d.user_id,
                    d.specialization_id,
                    u.name,
                    u.email,
                    s.name AS specialization_name
                FROM doctors d
                JOIN users u ON d.user_id = u.id
                LEFT JOIN specializations s ON d.specialization_id = s.id";

        return $this->execute($sql)->fetchAll(PDO::FETCH_ASSOC);
    }
}