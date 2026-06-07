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
        <small class="text-muted">Patients Panel</small>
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
          <a href="index.php?page=admin&action=patients" class="nav-link active">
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
      <h2 class="font-weight-bold">إدارة المرضى</h2>
      <p class="text-muted">عرض وإدارة بيانات المرضى</p>
    </div>
  </div>

  <section class="content">
    <div class="container-fluid">

      <!-- Alerts -->
      <?php if (isset($_GET['success'])): ?>
        <div class="alert alert-success shadow-sm">
          <?php
            if ($_GET['success'] === 'added') echo "تم إضافة المريض بنجاح ✔";
            elseif ($_GET['success'] === 'updated') echo "تم تحديث بيانات المريض ✔";
            elseif ($_GET['success'] === 'deleted') echo "تم حذف المريض ✔";
          ?>
        </div>
      <?php endif; ?>

      <?php if (isset($_GET['error'])): ?>
        <div class="alert alert-danger shadow-sm">
          <?php
            if ($_GET['error'] === 'email_exists') echo "هذا البريد مستخدم مسبقاً ⚠";
            elseif ($_GET['error'] === 'not_found') echo "المريض غير موجود ⚠";
            elseif ($_GET['error'] === 'delete_failed') echo "لا يمكن حذف المريض ⚠";
            else echo "خطأ غير معروف";
          ?>
        </div>
      <?php endif; ?>

      <!-- Table Card -->
      <div class="card shadow-lg border-0" style="border-radius:16px;">

        <div class="card-header bg-white d-flex justify-content-between align-items-center">
          <h5 class="mb-0">👨‍⚕️ قائمة المرضى</h5>

          <a href="index.php?page=admin&action=add_patient"
             class="btn btn-primary btn-sm">
            <i class="fas fa-plus"></i> إضافة مريض
          </a>
        </div>

        <div class="card-body p-0">

          <div class="table-responsive">

            <table class="table table-hover table-striped text-center mb-0">

              <thead class="bg-light">
                <tr>
                  <th>#</th>
                  <th>الاسم</th>
                  <th>الإيميل</th>
                  <th>الحالة</th>
                  <th>الإجراءات</th>
                </tr>
              </thead>

              <tbody>

              <?php if (empty($patients)): ?>
                <tr>
                  <td colspan="5" class="text-muted py-4">
                    لا يوجد مرضى حالياً
                  </td>
                </tr>
              <?php else: ?>

                <?php $i = 1; foreach ($patients as $patient): ?>
                  <?php
                    $target_id = $patient['user_id'] ?? $patient['id'] ?? 0;
                  ?>

                  <tr>

                    <td><?php echo $i++; ?></td>

                    <td class="font-weight-bold">
                      <i class="fas fa-user text-primary"></i>
                      <?php echo htmlspecialchars($patient['name'] ?? 'غير معروف'); ?>
                    </td>

                    <td class="text-muted">
                      <?php echo htmlspecialchars($patient['email'] ?? '-'); ?>
                    </td>

                    <td>
                      <?php if (($patient['status'] ?? '') === 'active'): ?>
                        <span class="badge badge-success">نشط</span>
                      <?php else: ?>
                        <span class="badge badge-danger">غير نشط</span>
                      <?php endif; ?>
                    </td>

                    <td>

                      <a href="index.php?page=admin&action=edit_patient&id=<?php echo $target_id; ?>"
                         class="btn btn-info btn-sm">
                        <i class="fas fa-edit"></i>
                      </a>

                      <form action="index.php?page=admin&action=delete_patient"
                            method="POST"
                            style="display:inline"
                            onsubmit="return confirm('تأكيد الحذف؟');">

                        <?php echo CSRF::insertField(); ?>

                        <input type="hidden" name="id"
                               value="<?php echo $patient['id']; ?>">

                        <button class="btn btn-danger btn-sm">
                          <i class="fas fa-trash"></i>
                        </button>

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