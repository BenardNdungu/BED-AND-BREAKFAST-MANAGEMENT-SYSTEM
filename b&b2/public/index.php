<?php
session_start();
require '../config/db.php';
$stmt = $pdo->query("SELECT * FROM rooms WHERE status = 'available' LIMIT 6");
$rooms = $stmt->fetchAll();

if (isset($_GET['denied']) && isset($_SESSION['denied_reason'])): ?>
<div class="alert error">
    <i class="fa-solid fa-circle-xmark"></i>
    <strong>Account Denied:</strong>
    <?= htmlspecialchars($_SESSION['denied_reason']) ?>
</div>
<?php unset($_SESSION['denied_reason']); endif;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>B&B System | Luxury Stay</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        :root {
            --primary: #1a2a6c;
            --accent: #f39c12;
            --light-bg: #f8f9fa;
            --text-main: #2d3436;
            --white: #ffffff;
            --shadow: 0 10px 30px rgba(0,0,0,0.1);
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Poppins', sans-serif; background: var(--light-bg); color: var(--text-main); }

        /* Navigation */
        .navbar { background: var(--white); padding: 1rem 5%; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 2px 10px rgba(0,0,0,0.05); position: sticky; top: 0; z-index: 1000; }
        .logo { color: var(--primary); font-size: 1.5rem; font-weight: 800; text-decoration: none; }
        .nav-links { list-style: none; display: flex; gap: 20px; }
        .nav-links a { text-decoration: none; color: var(--text-main); font-weight: 500; transition: 0.3s; }
        .nav-links a:hover { color: var(--accent); }

        /* Hero Section */
        .hero { 
            background: linear-gradient(rgba(26, 42, 108, 0.7), rgba(26, 42, 108, 0.7)), url('https://images.unsplash.com/photo-1566073771259-6a8506099945?auto=format&fit=crop&w=1350&q=80');
            background-size: cover; background-position: center;
            height: 500px; display: flex; flex-direction: column; justify-content: center; align-items: center; text-align: center; color: white; padding: 20px;
        }
        .hero h1 { font-size: 3rem; margin-bottom: 10px; }
        .hero p { font-size: 1.2rem; margin-bottom: 25px; opacity: 0.9; }

        /* Features Section */
        .features { display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 30px; padding: 50px 5%; background: white; margin-top: -50px; border-radius: 15px; box-shadow: var(--shadow); position: relative; width: 90%; margin-left: auto; margin-right: auto; }
        .feat-item { text-align: center; padding: 20px; }
        .feat-item i { font-size: 2rem; color: var(--accent); margin-bottom: 15px; }

        /* Room Section */
        .container { max-width: 1200px; margin: 60px auto; padding: 0 20px; }
        .section-title { text-align: center; margin-bottom: 40px; }
        .section-title h2 { font-size: 2.2rem; color: var(--primary); }
        .section-title div { width: 50px; height: 3px; background: var(--accent); margin: 10px auto; }

        .room-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(350px, 1fr)); gap: 30px; }
        .room-card { background: white; border-radius: 15px; overflow: hidden; box-shadow: var(--shadow); transition: 0.3s; position: relative; }
        .room-card:hover { transform: translateY(-10px); }
        .room-info { padding: 25px; }
        .room-price { background: var(--accent); color: white; padding: 5px 15px; border-radius: 20px; font-weight: bold; position: absolute; top: 20px; right: 20px; }
        .room-card h3 { margin-bottom: 10px; color: var(--primary); }
        .btn-view { display: block; width: 100%; padding: 12px; background: var(--primary); color: white; text-align: center; text-decoration: none; border-radius: 8px; margin-top: 20px; font-weight: 600; }
        .btn-view:hover { background: #000; }

        footer { background: var(--primary); color: white; padding: 40px 5%; text-align: center; margin-top: 50px; }
    </style>
</head>
<body>

<header class="navbar">
    <a href="index.php" class="logo"><i class="fa-solid fa-hotel"></i> LUXE B&B</a>
    <nav>
        <ul class="nav-links">
            <li><a href="index.php">Home</a></li>
            <?php if(isset($_SESSION['user_id'])): ?>
                <li><a href="dashboard_guest.php">My Bookings</a></li>
                <li><a href="logout.php" style="color: #ff7675;">Logout</a></li>
            <?php else: ?>
                <li><a href="login.php">Login</a></li>
                <li><a href="register.php" style="background: var(--accent); padding: 8px 15px; border-radius: 5px; color: white;">Join Now</a></li>
            <?php endif; ?>
        </ul>
    </nav>
</header>

<section class="hero">
    <h1>Find Your Dream Escape</h1>
    <p>Discover hand-picked rooms for your next unforgettable journey.</p>
</section>

<section class="features">
    <div class="feat-item">
        <i class="fa-solid fa-shield-heart"></i>
        <h3>Secure Booking</h3>
        <p>Your data and payments are always protected.</p>
    </div>
    <div class="feat-item">
        <i class="fa-solid fa-mug-hot"></i>
        <h3>Free Breakfast</h3>
        <p>Start your mornings with fresh, local delights.</p>
    </div>
    <div class="feat-item">
        <i class="fa-solid fa-wifi"></i>
        <h3>High-Speed WiFi</h3>
        <p>Stay connected with high-speed internet in every room.</p>
    </div>
</section>

<main class="container">
    <div class="section-title">
        <h2>Available Accommodations</h2>
        <div></div>
    </div>

    <div class="room-grid">
        <?php if(empty($rooms)): ?>
            <p style="text-align: center; grid-column: 1/-1;">No rooms available at the moment. Please check back later!</p>
        <?php endif; ?>

        <?php foreach($rooms as $room): ?>
            <div class="room-card">
                <div class="room-price"> Ksh <?= number_format($room['price_per_night'], 0) ?>/night</div>
                <img src="https://images.unsplash.com/photo-1611892440504-42a792e24d32?auto=format&fit=crop&w=500&q=60" alt="Room Image" style="width: 100%; height: 200px; object-fit: cover;">
                
                <div class="room-info">
                    <h3><?= htmlspecialchars($room['room_name']) ?></h3>
                    <p class="room-desc" style="color: #636e72; font-size: 0.9rem;">
                        <?= substr(htmlspecialchars($room['description']), 0, 100) ?>...
                    </p>
                    <a href="room_details.php?id=<?= $room['room_id'] ?>" class="btn-view">
                        Book This Room
                    </a>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</main>

<footer>
    <p>&copy; <?= date('Y') ?> LUXE B&B System. Crafting unforgettable stays.</p><br>
    <p>
        <a href="#" style="color: white; margin: 0 10px;"><i class="fab fa-facebook-f"></i></a>
        <a href="#" style="color: white; margin: 0 10px;"><i class="fab fa-twitter"></i></a>
        <a href="#" style="color: white; margin: 0 10px;"><i class="fab fa-instagram"></i></a>
    </p><br>
    <p>Contact us:</p>

    <p>Email: info@luxebb.com  |  Phone: 0755 522 211</p>
    
</footer>

</body>
</html>