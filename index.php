<?php
session_start();
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Tuskegee Student Athlete Scheduler</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <div class="header">
        <?php if (is_file(__DIR__ . "/images/athletics.jpeg")): ?><img src="images/athletics.jpeg" alt="Tuskegee University Logo" class="logo"><?php endif; ?>
        <h1>Tuskegee University Student Athlete Scheduler</h1>
        <p>Tuskegee University Athlete Support Portal</p>
    </div>

    <div class="hero">
        <?php if (is_file(__DIR__ . "/images/banner.jpeg")): ?><img src="images/banner.jpeg" alt="Tuskegee University Athletics Department" class="banner"><?php endif; ?>
    </div>

    <div class="container">
        <h2>Welcome</h2>
        <p>
            This portal helps Tuskegee University student athletes manage field reservations,
            weight room scheduling, announcements, and athlete support tools in one place.
        </p>

        <?php if (isset($_SESSION['user_id'])): ?>
            <div class="card">
                <p>Welcome back, <?php echo htmlspecialchars($_SESSION['user_name']); ?>.</p>
                <a href="dashboard.php">Go to Dashboard</a>
            </div>

            <div class="card">
                <a href="logout.php">Logout</a>
            </div>
        <?php else: ?>
            <div class="card">
                <h3>New Here?</h3>
                <p>Create your athlete account to access reservations and support tools.</p>
                <a href="register.php">Create an Account</a>
            </div>

            <div class="card">
                <h3>Already Registered?</h3>
                <p>Log in to manage your schedule and athlete resources.</p>
                <a href="login.php">Login</a>
            </div>
        <?php endif; ?>
    </div>

    <div class="footer">
        Tuskegee University Student Athletics Department Scheduler
    </div>

</body>
</html>