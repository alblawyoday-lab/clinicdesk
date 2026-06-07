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

    <li class="nav-item">
      <a href="index.php?page=admin&action=dashboard" class="nav-link text-white">
        الرئيسية
      </a>
    </li>
  </ul>

</nav>

<!-- Sidebar -->
<aside class="main-sidebar sidebar-dark-primary elevation-4"
       style="background: linear-gradient(180deg,#0b1220,#111c33);">

  <a href="#" class="brand-link text-center">
    <span class="brand-text font-weight-bold text-white">ClinicDesk Admin</span>
  </a>

  <div class="sidebar">

    <nav class="mt-2">
      <ul class="nav nav-pills nav-sidebar flex-column">

        <li class="nav-item">
          <a href="index.php?page=admin&action=dashboard" class="nav-link">
            <i class="nav-icon fas fa-tachometer-alt"></i>
            <p>الرئيسية</p>
          </a>
        </li>

        <li class="nav-item">
          <a href="index.php?page=admin&action=appointments" class="nav-link active">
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

  <div class="content-header">
    <div class="container-fluid">
      <h2 class="font-weight-bold">إضافة موعد جديد</h2>
      <p class="text-muted">إنشاء موعد جديد للمريض والطبيب</p>
    </div>
  </div>

  <section class="content">
    <div class="container-fluid">

      <div class="card shadow-lg border-0" style="border-radius:16px;">

        <div class="card-header bg-white">
          <h5 class="mb-0">
            <i class="fas fa-plus text-primary"></i>
            بيانات الموعد
          </h5>
        </div>

        <div class="card-body">

          <form action="index.php?page=admin&action=add_appointment" method="POST">

            <!-- Patient -->
            <div class="form-group">
              <label>المريض</label>
              <select name="patient_id" class="form-control" required>

                <?php foreach($patients as $patient): ?>
                  <option value="<?= $patient['id'] ?>">
                    <?= htmlspecialchars($patient['name']) ?>
                  </option>
                <?php endforeach; ?>

              </select>
            </div>

            <!-- Doctor (FIXED) -->
            <div class="form-group">
              <label>الطبيب</label>
              <select name="doctor_id" class="form-control" required>

                <?php foreach($doctors as $doctor): ?>
               <option value="<?= $doctor['id'] ?>">
                    <?= htmlspecialchars($doctor['name']) ?>
                  </option>
                <?php endforeach; ?>

              </select>
            </div>

            <!-- Date -->
            <div class="form-group">
              <label>التاريخ</label>
              <input type="date" name="appt_date" class="form-control" required>
            </div>

            <!-- Time -->
            <div class="form-group">
              <label>الوقت</label>
              <input type="time" name="appt_time" class="form-control" required>
            </div>

            <!-- Buttons -->
            <button type="submit" class="btn btn-success">
              <i class="fas fa-save"></i> حفظ الموعد
            </button>

            <a href="index.php?page=admin&action=appointments" class="btn btn-secondary">
              رجوع
            </a>

          </form>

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