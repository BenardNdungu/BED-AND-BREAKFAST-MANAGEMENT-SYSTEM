<?php
// Current page title helper
$pageTitles = [
    'dashboard.php'      => 'Platform Overview',
    'users.php'          => 'User & Role Management',
    'properties.php'     => 'Property Oversight',
    'system_config.php'  => 'System Configuration',
    'security.php'       => 'Security & Access Control',
    'payments.php'       => 'Payments & Financial Oversight',
    'monitoring.php'     => 'System Monitoring',
    'content.php'        => 'Content & Policy Management',
    'reports.php'        => 'Reports & Analytics',
    'support.php'        => 'Support & Issue Resolution',
    'logs.php'           => 'System Logs',
    'settings.php'       => 'Settings'
];

$currentPage = basename($_SERVER['PHP_SELF']);
$title = $pageTitles[$currentPage] ?? 'Admin Panel';
?>

<header class="top-header">
    <div class="header-left">
        <button id="toggleBtn" class="hamburger-btn" type="button" title="Toggle Sidebar">
            <i class="fas fa-bars"></i>
        </button>

        <div class="page-title">
            <h1><?= $title; ?></h1>
        </div>
    </div>

    <div class="header-right">
        <div class="icon-btn">
            <a href="logs.php" title="System Logs">
                <i class="fas fa-file-alt"></i>
            </a>
        </div>
        

        <div class="profile-dropdown">
            <div class="profile-trigger">
                <div class="avatar-box">
                    <i class="fas fa-user-shield"></i>
                </div>
                <span class="admin-name"><?= htmlspecialchars($_SESSION['name'] ?? 'Admin'); ?></span>
                <i class="fas fa-chevron-down"></i>
            </div>
            
            <div class="dropdown-menu">
                <a href="settings.php"><i class="fas fa-cog"></i> Settings</a>
                <a href="../public/logout.php" class="text-danger"><i class="fas fa-sign-out-alt"></i> Logout</a>
            </div>
        </div>
    </div>
</header>