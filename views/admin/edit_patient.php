<?php
// views/admin/edit_patient.php
require_once __DIR__ . '/../partials/header.php';
?>
<body class="hold-transition sidebar-mini layout-fixed">
<div class="wrapper" style="direction: rtl; text-align: right;">

  <nav class="main-header navbar navbar-expand navbar-white navbar-light">
    <ul class="navbar-nav">
      <li class="nav-item"><a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a></li>
      <li class="nav-item d-none d-sm-inline-block"><a href="index.php?page=admin&action=dashboard" class="nav-link">الرئيسية</a></li>
    </ul>
    <ul class="navbar-nav mr-auto">
      <li class="nav-item"><a class="nav-link text-danger" href="index.php?page=auth&action=logout"><i class="fas fa-sign-out-alt"></i> تسجيل الخروج</a></li>
    </ul>
  </nav>

  <aside class="main-sidebar sidebar-dark-primary elevation-4">
    <a href="#" class="brand-link text-center"><span class="brand-text font-weight-light">لوحة تحكم الإدارة</span></a>
    <div class="sidebar">
      <div class="user-panel mt-3 pb-3 mb-3 d-flex justify-content-start align-items-center">
        <div class="image pr-2"><img src="https://cdn-icons-png.flaticon.com/512/149/149071.png" class="img-circle elevation-2" alt="User Image" style="width: 2.1rem;"></div>
        <div class="info"><a href="#" class="d-block"><?php echo htmlspecialchars(Auth::user('name') ?? 'الأدمن'); ?></a></div>
      </div>
      <nav class="mt-2">
        <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu">
          <li class="nav-item"><a href="index.php?page=admin&action=dashboard" class="nav-link"><i class="nav-icon fas fa-tachometer-alt"></i><p>الرئيسية (الاحصائيات)</p></a></li>
          <li class="nav-item"><a href="index.php?page=admin&action=specializations" class="nav-link"><i class="nav-icon fas fa-th-list"></i><p>إدارة التخصصات</p></a></li>
          <li class="nav-item"><a href="index.php?page=admin&action=doctors" class="nav-link"><i class="nav-icon fas fa-user-md"></i><p>إدارة الأطباء</p></a></li>
          <li class="nav-item"><a href="index.php?page=admin&action=patients" class="nav-link active"><i class="nav-icon fas fa-user-injured"></i><p>إدارة المرضى</p></a></li>
                      <li class="nav-item">
              <a href="index.php?page=admin&action=appointments" class="nav-link">
                <i class="nav-icon fas fa-calendar-alt"></i>
                <p>إدارة المواعيد</p>
              </a>
            </li>
        </ul>
      </nav>
    </div>
  </aside>

  <div class="content-wrapper">
    <div class="content-header">
      <div class="container-fluid"><h1 class="m-0 text-bold text-dark">تعديل بيانات المريض</h1></div>
    </div>

    <section class="content">
      <div class="container-fluid">

        <?php if (isset($_GET['error'])): ?>
          <div class="alert alert-danger py-2">
            <?php 
              if($_GET['error'] === 'empty') echo "خطأ: يرجى ملء الحقول الأساسية.";
              else echo "حدث خطأ أثناء تحديث البيانات، يرجى المحاولة لاحقاً.";
            ?>
          </div>
        <?php endif; ?>

        <div class="row">
          <div class="col-md-6">
            <div class="card card-info shadow-sm">
              <div class="card-header">
                <h3 class="card-title text-sm font-weight-bold">تعديل الحساب الحالي للمريض: <?php echo htmlspecialchars($patient['name']); ?></h3>
              </div>
              <form action="index.php?page=admin&action=edit_patient&id=<?php echo $patient['id']; ?>" method="POST">
                <?php echo CSRF::insertField(); ?>
                <div class="card-body">
                  
                  <div class="form-group">
                    <label>اسم المريض</label>
                    <input type="text" name="name" class="form-control" value="<?php echo htmlspecialchars($patient['name']); ?>" required>
                  </div>

                  <div class="form-group">
                    <label>البريد الإلكتروني</label>
                    <input type="email" name="email" class="form-control" value="<?php echo htmlspecialchars($patient['email']); ?>" required>
                  </div>

                  <div class="form-group">
                    <label>كلمة المرور الجديدة (اتركها فارغة إذا لم ترد تغييرها)</label>
                    <input type="password" name="password" class="form-control" placeholder="******">
                  </div>

                  <div class="form-group">
                    <label>حالة الحساب في النظام</label>
                    <select name="status" class="form-control" required>
                      <option value="active" <?php echo ($patient['status'] === 'active') ? 'selected' : ''; ?>>نشط</option>
                      <option value="inactive" <?php echo ($patient['status'] === 'inactive') ? 'selected' : ''; ?>>غير نشط</option>
                    </select>
                  </div>

                </div>
                <div class="card-footer d-flex justify-content-between">
                  <button type="submit" class="btn btn-info text-bold">تحديث البيانات وحفظها</button>
                  <a href="index.php?page=admin&action=patients" class="btn btn-default mr-2">إلغاء</a>
                </div>
              </form>
            </div>
          </div>
        </div>

      </div>
    </section>
  </div>

  <footer class="main-footer text-sm text-center"><strong>جميع الحقوق محفوظة &copy; 2026 <a href="#">ClinicDesk</a>.</strong></footer>
</div>
<?php require_once __DIR__ . '/../partials/footer.php'; ?>