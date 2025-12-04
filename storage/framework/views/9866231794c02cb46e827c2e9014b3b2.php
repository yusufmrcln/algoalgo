<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title><?php echo $__env->yieldContent('title', 'Admin Dashboard'); ?> - Algo Coffee</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root {
            --primary: #8B4513;
            --secondary: #D2691E;
            --light-bg: #F8F6F3;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            background-color: var(--light-bg);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        .admin-wrapper {
            display: flex;
            min-height: 100vh;
        }
        
        .sidebar {
            width: 260px;
            background: linear-gradient(180deg, var(--primary), var(--secondary));
            color: white;
            padding: 2rem 1rem;
            position: fixed;
            height: 100vh;
            overflow-y: auto;
            left: 0;
            top: 0;
        }

        /* Responsive sidebar: hidden by default on small screens, toggled with body.sidebar-open */
        .sidebar-backdrop {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,0.5);
            z-index: 998;
        }
        
        .sidebar-brand {
            display: flex;
            align-items: center;
            gap: 1rem;
            margin-bottom: 2rem;
            padding-bottom: 1.5rem;
            border-bottom: 1px solid rgba(255,255,255,0.2);
        }
        
        .sidebar-brand img {
            height: 40px;
            width: auto;
        }
        
        .sidebar-brand h5 {
            margin: 0;
            font-size: 1.2rem;
            font-weight: 700;
        }
        
        .sidebar-menu {
            list-style: none;
        }
        
        .sidebar-menu li {
            margin-bottom: 0.5rem;
        }
        
        .sidebar-menu a {
            color: rgba(255,255,255,0.8);
            text-decoration: none;
            padding: 0.75rem 1rem;
            border-radius: 8px;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            transition: all 0.3s;
        }
        
        .sidebar-menu a:hover,
        .sidebar-menu a.active {
            background: rgba(255,255,255,0.2);
            color: white;
        }
        
        .main-content {
            flex: 1;
            margin-left: 260px;
            padding: 2rem;
        }
        
        .navbar-top {
            background: white;
            padding: 1rem 2rem;
            border-bottom: 1px solid #e2e8f0;
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
            border-radius: 12px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
        }
        
        .card {
            border: none;
            border-radius: 12px;
        }
        
        .btn-primary {
            background-color: var(--primary);
            border-color: var(--primary);
        }
        
        .btn-primary:hover {
            background-color: var(--secondary);
            border-color: var(--secondary);
        }
        
        .badge {
            padding: 0.5rem 0.75rem;
            border-radius: 6px;
        }
        
        .table thead {
            background-color: var(--light-bg);
        }
        
        @media (max-width: 768px) {
            .sidebar {
                width: 240px;
                padding: 1rem 0.5rem;
                transform: translateX(-100%);
                transition: transform 0.25s ease-in-out;
                z-index: 999;
            }

            body.sidebar-open .sidebar {
                transform: translateX(0);
            }

            .main-content {
                margin-left: 0;
                padding: 1rem;
            }

            .sidebar-backdrop { display: block; }
        }
    </style>
</head>
<body>
    <div class="admin-wrapper">
        <div class="sidebar-backdrop" id="sidebarBackdrop" style="display:none"></div>
        <!-- Sidebar -->
        <aside class="sidebar">
            <div class="sidebar-brand">
                <img src="<?php echo e(asset('logo.png')); ?>" alt="Logo">
                <div>
                    <h5>Admin</h5>
                    <small>Algo Coffee</small>
                </div>
            </div>
            
            <ul class="sidebar-menu">
                <li>
                    <a href="<?php echo e(route('admin.dashboard')); ?>" class="<?php if(request()->routeIs('admin.dashboard')): ?> active <?php endif; ?>">
                        <i class="fas fa-chart-pie"></i>
                        <span>Dashboard</span>
                    </a>
                </li>
                <li>
                    <a href="<?php echo e(route('admin.users.index')); ?>" class="<?php if(request()->routeIs('admin.users.*')): ?> active <?php endif; ?>">
                        <i class="fas fa-users"></i>
                        <span>Manajemen User</span>
                    </a>
                </li>
                <li>
                    <a href="<?php echo e(route('admin.menus.index')); ?>" class="<?php if(request()->routeIs('admin.menus.*')): ?> active <?php endif; ?>">
                        <i class="fas fa-utensils"></i>
                        <span>Manajemen Menu</span>
                    </a>
                </li>
                <!-- Manajemen Karyawan removed -->
                <li>
                    <!-- Promo management removed -->
                <li>
                    <a href="<?php echo e(route('admin.reports')); ?>" class="<?php if(request()->routeIs('admin.reports')): ?> active <?php endif; ?>">
                        <i class="fas fa-chart-bar"></i>
                        <span>Laporan</span>
                    </a>
                </li>
                <li>
                    <a href="<?php echo e(route('admin.reports.finance', ['view' => 'daily'])); ?>" class="<?php if(request()->routeIs('admin.reports.finance')): ?> active <?php endif; ?>">
                        <i class="fas fa-coins"></i>
                        <span>Laporan Keuangan</span>
                    </a>
                </li>
                <li style="margin-top: 2rem; padding-top: 1rem; border-top: 1px solid rgba(255,255,255,0.2);">
                    <a href="<?php echo e(route('profile.edit')); ?>">
                        <i class="fas fa-user"></i>
                        <span>Profile</span>
                    </a>
                </li>
                <li>
                    <form action="<?php echo e(route('logout')); ?>" method="POST" style="display: inline;">
                        <?php echo csrf_field(); ?>
                        <button type="submit" class="btn btn-link text-white" style="text-decoration: none; padding: 0.75rem 1rem; display: flex; align-items: center; gap: 0.75rem; width: 100%; border: none; background: none;">
                            <i class="fas fa-sign-out-alt"></i>
                            <span>Logout</span>
                        </button>
                    </form>
                </li>
            </ul>
        </aside>
        
        <!-- Main Content -->
        <main class="main-content">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div>
                    <button id="sidebarToggle" class="btn btn-light btn-sm d-md-none">
                        <i class="fas fa-bars"></i>
                    </button>
                </div>
                <div class="d-none d-md-block">
                    <!-- keep space for possible top controls -->
                </div>
            </div>
            <!-- Flash Messages -->
            <?php if($message = Session::get('success')): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <?php echo e($message); ?>

                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>
            
            <?php if($errors->any()): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <strong>Error:</strong>
                    <ul class="mb-0">
                        <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <li><?php echo e($error); ?></li>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>
            
            <?php echo $__env->yieldContent('content'); ?>
        </main>
    </div>
    
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Sidebar toggle for small screens
        (function(){
            const toggle = document.getElementById('sidebarToggle');
            const backdrop = document.getElementById('sidebarBackdrop');
            toggle?.addEventListener('click', function(){
                document.body.classList.add('sidebar-open');
                if (backdrop) backdrop.style.display = 'block';
            });
            backdrop?.addEventListener('click', function(){
                document.body.classList.remove('sidebar-open');
                backdrop.style.display = 'none';
            });
            // on resize, hide backdrop
            window.addEventListener('resize', function(){
                if (window.innerWidth > 768) {
                    document.body.classList.remove('sidebar-open');
                    if (backdrop) backdrop.style.display = 'none';
                }
            });
        })();
    </script>
    <?php echo $__env->yieldContent('scripts'); ?>
</body>
</html>
<?php /**PATH C:\laragon\www\web_algo\resources\views/admin/layout.blade.php ENDPATH**/ ?>