<?php
// تأكد من استدعاء ملف القاعدة مرة واحدة فقط
require_once __DIR__ . '/../config/Database.php';

// نستخدم abstract class لضمان أن BaseModel لا يتم استخدامه مباشرة بل يرث منه
if (!class_exists('BaseModel')) {
    abstract class BaseModel {
        protected $db;

        public function __construct() {
            // نستخدم getInstance() ثم getConnection() بناءً على ما كتبته في الـ abstract class
            $this->db = Database::getInstance()->getConnection();
        }

        protected function execute($sql, $params = []) {
            try {
                $stmt = $this->db->prepare($sql);
                
                if (!empty($params) && is_array($params)) {
                    $stmt->execute($params);
                } else {
                    $stmt->execute();
                }
                
                return $stmt;
                
            } catch (PDOException $e) {
                die("خطأ في استعلام قاعدة البيانات <br> الاستعلام: " . htmlspecialchars($sql) . "<br> الرسالة: " . $e->getMessage());
            }
        }
    }
}