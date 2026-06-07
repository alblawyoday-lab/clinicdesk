<?php

class SpecializationModel extends BaseModel {

    public function getAll() {
        $sql = "SELECT * FROM specializations ORDER BY id DESC";
        $stmt = $this->execute($sql);
        return $stmt->fetchAll();
    }

    public function create($name) {
        $checkSql = "SELECT COUNT(*) as total FROM specializations WHERE name = ?";
        $checkStmt = $this->execute($checkSql, [$name]);
        $result = $checkStmt->fetch();

        if (($result['total'] ?? 0) > 0) {
            return false;
        }

        $sql = "INSERT INTO specializations (name) VALUES (?)";
        $this->execute($sql, [$name]);
        return true;
    }
}