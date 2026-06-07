<?php

class UserModel extends BaseModel
{

    public function find($id)
    {
        return $this->findById($id);
    }

    public function findById($id)
    {
        $sql = "SELECT * FROM users WHERE id = ?";
        $stmt = $this->execute($sql, [$id]);
        return $stmt->fetch();
    }

    public function findByEmail($email)
    {
        $sql = "SELECT * FROM users WHERE email = ?";
        $stmt = $this->execute($sql, [$email]);
        return $stmt->fetch();
    }

    public function create($data)
    {
        $sql = "INSERT INTO users (name, email, password, role, profile_image, status) VALUES (?, ?, ?, ?, ?, ?)";
        $params = [$data['name'], $data['email'], $data['password'], $data['role'], $data['profile_image'] ?? 'default.png', $data['status'] ?? 'active'];
        $this->execute($sql, $params);
        return $this->db->lastInsertId();
    }

    public function update($id, $data)
    {
        $fields = [];
        $params = [];
        foreach ($data as $key => $value) {
            $fields[] = "$key = ?";
            $params[] = $value;
        }
        $params[] = $id;
        $sql = "UPDATE users SET " . implode(', ', $fields) . " WHERE id = ?";
        $stmt = $this->execute($sql, $params);
        return $stmt->rowCount() >= 0;
    }

    public function delete($id)
    {
        $user = $this->findById($id);
        if ($user && $user['role'] === 'admin') {
            return false;
        }

        try {
            $this->db->exec("SET FOREIGN_KEY_CHECKS = 0");

            $this->execute("DELETE FROM appointments WHERE patient_id = ?", [$id]);

            $this->execute("DELETE FROM patients WHERE user_id = ?", [$id]);

            $stmt = $this->execute("DELETE FROM users WHERE id = ?", [$id]);

            $this->db->exec("SET FOREIGN_KEY_CHECKS = 1");

            return $stmt->rowCount() > 0;
        } catch (Exception $e) {
            $this->db->exec("SET FOREIGN_KEY_CHECKS = 1");
            error_log("Delete Error: " . $e->getMessage());
            return false;
        }
    }

    public function updateStatus($id, $status)
    {
        $sql = "UPDATE users SET status = ? WHERE id = ?";
        $stmt = $this->execute($sql, [$status, $id]);
        return $stmt->rowCount() > 0;
    }

    public function countAll($role = "")
    {
        if ($role) {
            $sql = "SELECT COUNT(*) as total FROM users WHERE role = ?";
            $stmt = $this->execute($sql, [$role]);
        } else {
            $sql = "SELECT COUNT(*) as total FROM users";
            $stmt = $this->execute($sql);
        }
        $result = $stmt->fetch();
        return $result['total'] ?? 0;
    }
}