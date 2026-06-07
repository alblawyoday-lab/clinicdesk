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
    <span class="brand-text font-weight-bold text-white">ClinicDesk Admin</span>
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
        <small class="text-muted">Appointments Panel</small>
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
      <h2 class="font-weight-bold">إدارة المواعيد</h2>
      <p class="text-muted">متابعة جميع مواعيد المرضى</p>
    </div>
  </div>

  <section class="content">
    <div class="container-fluid">

      <!-- زر إضافة موعد جديد -->
      <a href="index.php?page=admin&action=add_appointment"
         class="btn btn-primary mb-3">
         <i class="fas fa-plus"></i> إضافة موعد جديد
      </a>

      <!-- Card -->
      <div class="card shadow-lg border-0" style="border-radius:16px;">

        <div class="card-header bg-white">
          <h5 class="mb-0">
            <i class="fas fa-calendar-alt text-primary"></i>
            قائمة المواعيد
          </h5>
        </div>

        <div class="card-body p-0">

          <div class="table-responsive">

            <table class="table table-hover table-striped text-center mb-0">

              <thead class="bg-light">
                <tr>
                  <th>#</th>
                  <th>المريض</th>
                  <th>التاريخ</th>
                  <th>الوقت</th>
                  <th>الحالة</th>
                  <th>تغيير الحالة</th>
                </tr>
              </thead>

              <tbody>

              <?php if (empty($appointments)): ?>

                <tr>
                  <td colspan="6" class="text-muted py-4">
                    لا توجد مواعيد حالياً
                  </td>
                </tr>

              <?php else: ?>

                <?php $i = 1; foreach ($appointments as $appt): ?>

                <tr>

                  <td><?= $i++ ?></td>

                  <td class="font-weight-bold">
                    <i class="fas fa-user text-primary"></i>
                    <?= htmlspecialchars($appt['patient_name']) ?>
                  </td>

                  <td><?= htmlspecialchars($appt['appt_date']) ?></td>

                  <td><?= htmlspecialchars($appt['appt_time']) ?></td>

                  <td>

                    <?php if ($appt['status'] == 'pending'): ?>
                      <span class="badge badge-warning">قيد الانتظار</span>

                    <?php elseif ($appt['status'] == 'confirmed'): ?>
                      <span class="badge badge-success">مؤكد</span>

                    <?php elseif ($appt['status'] == 'completed'): ?>
                      <span class="badge badge-primary">مكتمل</span>

                    <?php else: ?>
                      <span class="badge badge-danger">ملغي</span>
                    <?php endif; ?>

                  </td>

                  <td>
                    <form action="index.php?page=admin&action=updateStatus"
                          method="POST">

                      <input type="hidden" name="id" value="<?= $appt['id'] ?>">

                      <select name="status"
                              class="form-control form-control-sm"
                              onchange="this.form.submit()">

                        <option value="pending" <?= $appt['status']=='pending'?'selected':'' ?>>
                          قيد الانتظار
                        </option>

                        <option value="confirmed" <?= $appt['status']=='confirmed'?'selected':'' ?>>
                          مؤكد
                        </option>

                        <option value="completed" <?= $appt['status']=='completed'?'selected':'' ?>>
                          مكتمل
                        </option>

                        <option value="canceled" <?= $appt['status']=='canceled'?'selected':'' ?>>
                          ملغي
                        </option>

                      </select>

                    </form>
                  </td>

                </tr>

                <?php endforeach; ?>

              <?php endif; ?>

              </tbody>

            </table>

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