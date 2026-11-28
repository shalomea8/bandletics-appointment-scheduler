<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$userName = $_SESSION['user_name'];

$roleStmt = $conn->prepare("SELECT role FROM users WHERE id = ?");
$roleStmt->bind_param("i", $user_id);
$roleStmt->execute();
$roleResult = $roleStmt->get_result();
$userData = $roleResult->fetch_assoc();
$role = $userData['role'];

$resStmt = $conn->prepare("SELECT * FROM reservations WHERE user_id = ? ORDER BY reservation_date DESC, reservation_time DESC");
$resStmt->bind_param("i", $user_id);
$resStmt->execute();
$reservations = $resStmt->get_result();

$wellStmt = $conn->prepare("SELECT * FROM wellness_logs WHERE user_id = ? ORDER BY log_date DESC LIMIT 3");
$wellStmt->bind_param("i", $user_id);
$wellStmt->execute();
$wellness = $wellStmt->get_result();

$announcements = $conn->query("SELECT * FROM announcements ORDER BY created_at DESC LIMIT 3");
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="dashboard">

    <aside class="sidebar">
        <div class="sidebar-top">
            <?php if (is_file(__DIR__ . "/images/athletics.jpeg")): ?><img src="images/athletics.jpeg" alt="Tuskegee Logo" class="logo"><?php endif; ?>
            <h2>Scheduler</h2>
            <p>Tuskegee Athletics</p>
        </div>

        <nav class="sidebar-menu">
            <a href="dashboard.php">Dashboard</a>
            <a href="reserve_field.php">Field Reservations</a>
            <a href="reserve_weightroom.php">Weight Room</a>
            <a href="wellness.php">Wellness Logs</a>
            <a href="announcements.php">Announcements</a>
            <a href="profile.php">My Profile</a>
            <?php if ($role === 'admin'): ?>
                <a href="admin.php">Admin Panel</a>
                <a href="create_announcement.php">Create Announcement</a>
            <?php endif; ?>
            <a href="logout.php">Logout</a>
        </nav>
    </aside>

    <main class="main-content">
        <header class="topbar">
            <h1>Welcome, <?php echo htmlspecialchars($userName); ?></h1>
            <p>Student Athlete Scheduler Portal</p>
        </header>

        <section class="dashboard-grid">
            <div class="card">
                <h3>Field Reservations</h3>
                <p>Reserve practice fields and athletic spaces.</p>
                <a href="reserve_field.php" class="btn">Open</a>
            </div>

            <div class="card">
                <h3>Weight Room Scheduling</h3>
                <p>Book training times for weight room access.</p>
                <a href="reserve_weightroom.php" class="btn">Open</a>
            </div>

            <div class="card">
                <h3>Wellness Logs</h3>
                <p>Track sleep, stress, hydration, and mood.</p>
                <a href="wellness.php" class="btn">Open</a>
            </div>

            <div class="card">
                <h3>My Profile</h3>
                <p>Update your athlete details and information.</p>
                <a href="profile.php" class="btn">Open</a>
            </div>
        </section>

        <section class="card">
            <h3>My Reservations</h3>
            <?php if ($reservations->num_rows > 0): ?>
                <?php while ($row = $reservations->fetch_assoc()): ?>
                    <p>
                        <strong><?php echo htmlspecialchars($row['reservation_type']); ?></strong> -
                        <?php echo htmlspecialchars($row['facility_name']); ?> on
                        <?php echo htmlspecialchars($row['reservation_date']); ?> at
                        <?php echo htmlspecialchars($row['reservation_time']); ?>
                        (<?php echo htmlspecialchars($row['status']); ?>)
                    </p>
                <?php endwhile; ?>
            <?php else: ?>
                <p>No reservations yet.</p>
            <?php endif; ?>
        </section>

        <section class="card">
            <h3>Recent Wellness Logs</h3>
            <?php if ($wellness->num_rows > 0): ?>
                <?php while ($row = $wellness->fetch_assoc()): ?>
                    <p>
                        <?php echo htmlspecialchars($row['log_date']); ?> -
                        Mood: <?php echo htmlspecialchars($row['mood']); ?>,
                        Stress: <?php echo htmlspecialchars($row['stress_level']); ?>,
                        Sleep: <?php echo htmlspecialchars($row['sleep_hours']); ?> hrs
                    </p>
                <?php endwhile; ?>
            <?php else: ?>
                <p>No wellness logs yet.</p>
            <?php endif; ?>
        </section>

        <section class="card">
            <h3>Latest Announcements</h3>
            <?php if ($announcements->num_rows > 0): ?>
                <?php while ($row = $announcements->fetch_assoc()): ?>
                    <p><strong><?php echo htmlspecialchars($row['title']); ?></strong><br>
                    <?php echo htmlspecialchars($row['message']); ?></p>
                <?php endwhile; ?>
            <?php else: ?>
                <p>No announcements yet.</p>
            <?php endif; ?>
        </section>
    </main>
</div>

</body>
</html>