<?php
/**
 * Government Citizen Complaint Management System (GCCMS) - Sri Lanka
 * MVC View: Public Header Component
 */
$route_param = $_GET['route'] ?? '';
?>
<!DOCTYPE html>
<html lang="<?php echo $_SESSION['lang'] ?? 'en'; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GCCMS - Sri Lanka Citizen Complaint Management System</title>
    
    <!-- Google Fonts for Sinhala Support -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Sinhala:wght@100..900&family=Noto+Serif+Sinhala:wght@100..900&display=swap" rel="stylesheet">
    
    <!-- CSS Dependencies -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>css/style.css">
    
    <!-- JS Dependencies (jQuery) -->
    <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
    <script>
        const BASE_URL = '<?php echo BASE_URL; ?>';
    </script>
</head>
<body>
    <header class="main-header">
        <div class="header-container">
            <a href="<?php echo BASE_URL; ?>" class="logo-section">
                <img src="<?php echo BASE_URL; ?>uploads/emblem.svg" alt="Sri Lanka State Emblem">
                <div>
                    <h1>GCCMS</h1>
                    <span><?php echo __('citizen_portal'); ?></span>
                </div>
            </a>
            
            <button class="mobile-menu-toggle" id="mobile-menu-toggle" aria-label="Toggle Navigation" style="display: none; background: transparent; border: none; font-size: 1.5rem; color: var(--primary-color); cursor: pointer; padding: 6px 12px; border-radius: 6px; transition: background 0.2s;">
                <i class="fas fa-bars"></i>
            </button>
            
            <div class="nav-wrapper" id="nav-wrapper" style="display: flex; align-items: center; gap: 20px; flex-wrap: wrap;">
                <!-- Premium Language Selector -->
                <div class="lang-switcher" style="display: flex; gap: 8px; font-size: 0.8rem; align-items: center; background: var(--table-header-bg); padding: 6px 14px; border-radius: 20px; border: 1px solid var(--panel-border);">
                    <i class="fas fa-language" style="color: var(--primary-light); font-size: 0.95rem; margin-right: 2px;"></i>
                    <a href="<?php echo BASE_URL; ?>?route=home/set-lang&lang=en" style="color: <?php echo ($_SESSION['lang'] ?? 'en') === 'en' ? 'var(--primary-color)' : 'var(--text-secondary)'; ?>; font-weight: <?php echo ($_SESSION['lang'] ?? 'en') === 'en' ? '700' : 'normal'; ?>; text-decoration: none;">English</a>
                    <span style="color: var(--text-muted); font-size: 0.75rem;">|</span>
                    <a href="<?php echo BASE_URL; ?>?route=home/set-lang&lang=si" style="color: <?php echo ($_SESSION['lang'] ?? 'en') === 'si' ? 'var(--primary-color)' : 'var(--text-secondary)'; ?>; font-weight: <?php echo ($_SESSION['lang'] ?? 'en') === 'si' ? '700' : 'normal'; ?>; text-decoration: none;">සිංහල</a>
                    <span style="color: var(--text-muted); font-size: 0.75rem;">|</span>
                    <a href="<?php echo BASE_URL; ?>?route=home/set-lang&lang=ta" style="color: <?php echo ($_SESSION['lang'] ?? 'en') === 'ta' ? 'var(--primary-color)' : 'var(--text-secondary)'; ?>; font-weight: <?php echo ($_SESSION['lang'] ?? 'en') === 'ta' ? '700' : 'normal'; ?>; text-decoration: none;">தமிழ்</a>
                </div>

                <nav class="main-nav">
                    <ul>
                        <li><a href="<?php echo BASE_URL; ?>" class="nav-link <?php echo empty($route_param) ? 'active' : ''; ?>"><?php echo __('home'); ?></a></li>
                        <li><a href="<?php echo BASE_URL; ?>?route=complaint/submit" class="nav-link <?php echo $route_param == 'complaint/submit' ? 'active' : ''; ?>"><?php echo __('submit_complaint'); ?></a></li>
                        <li><a href="<?php echo BASE_URL; ?>?route=complaint/track" class="nav-link <?php echo $route_param == 'complaint/track' ? 'active' : ''; ?>"><?php echo __('track_complaint'); ?></a></li>
                        
                        <?php if (isset($_SESSION['user_id'])): ?>
                            <?php
                            $user_role = $_SESSION['user_role'] ?? 'citizen';
                            $dashboard_link = BASE_URL . '?route=citizen/dashboard';
                            if ($user_role === 'admin') {
                                $dashboard_link = BASE_URL . '?route=admin/dashboard';
                            } elseif ($user_role === 'dept_head') {
                                $dashboard_link = BASE_URL . '?route=dept-head/dashboard';
                            } elseif ($user_role === 'officer') {
                                $dashboard_link = BASE_URL . '?route=officer/dashboard';
                            }
                            ?>
                            <li><a href="<?php echo $dashboard_link; ?>" class="nav-link"><i class="fas fa-desktop"></i> <?php echo __('portal_dashboard'); ?></a></li>
                            <li><a href="<?php echo BASE_URL; ?>?route=auth/logout" class="btn btn-secondary btn-sm"><i class="fas fa-sign-out-alt"></i> <?php echo __('logout'); ?></a></li>
                        <?php else: ?>
                            <li><a href="<?php echo BASE_URL; ?>?route=auth/login" class="nav-link <?php echo $route_param == 'auth/login' ? 'active' : ''; ?>"><?php echo __('login'); ?></a></li>
                            <li><a href="<?php echo BASE_URL; ?>?route=auth/register" class="btn btn-primary"><i class="fas fa-user-plus"></i> <?php echo __('register'); ?></a></li>
                        <?php endif; ?>
                    </ul>
                </nav>
            </div>
        </div>
    </header>

