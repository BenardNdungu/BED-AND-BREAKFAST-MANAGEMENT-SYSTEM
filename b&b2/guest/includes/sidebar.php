<?php
// Determine active page
$currentPage = basename($_SERVER['PHP_SELF'], '.php');
?>

<div class="sidebar" id="sidebar">
    <div class="sidebar-logo">
        <span>B&B</span>
    </div>

    <ul>
        <li class="<?= $currentPage === 'dashboard' ? 'active' : ''; ?>">
            <a href="dashboard.php">
                <i class="fa fa-home"></i><span>Dashboard</span>
            </a>
        </li>

        <li class="<?= $currentPage === 'bookings' ? 'active' : ''; ?>">
            <a href="booking.php">
                <i class="fa fa-bed"></i><span>My Bookings</span>
            </a>
        </li>

        <li class="<?= $currentPage === 'payments' ? 'active' : ''; ?>">
            <a href="payments.php">
                <i class="fa fa-credit-card"></i><span>Payments</span>
            </a>
        </li>

        <li class="<?= $currentPage === 'services' ? 'active' : ''; ?>">
            <a href="services.php">
                <i class="fa fa-concierge-bell"></i><span>Services</span>
            </a>
        </li>

        <li class="<?= $currentPage === 'messages' ? 'active' : ''; ?>">
            <a href="messages.php">
                <i class="fa fa-envelope"></i><span>Messages</span>
            </a>
        </li>

        <li class="<?= $currentPage === 'profile' ? 'active' : ''; ?>">
            <a href="profile.php">
                <i class="fa fa-user"></i><span>Profile</span>
            </a>
        </li>

        <li>
            <a href="../public/logout.php">
                <i class="fa fa-sign-out-alt"></i><span>Logout</span>
            </a>
        </li>
    </ul>
</div>
