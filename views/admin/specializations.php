<?php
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
          <li class="nav-item"><a href="index.php?page=admin&action=specializations" class="nav-link active"><i class="nav-icon fas fa-th-list"></i><p>إدارة التخصصات</p></a></li>
          <li class="nav-item"><a href="index.php?page=admin&action=doctors" class="nav-link"><i class="nav-icon fas fa-user-md"></i><p>إدارة الأطباء</p></a></li>
          <li class="nav-item"><a href="index.php?page=admin&action=patients" class="nav-link"><i class="nav-icon fas fa-user-injured"></i><p>إدارة المرضى</p></a></li>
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
      <div class="container-fluid"><h1 class="m-0 text-bold text-dark">إدارة التخصصات الطبية</h1></div>
    </div>

    <section class="content">
      <div class="container-fluid">
        
        <?php if (isset($_GET['success']) && $_GET['success'] === 'added'): ?>
          <div class="alert alert-success py-2">تم إضافة التخصص الطبي بنجاح!</div>
        <?php endif; ?>
        <?php if (isset($_GET['error']) && $_GET['error'] === 'exists'): ?>
          <div class="alert alert-danger py-2">خطأ: هذا التخصص مسجل في النظام مسبقاً!</div>
        <?php endif; ?>

        <div class="row">
          <div class="col-md-4">
            <div class="card card-primary shadow-sm">
              <div class="card-header"><h3 class="card-title text-sm font-weight-bold">إضافة تخصص جديد</h3></div>
              <form action="index.php?page=admin&action=add_specialization" method="POST">
                <?php echo CSRF::insertField(); ?>
                <div class="card-body">
                  <div class="form-group">
                    <label for="specName">اسم التخصص</label>
                    <input type="text" name="name" class="form-control" id="specName" placeholder="مثال: طب الأطفال، جراحة العظام" required>
                  </div>
                </div>
                <div class="card-footer">
                  <button type="submit" class="btn btn-primary btn-block text-bold">حفظ التخصص</button>
                </div>
              </form>
            </div>
          </div>

          <div class="col-md-8">
            <div class="card shadow-sm">
              <div class="card-header bg-white"><h3 class="card-title text-sm font-weight-bold text-secondary">التخصصات الحالية بالنظام</h3></div>
              <div class="card-body p-0">
                <table class="table table-striped table-hover mb-0">
                  <thead>
                    <tr>
                      <th style="width: 10%">#</th>
                      <th>اسم التخصص الطبي</th>
                      <th style="width: 30%">تاريخ الإضافة</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php if (empty($specializations)): ?>
                      <tr><td colspan="3" class="text-center text-muted py-3">لا يوجد تخصصات مضافة حتى الآن.</td></tr>
                    <?php else: $count = 1; foreach ($specializations as $spec): ?>
                      <tr>
                        <td><?php echo $count++; ?></td>
                        <td class="text-bold text-dark"><?php echo htmlspecialchars($spec['name']); ?></td>
                        <td><span class="badge badge-light p-2"><?php echo $spec['created_at'] ?? 'مسبقاً'; ?></span></td>
                      </tr>
                    <?php endforeach; endif; ?>
                  </tbody>
                </table>
              </div>
            </div>
          </div>

        </div>
      </div>
    </section>
  </div>

  <footer class="main-footer text-sm text-center"><strong>جميع الحقوق محفوظة &copy; 2026 <a href="#">ClinicDesk</a>.</strong></footer>
</div>
<?php require_once __DIR__ . '/../partials/footer.php'; ?>