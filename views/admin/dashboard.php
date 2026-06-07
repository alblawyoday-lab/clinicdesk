<?php
// views/admin/dashboard.php
require_once __DIR__ . '/../partials/header.php';
?>

<body class="hold-transition sidebar-mini layout-fixed">
<div class="wrapper" style="direction: rtl; text-align: right;">

<!-- Navbar -->
<nav class="main-header navbar navbar-expand navbar-dark shadow-sm"
     style="background: linear-gradient(135deg,#0f172a,#1e3a8a);">

  <ul class="navbar-nav">
    <li class="nav-item">
      <a class="nav-link" data-widget="pushmenu" href="#" role="button">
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
        <small class="text-muted">لوحة التحكم</small>
      </div>
    </div>

    <nav class="mt-2">
      <ul class="nav nav-pills nav-sidebar flex-column">

        <li class="nav-item">
          <a href="index.php?page=admin&action=dashboard" class="nav-link active">
            <i class="nav-icon fas fa-tachometer-alt"></i>
            <p>الرئيسية</p>
          </a>
        </li>

        <li class="nav-item">
          <a href="index.php?page=admin&action=doctors" class="nav-link">
            <i class="nav-icon fas fa-user-md"></i>
            <p>الأطباء</p>
          </a>
        </li>

        <li class="nav-item">
          <a href="index.php?page=admin&action=patients" class="nav-link">
            <i class="nav-icon fas fa-user-injured"></i>
            <p>المرضى</p>
          </a>
        </li>

        <li class="nav-item">
          <a href="index.php?page=admin&action=appointments" class="nav-link">
            <i class="nav-icon fas fa-calendar-alt"></i>
            <p>المواعيد</p>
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
      <h2 class="font-weight-bold">لوحة التحكم</h2>
      <p class="text-muted">نظرة شاملة على النظام</p>
    </div>
  </div>

  <section class="content">
    <div class="container-fluid">

      <!-- STATS -->
      <div class="row">

        <!-- Doctors -->
        <div class="col-lg-4 col-md-6 col-12">
          <div class="small-box text-white shadow-lg"
               style="background:linear-gradient(135deg,#2563eb,#1d4ed8);border-radius:18px;">
            <div class="inner text-right">
              <h2><?php echo $stats['total_doctors'] ?? 0; ?></h2>
              <p>الأطباء</p>
            </div>
            <div class="icon">
              <i class="fas fa-user-md"></i>
            </div>
            <a href="index.php?page=admin&action=doctors" class="small-box-footer text-white">
              عرض التفاصيل <i class="fas fa-arrow-circle-left"></i>
            </a>
          </div>
        </div>

        <!-- Patients -->
        <div class="col-lg-4 col-md-6 col-12">
          <div class="small-box text-white shadow-lg"
               style="background:linear-gradient(135deg,#10b981,#059669);border-radius:18px;">
            <div class="inner text-right">
              <h2><?php echo $stats['total_patients'] ?? 0; ?></h2>
              <p>المرضى</p>
            </div>
            <div class="icon">
              <i class="fas fa-user-injured"></i>
            </div>
            <a href="index.php?page=admin&action=patients" class="small-box-footer text-white">
              عرض التفاصيل <i class="fas fa-arrow-circle-left"></i>
            </a>
          </div>
        </div>

        <!-- Appointments -->
        <div class="col-lg-4 col-md-12 col-12">
          <div class="small-box text-white shadow-lg"
               style="background:linear-gradient(135deg,#f59e0b,#d97706);border-radius:18px;">
            <div class="inner text-right">
              <h2><?php echo $stats['total_appts'] ?? 0; ?></h2>
              <p>المواعيد</p>
            </div>
            <div class="icon">
              <i class="fas fa-calendar-check"></i>
            </div>
            <a href="index.php?page=admin&action=appointments" class="small-box-footer text-white">
              عرض التفاصيل <i class="fas fa-arrow-circle-left"></i>
            </a>
          </div>
        </div>

      </div>

      <!-- QUICK ACTIONS -->
      <div class="row mt-4">

        <div class="col-md-12">
          <div class="card shadow-lg border-0" style="border-radius:16px;">
            <div class="card-body text-right">

              <h4 class="mb-3">🚀 اختصارات سريعة</h4>

              <a href="index.php?page=admin&action=doctors" class="btn btn-primary ml-2">
                <i class="fas fa-user-md"></i> إضافة طبيب
              </a>

              <a href="index.php?page=admin&action=patients" class="btn btn-success ml-2">
                <i class="fas fa-user-injured"></i> إضافة مريض
              </a>

              <a href="index.php?page=admin&action=appointments" class="btn btn-warning text-white ml-2">
                <i class="fas fa-calendar-plus"></i> حجز موعد
              </a>

            </div>
          </div>
        </div>

      </div>

    </div>
  </section>
</div>

<!-- Footer -->
<footer class="main-footer text-center bg-white border-0">
  <strong>© 2026 ClinicDesk - جميع الحقوق محفوظة</strong>
</footer>

</div>

<?php require_once __DIR__ . '/../partials/footer.php'; ?>