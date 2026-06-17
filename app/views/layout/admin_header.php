<?php
/**
 * Government Citizen Complaint Management System (GCCMS) - Sri Lanka
 * MVC View: Admin/Dashboard Header Component
 */
$role = $_SESSION['user_role'] ?? 'citizen';
$route_param = $_GET['route'] ?? '';
?>
<!DOCTYPE html>
<html lang="<?php echo $_SESSION['lang'] ?? 'en'; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GCCMS Dashboard - Sri Lanka</title>
    
    <!-- Google Fonts for Sinhala Support -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Sinhala:wght@100..900&family=Noto+Serif+Sinhala:wght@100..900&display=swap" rel="stylesheet">
    
    <!-- CSS Dependencies -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>css/style.css">
    
    <!-- Chart.js for reports -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <!-- JS Dependencies (jQuery) -->
    <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
    <script>
        const BASE_URL = '<?php echo BASE_URL; ?>';
    </script>
</head>
<body>
    <!-- Main Dashboard Layout -->
    <div class="dashboard-layout">
        
        <!-- Sidebar -->
        <aside class="sidebar">
            <div class="logo-section" style="padding: 10px; margin-bottom: 20px; border-bottom: 1px solid var(--panel-border);">
                <img src="<?php echo BASE_URL; ?>uploads/emblem.svg" alt="Sri Lanka State Emblem" style="height: 38px;">
                <div>
                    <h1 style="font-size: 1.1rem;">GCCMS</h1>
                    <span style="font-size: 0.65rem;">Gov Dashboard</span>
                </div>
            </div>
            
            <div class="user-info-card" style="padding: 10px; margin-bottom: 20px; border-bottom: 1px solid var(--panel-border); text-align: center;">
                <div style="font-size: 2rem; color: var(--primary-light); margin-bottom: 8px;">
                    <i class="fas fa-user-circle"></i>
                </div>
                <h4 style="font-size: 0.95rem; text-overflow: ellipsis; overflow: hidden; white-space: nowrap;"><?php echo sanitize($_SESSION['user_name']); ?></h4>
                <div style="margin-top: 6px;">
                    <span class="badge <?php 
                        if($role === 'admin') echo 'priority-urgent';
                        elseif($role === 'dept_head') echo 'priority-high';
                        elseif($role === 'officer') echo 'priority-medium';
                        else echo 'priority-low';
                    ?>">
                        <?php 
                            if($role === 'admin') echo 'System Admin';
                            elseif($role === 'dept_head') echo 'Dept Head';
                            elseif($role === 'officer') echo 'Officer';
                            else echo 'Citizen';
                        ?>
                    </span>
                </div>
                <?php if (!empty($_SESSION['department_id'])): ?>
                    <p style="font-size: 0.75rem; color: var(--text-muted); margin-top: 6px;">
                        <?php echo sanitize($data['user_dept_name'] ?? 'Agency Staff'); ?>
                    </p>
                <?php endif; ?>

                <!-- Compact Language Switcher -->
                <div class="lang-switcher" style="display: flex; gap: 6px; font-size: 0.75rem; align-items: center; justify-content: center; margin-top: 10px; padding: 4px; background: rgba(0,0,0,0.03); border-radius: 4px; border: 1px solid var(--panel-border);">
                    <i class="fas fa-language" style="color: var(--primary-light);"></i>
                    <a href="<?php echo BASE_URL; ?>?route=home/set-lang&lang=en" style="color: <?php echo ($_SESSION['lang'] ?? 'en') === 'en' ? 'var(--primary-color)' : 'var(--text-secondary)'; ?>; font-weight: <?php echo ($_SESSION['lang'] ?? 'en') === 'en' ? '700' : 'normal'; ?>; text-decoration: none;">EN</a> |
                    <a href="<?php echo BASE_URL; ?>?route=home/set-lang&lang=si" style="color: <?php echo ($_SESSION['lang'] ?? 'en') === 'si' ? 'var(--primary-color)' : 'var(--text-secondary)'; ?>; font-weight: <?php echo ($_SESSION['lang'] ?? 'en') === 'si' ? '700' : 'normal'; ?>; text-decoration: none;">සිං</a> |
                    <a href="<?php echo BASE_URL; ?>?route=home/set-lang&lang=ta" style="color: <?php echo ($_SESSION['lang'] ?? 'en') === 'ta' ? 'var(--primary-color)' : 'var(--text-secondary)'; ?>; font-weight: <?php echo ($_SESSION['lang'] ?? 'en') === 'ta' ? '700' : 'normal'; ?>; text-decoration: none;">தமிழ்</a>
                </div>
            </div>

            <!-- Role-Based Navigation Links -->
            <nav style="display: flex; flex-direction: column; gap: 4px;">
                <span class="sidebar-heading"><?php echo __('core'); ?></span>
                
                <?php if ($role === 'citizen'): ?>
                    <a href="<?php echo BASE_URL; ?>?route=citizen/dashboard" class="sidebar-menu-item <?php echo $route_param == 'citizen/dashboard' ? 'active' : ''; ?>">
                        <i class="fas fa-home"></i> <?php echo __('my_dashboard'); ?>
                    </a>
                    <a href="<?php echo BASE_URL; ?>?route=complaint/submit" class="sidebar-menu-item">
                        <i class="fas fa-plus-circle"></i> <?php echo __('new_complaint'); ?>
                    </a>
                    <a href="<?php echo BASE_URL; ?>?route=complaint/track" class="sidebar-menu-item">
                        <i class="fas fa-search"></i> <?php echo __('track_complaint'); ?>
                    </a>
                
                <?php elseif ($role === 'officer'): ?>
                    <a href="<?php echo BASE_URL; ?>?route=officer/dashboard" class="sidebar-menu-item <?php echo $route_param == 'officer/dashboard' ? 'active' : ''; ?>">
                        <i class="fas fa-inbox"></i> <?php echo __('assigned_queue'); ?>
                    </a>
                
                <?php elseif ($role === 'dept_head'): ?>
                    <a href="<?php echo BASE_URL; ?>?route=dept-head/dashboard" class="sidebar-menu-item <?php echo $route_param == 'dept-head/dashboard' ? 'active' : ''; ?>">
                        <i class="fas fa-building"></i> <?php echo __('dept_dashboard'); ?>
                    </a>
                    <a href="<?php echo BASE_URL; ?>?route=dept-head/officers" class="sidebar-menu-item <?php echo $route_param == 'dept-head/officers' ? 'active' : ''; ?>">
                        <i class="fas fa-users-cog"></i> <?php echo __('manage_officers'); ?>
                    </a>
                
                <?php elseif ($role === 'admin'): ?>
                    <a href="<?php echo BASE_URL; ?>?route=admin/dashboard" class="sidebar-menu-item <?php echo $route_param == 'admin/dashboard' ? 'active' : ''; ?>">
                        <i class="fas fa-chart-pie"></i> <?php echo __('system_reports'); ?>
                    </a>
                    
                    <span class="sidebar-heading"><?php echo __('management'); ?></span>
                    <a href="<?php echo BASE_URL; ?>?route=admin/users" class="sidebar-menu-item <?php echo $route_param == 'admin/users' ? 'active' : ''; ?>">
                        <i class="fas fa-users-cog"></i> <?php echo __('officers_staff'); ?>
                    </a>
                    <a href="<?php echo BASE_URL; ?>?route=admin/departments" class="sidebar-menu-item <?php echo $route_param == 'admin/departments' ? 'active' : ''; ?>">
                        <i class="fas fa-university"></i> <?php echo __('departments'); ?>
                    </a>
                    <a href="<?php echo BASE_URL; ?>?route=admin/categories" class="sidebar-menu-item <?php echo $route_param == 'admin/categories' ? 'active' : ''; ?>">
                        <i class="fas fa-tags"></i> <?php echo __('categories'); ?>
                    </a>
                    
                    <span class="sidebar-heading">Logs & Alerts</span>
                    <a href="<?php echo BASE_URL; ?>?route=admin/audit" class="sidebar-menu-item <?php echo $route_param == 'admin/audit' ? 'active' : ''; ?>">
                        <i class="fas fa-history"></i> <?php echo __('audit_trails'); ?>
                    </a>
                    <a href="<?php echo BASE_URL; ?>?route=admin/notifications" class="sidebar-menu-item <?php echo $route_param == 'admin/notifications' ? 'active' : ''; ?>">
                        <i class="fas fa-envelope-open-text"></i> <?php echo __('notification_logs'); ?>
                    </a>
                <?php endif; ?>
                
                <span class="sidebar-heading">Account</span>
                <a href="<?php echo BASE_URL; ?>" class="sidebar-menu-item">
                    <i class="fas fa-globe"></i> View Public Site
                </a>
                <a href="<?php echo BASE_URL; ?>?route=auth/logout" class="sidebar-menu-item" style="color: #eb4d4b;">
                    <i class="fas fa-sign-out-alt"></i> <?php echo __('logout'); ?>
                </a>
            </nav>
        </aside>
        
        <!-- Dashboard Content Area -->
        <main class="dashboard-content">
            
            <!-- Topbar -->
            <div class="dashboard-topbar" style="display: flex; justify-content: space-between; align-items: center; padding-bottom: 20px; border-bottom: 1px solid var(--panel-border); margin-bottom: 30px;">
                <div>
                    <h2 style="font-size: 1.6rem;"><?php 
                        // Set dynamic title
                        if (strpos($route_param, '/dashboard') !== false) {
                            echo ucfirst($role) . ' Dashboard';
                        } elseif (strpos($route_param, 'officer/process') !== false) {
                            echo 'Process Complaint';
                        } elseif ($route_param == 'admin/users') {
                            echo 'Officer Accounts Management';
                        } elseif ($route_param == 'admin/departments') {
                            echo 'Department Administration';
                        } elseif ($route_param == 'admin/categories') {
                            echo 'Category Settings';
                        } elseif ($route_param == 'admin/audit') {
                            echo 'System Audit Logs';
                        } elseif ($route_param == 'admin/notifications') {
                            echo 'Simulated Notification Logs';
                        } else {
                            echo 'GCCMS Admin';
                        }
                    ?></h2>
                    <p style="font-size: 0.85rem; color: var(--text-secondary);">Sri Lanka Government Citizen Complaint Management System</p>
                </div>
                
                <div style="display: flex; align-items: center; gap: 16px;">

                    <a href="<?php echo BASE_URL; ?>?route=auth/logout" class="btn btn-secondary btn-sm">
                        <i class="fas fa-sign-out-alt"></i> Logout
                    </a>
                </div>
            </div>
            
            <!-- Start of main panel page content -->
