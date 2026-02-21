<?php
$currentPage = basename($_SERVER['PHP_SELF']);
?>

<aside class="sidebar" id="sidebar">

    <!-- Logo / Brand -->
    <div class="sidebar-header">
        <span class="logo">B&B Admin</span>
    </div>

    <!-- Navigation -->
    <ul class="sidebar-menu">

        <li class="<?= $currentPage == 'dashboard.php' ? 'active' : ''; ?>">
            <a href="dashboard.php">
                <i class="fas fa-chart-line"></i>
                <span>Dashboard</span>
            </a>
        </li>

        <li class="<?= $currentPage == 'users.php' ? 'active' : ''; ?>">
            <a href="users.php">
                <i class="fas fa-users-cog"></i>
                <span>User Management</span>
            </a>
        </li>

        <li class="<?= $currentPage == 'properties.php' ? 'active' : ''; ?>">
            <a href="properties.php">
                <i class="fas fa-hotel"></i>
                <span>Property Oversight</span>
            </a>
        </li>

        <li class="<?= $currentPage == 'system_config.php' ? 'active' : ''; ?>">
            <a href="system_config.php">
                <i class="fas fa-sliders-h"></i>
                <span>System Configuration</span>
            </a>
        </li>

        <li class="<?= $currentPage == 'security.php' ? 'active' : ''; ?>">
            <a href="security.php">
                <i class="fas fa-shield-alt"></i>
                <span>Security & Access</span>
            </a>
        </li>

        <li class="<?= $currentPage == 'payments.php' ? 'active' : ''; ?>">
            <a href="payments.php">
                <i class="fas fa-credit-card"></i>
                <span>Payments</span>
            </a>
        </li>

        <li class="<?= $currentPage == 'monitoring.php' ? 'active' : ''; ?>">
            <a href="monitoring.php">
                <i class="fas fa-server"></i>
                <span>System Monitoring</span>
            </a>
        </li>

        <li class="<?= $currentPage == 'content.php' ? 'active' : ''; ?>">
            <a href="content.php">
                <i class="fas fa-file-alt"></i>
                <span>Content & Policies</span>
            </a>
        </li>

        <li class="<?= $currentPage == 'reports.php' ? 'active' : ''; ?>">
            <a href="reports.php">
                <i class="fas fa-chart-pie"></i>
                <span>Reports & Analytics</span>
            </a>
        </li>

        <li class="<?= $currentPage == 'support.php' ? 'active' : ''; ?>">
            <a href="support.php">
                <i class="fas fa-headset"></i>
                <span>Support</span>
            </a>
        </li>

        <li class="<?= $currentPage == 'logs.php' ? 'active' : ''; ?>">
            <a href="logs.php">
                <i class="fas fa-clipboard-list"></i>
                <span>System Logs</span>
            </a>
        </li>

        <li class="<?= $currentPage == 'settings.php' ? 'active' : ''; ?>">
            <a href="settings.php">
                <i class="fas fa-cog"></i>
                <span>Settings</span>
            </a>
        </li>

        <li>
            <a href="../public/logout.php" class="logout">
                <i class="fas fa-sign-out-alt"></i>
                <span>Logout</span>
            </a>
        </li>

    </ul>

</aside>
