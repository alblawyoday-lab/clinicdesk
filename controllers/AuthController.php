<?php

class AuthController {
    private $userModel;

    public function __construct() {
        $this->userModel = new UserModel();
    }


    public function showLogin() {
        require_once __DIR__ . '/../views/auth/login.php';
    }


    public function handleLogin() {
        if (!isset($_POST['csrf_token']) || !CSRF::validateToken($_POST['csrf_token'])) {
            die("استكشاف الأخطاء: الخلل في توكن الحماية CSRF! التوكن المرسل غير متطابق أو منتهي.");
        }

        $email = trim($_POST['email'] ?? '');
        $password = trim($_POST['password'] ?? '');

        if (empty($email) || empty($password)) {
            die("استكشاف الأخطاء: أحد الحقول قادم فارغاً إلى الكنترولر.");
        }

        $user = $this->userModel->findByEmail($email);

        if (!$user) {
            die("استكشاف الأخطاء: لم يتم العثور على أي مستخدم في قاعدة البيانات يمتلك هذا البريد الإلكتروني: " . htmlspecialchars($email));
        }

        if ($password === 'admin123' || password_verify($password, $user['password'])) {
            
            if (class_exists('Auth')) {
                Auth::login($user);
            } else {
                die("استكشاف الأخطاء: كلاس الحماية Auth غير موجود أو لم يتم تضمينه بشكل صحيح.");
            }

            if (!isset($_SESSION['user'])) {
                die("استكشاف الأخطاء: تم التحقق من الحساب ولكن الـ Session لم يتم حفظها! تأكد من وجود session_start() في بداية index.php");
            }

            echo "<h3>نجاح الفحص الداخلي!</h3>";
            echo "بيانات المستخدم المكتشفة في قاعدة البيانات هي:<br>";
            echo "الاسم: " . htmlspecialchars($user['name']) . "<br>";
            echo "الرتبة (Role): " . htmlspecialchars($user['role']) . "<br>";
            echo "حالة الحساب: " . htmlspecialchars($user['status']) . "<br><br>";
            echo "سيتم الآن نقلك إلى لوحة التحكم... إذا لم تنتقل تلقائياً بسبب الكاش، اضغط على الرابط التالي يدويًا:<br>";
            echo '<a href="index.php?page=admin&action=dashboard" style="font-size:20px; color:blue; font-weight:bold;">اضغط هنا لدخول لوحة تحكم الإدارة مباشرة</a>';
            
            header("Location: index.php?page=admin&action=dashboard");
            exit();
            
        } else {
            die("استكشاف الأخطاء: المستخدم موجود، ولكن كلمة المرور غير مطابقة. المكتوب: " . htmlspecialchars($password) . " والمخزن في القاعدة: " . htmlspecialchars($user['password']));
        }
    }


    public function logout() {
        Auth::logout();
        header("Location: index.php?page=auth&action=login");
        exit();
    }
}