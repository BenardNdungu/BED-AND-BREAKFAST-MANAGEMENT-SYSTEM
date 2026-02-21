<?php
session_start();
require '../config/db.php';
$id = $_GET['id'] ?? null;
if (!$id) header("Location: index.php");

// 1. Fetch Room Details
$stmt = $pdo->prepare("SELECT * FROM rooms WHERE room_id = ?");
$stmt->execute([$id]);
$room = $stmt->fetch();

if (!$room) {
    // Redirect if room not found to avoid error display
    header("Location: index.php?error=room_not_found");
    exit;
}

// 2. Fetch Reviews for this Room
// Calculate average rating and fetch individual reviews
$reviews_stmt = $pdo->prepare("
    SELECT r.*, u.name 
    FROM reviews r 
    JOIN bookings b ON r.booking_id = b.booking_id 
    JOIN users u ON b.user_id = u.user_id 
    WHERE b.room_id = ?
    ORDER BY r.submitted_at DESC
");
$reviews_stmt->execute([$id]);
$reviews = $reviews_stmt->fetchAll();

// Calculate average rating
$avg_rating = null;
if (count($reviews) > 0) {
    $sum_rating = array_sum(array_column($reviews, 'rating'));
    $avg_rating = number_format($sum_rating / count($reviews), 1);
}

?>
<!DOCTYPE html>
<html>

<head>
    <title><?= htmlspecialchars($room['room_name']) ?></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="assets/style.css">
    <style>
        /* --- Base Styles for room_details.php (Continuation of Modern Theme) --- */

        /* Details Header */
        .details-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 1px solid #ddd;
        }

        .details-header h1 {
            margin: 0;
            color: #1f3a93;
            /* Deep Blue */
            font-size: 2.2em;
        }

        .back-link {
            font-size: 1.1em;
            color: #1f3a93;
            text-decoration: none;
            display: flex;
            align-items: center;
            margin-bottom: 20px;
            font-weight: 500;
        }

        .back-link:hover {
            color: #f9c74f;
            /* Accent Gold */
        }

        /* Price Box */
        .price-box {
            background: #d4edda;
            /* Light Green */
            color: #155724;
            padding: 20px;
            border-radius: 12px;
            text-align: center;
            margin-bottom: 20px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        .price-box h2 {
            margin: 0;
            font-size: 2.5em;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
        }

        .price-box h2 i {
            margin-right: 10px;
            color: #4CAF50;
            /* Primary Green */
        }

        /* Amenities List */
        .amenities-list {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            margin-top: 15px;
        }

        .amenity {
            background: #e9ecef;
            /* Light Gray */
            padding: 8px 15px;
            border-radius: 20px;
            display: flex;
            align-items: center;
            font-size: 0.9em;
            color: #333;
            transition: background 0.3s;
        }

        .amenity i {
            margin-right: 8px;
            color: #1f3a93;
            /* Deep Blue */
        }

        .amenity:hover {
            background: #dee2e6;
        }

        /* Review Section */
        .avg-rating-box {
            background: #1f3a93;
            color: white;
            padding: 10px 20px;
            border-radius: 12px;
            text-align: center;
            min-width: 150px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        .avg-rating-box span {
            font-size: 2.5em;
            font-weight: bold;
            display: block;
            line-height: 1;
        }

        .avg-rating-box i {
            color: #f9c74f;
            /* Accent Gold */
            margin-right: 5px;
        }

        .review-card {
            border-left: 4px solid #f9c74f;
            /* Accent Gold line */
            padding: 15px;
            margin-bottom: 15px;
            background: #ffffff;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.05);
        }

        .review-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 5px;
        }

        .review-header strong i {
            color: #1f3a93;
            margin-right: 5px;
        }

        .review-rating i {
            color: #f9c74f;
            /* Gold stars */
            font-size: 1.1em;
        }

        .review-card p {
            margin-top: 10px;
            color: #444;
            font-style: italic;
        }
    </style>
</head>

<body>
    <header>
        <div class="container">
            <h1><i class="fas fa-bed"></i> Cozy B&B System</h1>
            <ul>
                <li><a href="index.php"><i class="fas fa-home"></i> Home</a></li>
                <?php if (isset($_SESSION['user_id'])): ?>
                    <li><a href="dashboard_guest.php"><i class="fas fa-calendar-check"></i> My Bookings</a></li>
                    <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
                <?php else: ?>
                    <li><a href="login.php"><i class="fas fa-sign-in-alt"></i> Login</a></li>
                <?php endif; ?>
            </ul>
        </div>
    </header>

    <div class="container">
        <a href="index.php" class="back-link"><i class="fas fa-arrow-left" style="margin-right: 8px;"></i> Back to Available Rooms</a>

        <div class="details-header">
            <h1><?= htmlspecialchars($room['room_name']) ?></h1>
            <?php if ($avg_rating): ?>
                <div class="avg-rating-box">
                    <i class="fas fa-star"></i> Avg Rating: <span><?= $avg_rating ?></span>
                    <span style="font-size: 0.8em; display: block;"><?= count($reviews) ?> reviews</span>
                </div>
            <?php endif; ?>
        </div>

        <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 30px;">
            <div>
                <div class="card">
                    <h3><i class="fas fa-info-circle"></i> Room Description</h3>
                    <p><?= htmlspecialchars($room['description']) ?></p>

                    <h3 style="margin-top: 20px;"><i class="fas fa-bath"></i> Amenities</h3>
                    <div class="amenities-list">
                        <?php
                        $amenities = explode(',', $room['amenities']);
                        $icon_map = [
                            'wifi' => 'fas fa-wifi',
                            'internet' => 'fas fa-wifi',
                            'ac' => 'fas fa-wind',
                            'parking' => 'fas fa-parking',
                            'tv' => 'fas fa-tv',
                            'breakfast' => 'fas fa-mug-hot'
                        ];
                        foreach ($amenities as $amenity):
                            $clean_amenity = trim($amenity);
                            $icon = 'fas fa-check-circle'; // Default icon
                            foreach ($icon_map as $key => $value) {
                                if (stripos($clean_amenity, $key) !== false) {
                                    $icon = $value;
                                    break;
                                }
                            }
                        ?>
                            <span class="amenity"><i class="<?= $icon ?>"></i> <?= htmlspecialchars($clean_amenity) ?></span>
                        <?php endforeach; ?>
                    </div>
                </div>

                <h3 style="margin-top: 40px;"><i class="fas fa-comment-dots"></i> Guest Reviews (<?= count($reviews) ?>)</h3>
                <div class="reviews-list">
                    <?php if (empty($reviews)): ?>
                        <div class="card">
                            <p>Be the first to leave a review for this room!</p>
                        </div>
                    <?php else: ?>
                        <?php foreach ($reviews as $review): ?>
                            <div class="review-card">
                                <div class="review-header">
                                    <strong><i class="fas fa-user-circle"></i> <?= htmlspecialchars($review['name']) ?></strong>
                                    <span class="review-rating">
                                        <?php
                                        for ($i = 0; $i < $review['rating']; $i++) echo '<i class="fas fa-star"></i>';
                                        for ($i = $review['rating']; $i < 5; $i++) echo '<i class="far fa-star"></i>'; // Empty stars
                                        ?>
                                    </span>
                                </div>
                                <p style="margin-top: 5px;"><?= htmlspecialchars($review['comment']) ?></p>
                                <small style="color: #777;">Reviewed on <?= date('M d, Y', strtotime($review['submitted_at'])) ?></small>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>

            <div>
                <div class="price-box">
                    <h2>
                        <i class="fas fa-dollar-sign"></i>
                        <?= number_format($room['price_per_night'], 2) ?>
                    </h2>
                    <p style="margin-top: 5px; color: #155724;">Per Night</p>
                </div>

                <?php if (isset($_SESSION['user_id'])): ?>
                    <a href="book.php?room_id=<?= $room['room_id'] ?>" class="btn-primary" style="background: #4CAF50;">
                        <i class="fas fa-calendar-plus"></i> Book This Room Now
                    </a>
                <?php else: ?>
                    <div class="card" style="text-align: center; background: #fff;">
                        <p style="margin-bottom: 10px;">
                            <i class="fas fa-lock" style="margin-right: 5px; color: #1f3a93;"></i>
                            Please log in to proceed with a reservation.
                        </p>
                        <a href="login.php" class="btn-primary" style="background: #1f3a93;">
                            Login / Register
                        </a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

</body>

</html>