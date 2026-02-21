<?php
// Optional: dynamic page title based on filename
$page = basename($_SERVER['PHP_SELF'], '.php');
$pageTitles = [
    'dashboard' => 'Dashboard',
    'bookings'  => 'My Bookings',
    'payments'  => 'Payments & Billing',
    'services'  => 'Services & Amenities',
    'messages'  => 'Messages & Notifications',
    'profile'   => 'Profile Settings'
];
$title = $pageTitles[$page] ?? 'Guest Dashboard';
?>

<div class="topbar">
    <!-- Hamburger toggle -->
    <button id="toggleBtn">
        <i class="fa fa-bars"></i>
    </button>

    <!-- Page title -->
    <h2><?= htmlspecialchars($title); ?></h2>

    <!-- Right section -->
    <div class="topbar-right">
        <!-- Notifications -->
        <a href="messages.php" title="Notifications">
            <i class="fa fa-bell"></i>
            <?php
            // Optional: unread messages count
            include '../config/db.php';
            $user_id = $_SESSION['user_id'];
            $stmt = $pdo->prepare("
                SELECT COUNT(*) AS unread
                FROM messages
                WHERE receiver_role = 'guest' 
                  AND receiver_id = ? 
                  AND is_read = 0
            ");
            $stmt->execute([$user_id]);
            $unreadCount = $stmt->fetch()['unread'] ?? 0;
            if ($unreadCount > 0) {
                echo "<span class='badge'>$unreadCount</span>";
            }
            ?>
        </a>

        <!-- Guest Name -->
        <div class="profile-dropdown">
            <i class="fa fa-user"></i>
            <span><?= htmlspecialchars($_SESSION['name']); ?></span>
        </div>
    </div>
</div>
