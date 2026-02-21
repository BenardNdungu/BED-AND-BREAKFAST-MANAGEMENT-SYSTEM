<?php
// Optional: dynamic page title based on filename
$page = basename($_SERVER['PHP_SELF'], '.php');
$pageTitles = [
    'dashboard'   => 'Dashboard Overview',
    'properties'  => 'Property Management',
    'rooms'       => 'Rooms & Inventory',
    'bookings'    => 'Bookings',
    'guests'      => 'Guests',
    'payments'    => 'Payments & Revenue',
    'services'    => 'Services & Amenities',
    'staff'       => 'Staff Management',
    'reports'     => 'Reports & Analytics',
    'reviews'     => 'Reviews & Feedback',
    'messages'    => 'Messages & Notifications',
    'settings'    => 'Settings'
];
$title = $pageTitles[$page] ?? 'Property Owner Dashboard';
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
            include '../config/db.php';
            $user_id = $_SESSION['user_id'];

            // Count unread messages
            $stmt = $pdo->prepare("
                SELECT COUNT(*) AS unread
                FROM messages
                WHERE receiver_role = 'owner'
                  AND receiver_id = ? 
                  AND is_read = 0
            ");
            $stmt->execute([$user_id]);
            $result = $stmt->fetch();
            $unreadCount = $result['unread'] ?? 0;

            if ($unreadCount > 0) {
                echo "<span class='badge'>$unreadCount</span>";
            }
            ?>
        </a>

        <!-- Owner Profile -->
        <div class="profile-dropdown">
            <i class="fa fa-user-tie"></i>
            <span><?= htmlspecialchars($_SESSION['name']); ?></span>
        </div>
    </div>
</div>
