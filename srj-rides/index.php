
<?php
session_start();

if (isset($_SESSION["user_id"])) {
    switch ($_SESSION["role"]) {
        case "STUDENT":
            header("Location: student/dashboard.php");
            exit;
        case "DRIVER":
            header("Location: driver/dashboard.php");
            exit;
        case "ADMIN":
            header("Location: admin/dashboard.php");
            exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SRJ RIDE | Your Ride. Your Time.</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<header class="navbar">
    <a href="index.php" class="logo">SRJ <span>RIDE</span></a>
    <a href="login.php" class="nav-login">Log In</a>
</header>

<main class="welcome">
    <div class="welcome-content">
        <span class="tagline">STUDENT TRANSPORTATION MADE EASIER</span>
        <h1>Your ride.<br><span>Your time.</span></h1>
        <p>
            Book your ride, connect with trusted drivers,
            and make your daily journey easier with SRJ RIDE.
        </p>

        <a href="register.php" class="btn-primary">GET STARTED</a>
        <p class="existing-account">
            Already have an account?
            <a href="login.php">Log in</a>
        </p>
    </div>

    <div class="welcome-visual">
        <div class="ride-circle">SRJ</div>
        <h2>RIDE WITH CONFIDENCE</h2>
        <p>Safe. Convenient. Reliable.</p>
    </div>
</main>

<script src="assets/js/app.js"></script>
</body>
</html>