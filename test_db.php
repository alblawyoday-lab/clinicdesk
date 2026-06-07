<?php
$conn = new mysqli('localhost', 'root', '', 'clinicdesk_db');
if ($conn->connect_error) {
    die("فشل الاتصال: " . $conn->connect_error);
}
echo "تم الاتصال بقاعدة البيانات بنجاح!";
?>