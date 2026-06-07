<?php
// views/admin/doctors.php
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
        <small class="text-muted">Doctors Panel</small>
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
          <a href="index.php?page=admin&action=doctors" class="nav-link active">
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
      <h2 class="font-weight-bold">إدارة الكادر الطبي</h2>
      <p class="text-muted">إضافة وإدارة بيانات الأطباء</p>
    </div>
  </div>

  <section class="content">
    <div class="container-fluid">

      <!-- Alerts -->
      <?php if (isset($_GET['success']) && $_GET['success'] === 'added'): ?>
        <div class="alert alert-success shadow-sm">تم إضافة الطبيب بنجاح ✔</div>
      <?php endif; ?>

      <?php if (isset($_GET['error']) && $_GET['error'] === 'email_exists'): ?>
        <div class="alert alert-danger shadow-sm">هذا البريد مستخدم مسبقاً ⚠</div>
      <?php endif; ?>

      <div class="row">

        <!-- FORM -->
        <div class="col-lg-4 col-md-5 col-12">

          <div class="card shadow-lg border-0" style="border-radius:16px;">
            <div class="card-header bg-primary text-white">
              <h5 class="mb-0">➕ إضافة طبيب جديد</h5>
            </div>

            <form action="index.php?page=admin&action=add_doctor" method="POST">
              <?php echo CSRF::insertField(); ?>

              <div class="card-body">

                <div class="form-group">
                  <label>اسم الطبيب</label>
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

                <div class="form-group">
                  <label>التخصص</label>
                  <select name="specialization_id" class="form-control" required>
                    <option value="">اختر التخصص</option>
                    <?php foreach ($specializations as $spec): ?>
                      <option value="<?php echo $spec['id']; ?>">
                        <?php echo htmlspecialchars($spec['name']); ?>
                      </option>
                    <?php endforeach; ?>
                  </select>
                </div>

              </div>

              <div class="card-footer">
                <button class="btn btn-success btn-block">
                  حفظ الطبيب
                </button>
              </div>

            </form>
          </div>

        </div>

        <!-- TABLE -->
        <div class="col-lg-8 col-md-7 col-12">

          <div class="card shadow-lg border-0" style="border-radius:16px;">

            <div class="card-header bg-white">
              <h5 class="mb-0">👨‍⚕️ قائمة الأطباء</h5>
            </div>

            <div class="card-body p-0">

              <div class="table-responsive">

                <table class="table table-hover table-striped mb-0 text-center">

                  <thead class="bg-light">
                    <tr>
                      <th>#</th>
                      <th>الاسم</th>
                      <th>التخصص</th>
                      <th>الإيميل</th>
                      <th>الحالة</th>
                    </tr>
                  </thead>

                  <tbody>

                    <?php if (empty($doctors)): ?>
                      <tr>
                        <td colspan="5" class="text-muted py-4">
                          لا يوجد أطباء حالياً
                        </td>
                      </tr>
                    <?php else: $i = 1; foreach ($doctors as $doc): ?>
                      <tr>
                        <td><?php echo $i++; ?></td>

                        <td class="font-weight-bold">
                          <i class="fas fa-user-md text-primary"></i>
                          <?php echo htmlspecialchars($doc['name']); ?>
                        </td>

                        <td>
                          <span class="badge badge-info">
                            <?php echo htmlspecialchars($doc['specialization_name']); ?>
                          </span>
                        </td>

                        <td class="text-muted">
                          <?php echo htmlspecialchars($doc['email']); ?>
                        </td>

                        <td>
                          <span class="badge badge-success">نشط</span>
                        </td>

                      </tr>
                    <?php endforeach; endif; ?>

                  </tbody>

                </table>

              </div>

            </div>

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