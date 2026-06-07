<aside class="main-sidebar sidebar-dark-primary elevation-4">
    <a href="index.php?page=admin&action=dashboard" class="brand-link text-center">
        <span class="brand-text font-weight-light">ClinicDesk</span>
    </a>

    <div class="sidebar">
        <div class="user-panel mt-3 pb-3 mb-3 d-flex justify-content-start align-items-center">
            <div class="image pr-2">
                <img src="https://cdn-icons-png.flaticon.com/512/149/149071.png" class="img-circle elevation-2" alt="User Image" style="width: 2.1rem;">
            </div>
            <div class="info">
                <a href="#" class="d-block"><?php echo htmlspecialchars(Auth::user('name') ?? 'الأدمن'); ?></a>
            </div>
        </div>

        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
                
                <li class="nav-item">
                    <a href="index.php?page=admin&action=dashboard" class="nav-link">
                        <i class="nav-icon fas fa-tachometer-alt"></i>
                        <p>الرئيسية</p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="index.php?page=admin&action=specializations" class="nav-link">
                        <i class="nav-icon fas fa-stethoscope"></i>
                        <p>إدارة التخصصات</p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="index.php?page=admin&action=doctors" class="nav-link">
                        <i class="nav-icon fas fa-user-md"></i>
                        <p>إدارة الأطباء</p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="index.php?page=admin&action=patients" class="nav-link">
                        <i class="nav-icon fas fa-user-injured"></i>
                        <p>إدارة المرضى</p>
                    </a>
                </li>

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