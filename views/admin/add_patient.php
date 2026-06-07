<?php
require_once __DIR__ . '/../partials/header.php';
?>

<body class="hold-transition sidebar-mini layout-fixed">
<div class="wrapper" style="direction: rtl; text-align: right;">

<!-- Navbar -->
<nav class="main-header navbar navbar-expand navbar-dark"
     style="background: linear-gradient(135deg,#0f172a,#1e3a8a);">

  <ul class="navbar-nav">
    <li class="nav-item">
      <a class="nav-link" data-widget="pushmenu" href="#">
        <i class="fas fa-bars"></i>
      </a>
    </li>

    <li class="nav-item d-none d-sm-inline-block">
      <a href="index.php?page=admin&action=dashboard" class="nav-link text-white">
        الرئيسية
      </a>
    </li>
  </ul>

  <ul class="navbar-nav mr-auto">
    <li class="nav-item">
      <a class="nav-link text-white" href="index.php?page=auth&action=logout">
        <i class="fas fa-sign-out-alt"></i> تسجيل الخروج
      </a>
    </li>
  </ul>
</nav>

<!-- Sidebar -->
<aside class="main-sidebar sidebar-dark-primary elevation-4"
       style="background: linear-gradient(180deg,#0b1220,#111c33);">

  <a href="#" class="brand-link text-center">
    <span class="brand-text font-weight-bold text-white">
      ClinicDesk Admin
    </span>
  </a>

  <div class="sidebar">

    <div class="user-panel mt-3 pb-3 mb-3 d-flex align-items-center">
      <div class="image pr-2">
        <img src="https://cdn-icons-png.flaticon.com/512/3135/3135715.png"
             class="img-circle elevation-3"
             style="width:45px;height:45px;border:2px solid #3b82f6;">
      </div>

      <div class="info">
        <a href="#" class="d-block text-white">
          <?php echo htmlspecialchars(Auth::user('name') ?? 'Admin'); ?>
        </a>
        <small class="text-muted">Add Patient</small>
      </div>
    </div>

    <nav class="mt-2">
      <ul class="nav nav-pills nav-sidebar flex-column">

        <li class="nav-item">
          <a href="index.php?page=admin&action=dashboard" class="nav-link">
            <i class="nav-icon fas fa-tachometer-alt"></i>
            <p>الرئيسية</p>
          </a>
        </li>

        <li class="nav-item">
          <a href="index.php?page=admin&action=patients" class="nav-link active">
            <i class="nav-icon fas fa-user-injured"></i>
            <p>المرضى</p>
          </a>
        </li>

      </ul>
    </nav>
  </div>
</aside>

<!-- Content -->
<div class="content-wrapper" style="background:#f1f5f9;">

  <!-- Header -->
  <div class="content-header">
    <div class="container-fluid">
      <h2 class="font-weight-bold">➕ إضافة مريض جديد</h2>
      <p class="text-muted">إنشاء حساب جديد للمريض داخل النظام</p>
    </div>
  </div>

  <section class="content">
    <div class="container-fluid">

      <!-- Error -->
      <?php if (isset($_GET['error'])): ?>
        <div class="alert alert-danger shadow-sm">
          <?php
            if ($_GET['error'] === 'empty') echo "يرجى تعبئة جميع الحقول ⚠";
            elseif ($_GET['error'] === 'email_exists') echo "البريد مستخدم مسبقاً ⚠";
            else echo "حدث خطأ غير متوقع";
          ?>
        </div>
      <?php endif; ?>

      <div class="row justify-content-center">

        <div class="col-lg-6 col-md-8 col-12">

          <!-- FORM CARD -->
          <div class="card shadow-lg border-0" style="border-radius:18px;">

            <div class="card-header bg-primary text-white">
              <h5 class="mb-0">👤 بيانات المريض</h5>
            </div>

            <form action="index.php?page=admin&action=add_patient" method="POST">
              <?php echo CSRF::insertField(); ?>

              <div class="card-body">

                <div class="form-group">
                  <label>اسم المريض</label>
                  <input type="text" name="name" class="form-control" required>
                </div>

                <div class="form-group">
                  <label>البريد الإلكتروني</label>
                  <input type="email" name="email" class="form-control" required>
                </div>

                <div class="form-group">
                  <label>كلمة المرور</label>
                  <input type="password" name="password" class="form-control" required>
                </div>

              </div>

              <div class="card-footer d-flex justify-content-between">

                <a href="index.php?page=admin&action=patients"
                   class="btn btn-light border">
                  إلغاء
                </a>

                <button type="submit" class="btn btn-success">
                  حفظ المريض ✔
                </button>

              </div>

            </form>

          </div>

        </div>

      </div>

    </div>
  </section>
</div>

<!-- Footer -->
<footer class="main-footer text-center bg-white border-0">
  <strong>© 2026 ClinicDesk</strong>
</footer>

</div>

<?php require_once __DIR__ . '/../partials/footer.php'; ?>