<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Pending Approval | B&B System</title>

<style>
    /* ===== PENDING APPROVAL STYLES ===== */
:root {
    --primary: #1a2a6c;
    --accent: #f39c12;
    --info-blue: #3498db;
    --bg-gradient: linear-gradient(135deg, #1a2a6c, #b21f1f, #fdbb2d);
    --white: #ffffff;
    --text-muted: #636e72;
    --shadow-lg: 0 15px 35px rgba(0,0,0,0.2);
}

* { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Segoe UI', sans-serif; }

.auth-page {
    background: var(--bg-gradient);
    background-size: 400% 400%;
    animation: gradientBG 15s ease infinite;
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 20px;
}

@keyframes gradientBG {
    0% { background-position: 0% 50%; }
    50% { background-position: 100% 50%; }
    100% { background-position: 0% 50%; }
}

.auth-container { width: 100%; max-width: 450px; }

.auth-card {
    background: var(--white);
    padding: 50px 40px;
    border-radius: 20px;
    box-shadow: var(--shadow-lg);
    text-align: center;
}

.animate-card { animation: slideUp 0.6s ease-out; }

@keyframes slideUp {
    from { opacity: 0; transform: translateY(30px); }
    to { opacity: 1; transform: translateY(0); }
}

.auth-header { margin-bottom: 25px; }

.auth-icon {
    font-size: 4rem;
    color: var(--accent); /* Hourglass in Gold */
    margin-bottom: 20px;
    animation: pulse 2s infinite;
}

@keyframes pulse {
    0% { transform: scale(1); opacity: 1; }
    50% { transform: scale(1.1); opacity: 0.8; }
    100% { transform: scale(1); opacity: 1; }
}

.auth-header h2 { color: var(--primary); font-size: 1.8rem; margin-bottom: 8px; }
.auth-header p { color: var(--text-muted); font-size: 1rem; }

/* Info Alert Box */
.alert.info {
    background: #ebf5fb;
    color: #2c3e50;
    padding: 20px;
    border-radius: 12px;
    margin: 30px 0;
    font-size: 0.95rem;
    line-height: 1.6;
    border-left: 5px solid var(--info-blue);
    text-align: left;
}

.alert.info i {
    color: var(--info-blue);
    margin-right: 10px;
    font-size: 1.1rem;
}

.info-section {
    text-align: left;
    margin-bottom: 30px;
    font-size: 0.95rem;
    color: #34495e;
}
.info-section ul {
    margin-top: 10px;
    padding-left: 20px;
}
.info-section ul li {
    margin-bottom: 8px;
}

/* Button */
.btn {
    padding: 14px 20px;
    border-radius: 10px;
    border: none;
    font-size: 1rem;
    font-weight: 600;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    transition: 0.3s;
    text-decoration: none;
}

.full-width { width: 100%; }

.btn.primary {
    background: var(--primary);
    color: white;
}

.btn.primary:hover {
    background: #000;
    transform: translateY(-2px);
}
</style>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>
<body class="auth-page">

<div class="auth-container">
    <div class="auth-card animate-card">

        <div class="auth-header">
            <i class="fa-solid fa-hourglass-half auth-icon"></i>
            <h2>Approval Pending</h2>
            <p>Your request is under review</p>
        </div>

        <div class="alert info">
            <i class="fa-solid fa-circle-info"></i>
            Thank you for registering as a <strong>Property Owner</strong>.<br><br>
            Your account is currently awaiting approval from an administrator.
            This process usually takes a short time.
        </div>
        <div class="info-section">
            <strong>What happens next?</strong>
            <ul>
                <li>An admin will review your application.</li>
                <li>You will receive an email notification once your account is approved.</li>
                <li>If additional information is needed, we will contact you via email.</li>
            </ul>

        </div>

        <a href="index.php" class="btn primary full-width">
            <i class="fa-solid fa-house"></i> Back to Home
        </a>


    </div>
</div>

</body>
</html>
