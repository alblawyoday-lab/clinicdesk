<?php
require_once __DIR__ . '/../partials/header.php';
?>

<style>
body.login-page{
    background: linear-gradient(135deg,#0f172a,#1e3a8a) !important;
    min-height:100vh;
    display:flex;
    align-items:center;
    justify-content:center;
}

.login-box{
    width:380px;
}

.card{
    border:none !important;
    border-radius:18px !important;
    box-shadow:0 20px 50px rgba(0,0,0,0.25) !important;
    overflow:hidden;
}

.login-logo a{
    color:white !important;
    font-size:28px;
    font-weight:bold;
}

.login-logo b{
    color:#60a5fa;
}

.login-card-body{
    padding:30px !important;
}

.login-box-msg{
    font-weight:600;
    color:#64748b;
}

.form-control{
    border-radius:12px !important;
    padding:12px !important;
    border:1px solid #e2e8f0;
    transition:0.3s;
}

.form-control:focus{
    border-color:#3b82f6;
    box-shadow:0 0 0 0.2rem rgba(59,130,246,.2);
}

.btn-primary{
    background:linear-gradient(135deg,#2563eb,#1e40af) !important;
    border:none !important;
    border-radius:12px !important;
    padding:12px !important;
    font-weight:bold;
    transition:0.3s;
}

.btn-primary:hover{
    transform:translateY(-2px);
    box-shadow:0 10px 20px rgba(37,99,235,0.4);
}

.alert{
    border-radius:12px !important;
}

</style>

<body class="hold-transition login-page" style="direction: rtl; text-align: right;">

<div class="login-box">

  <!-- LOGO -->
  <div class="login-logo mb-4 text-center">
    <a href="#"><b>Clinic</b>Desk</a>
  </div>

  <!-- CARD -->
  <div class="card">

    <div class="card-body login-card-body">

      <p class="login-box-msg">تسجيل الدخول إلى لوحة التحكم</p>

      <!-- ERROR -->
      <?php if (isset($_GET['error'])): ?>
        <div class="alert alert-danger">
          <?php
            switch($_GET['error']) {
              case 'empty_fields': echo "يرجى إدخال جميع البيانات."; break;
              case 'invalid_credentials': echo "بيانات الدخول غير صحيحة."; break;
              case 'suspended': echo "الحساب موقوف حالياً."; break;
              default: echo "حدث خطأ غير متوقع.";
            }
          ?>
        </div>
      <?php endif; ?>

      <!-- FORM -->
      <form action="index.php?page=auth&action=login" method="post">

        <?php echo CSRF::insertField(); ?>

        <div class="form-group">
          <input type="email" name="email"
                 class="form-control"
                 placeholder="البريد الإلكتروني"
                 required>
        </div>

        <div class="form-group">
          <input type="password" name="password"
                 class="form-control"
                 placeholder="كلمة المرور"
                 required>
        </div>

        <button type="submit" class="btn btn-primary btn-block mt-3">
          دخول النظام
        </button>

      </form>

    </div>

  </div>

</div>

<?php require_once __DIR__ . '/../partials/footer.php'; ?>