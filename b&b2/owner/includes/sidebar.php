<?php
// Get active page
$currentPage = basename($_SERVER['PHP_SELF'], '.php');
?>

<div class="sidebar" id="sidebar">
    <div class="sidebar-logo">
        <span>B&B</span>
        <small>Owner</small>
    </div>

    <ul class="sidebar-menu">

        <li class="<?= $currentPage === 'dashboard' ? 'active' : ''; ?>">
            <a href="dashboard.php">
                <i class="fa fa-chart-line"></i>
                <span>Dashboard</span>
            </a>
        </li>

        <li class="<?= $currentPage === 'properties' ? 'active' : ''; ?>">
            <a href="properties.php">
                <i class="fa fa-building"></i>
                <span>Property Management</span>
            </a>
        </li>

        <li class="<?= $currentPage === 'rooms' ? 'active' : ''; ?>">
            <a href="rooms.php">
                <i class="fa fa-bed"></i>
                <span>Rooms & Inventory</span>
            </a>
        </li>

        <li class="<?= $currentPage === 'bookings' ? 'active' : ''; ?>">
            <a href="bookings.php">
                <i class="fa fa-calendar-check"></i>
                <span>Bookings</span>
            </a>
        </li>

        <li class="<?= $currentPage === 'guests' ? 'active' : ''; ?>">
            <a href="guests.php">
                <i class="fa fa-users"></i>
                <span>Guests</span>
            </a>
        </li>

        <li class="<?= $currentPage === 'payments' ? 'active' : ''; ?>">
            <a href="payments.php">
                <i class="fa fa-credit-card"></i>
                <span>Payments & Revenue</span>
            </a>
        </li>

        <li class="<?= $currentPage === 'services' ? 'active' : ''; ?>">
            <a href="services.php">
                <i class="fa fa-concierge-bell"></i>
                <span>Services & Amenities</span>
            </a>
        </li>

        <li class="<?= $currentPage === 'staff' ? 'active' : ''; ?>">
            <a href="staff.php">
                <i class="fa fa-user-tie"></i>
                <span>Staff Management</span>
            </a>
        </li>

        <li class="<?= $currentPage === 'reports' ? 'active' : ''; ?>">
            <a href="reports.php">
                <i class="fa fa-chart-pie"></i>
                <span>Reports & Analytics</span>
            </a>
        </li>

        <li class="<?= $currentPage === 'reviews' ? 'active' : ''; ?>">
            <a href="reviews.php">
                <i class="fa fa-star"></i>
                <span>Reviews & Feedback</span>
            </a>
        </li>

        <li class="<?= $currentPage === 'messages' ? 'active' : ''; ?>">
            <a href="messages.php">
                <i class="fa fa-envelope"></i>
                <span>Messages</span>
            </a>
        </li>

        <li class="<?= $currentPage === 'settings' ? 'active' : ''; ?>">
            <a href="settings.php">
                <i class="fa fa-cog"></i>
                <span>Settings</span>
            </a>
        </li>

        <li class="logout">
            <a href="../public/logout.php">
                <i class="fa fa-sign-out-alt"></i>
                <span>Logout</span>
            </a>
        </li>

    </ul>
</div>
