<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

$roleStmt = $conn->prepare("SELECT role FROM users WHERE id = ?");
$roleStmt->bind_param("i", $user_id);
$roleStmt->execute();
$roleResult = $roleStmt->get_result();
$user = $roleResult->fetch_assoc();

if ($user['role'] !== 'admin') {
    die("Access denied. Admins only.");
}

if (isset($_GET['approve'])) {
    $reservation_id = (int)$_GET['approve'];
    $stmt = $conn->prepare("UPDATE reservations SET status = 'Approved' WHERE id = ?");
    $stmt->bind_param("i", $reservation_id);
    $stmt->execute();
}

if (isset($_GET['deny'])) {
    $reservation_id = (int)$_GET['deny'];
    $stmt = $conn->prepare("UPDATE reservations SET status = 'Denied' WHERE id = ?");
    $stmt->bind_param("i", $reservation_id);
    $stmt->execute();
}

$reservations = $conn->query("SELECT r.*, u.name
                              FROM reservations r
                              JOIN users u ON r.user_id = u.id
                              ORDER BY r.reservation_date DESC, r.reservation_time DESC");

$wellness = $conn->query("SELECT w.*, u.name
                          FROM wellness_logs w
                          JOIN users u ON w.user_id = u.id
                          ORDER BY w.log_date DESC, w.created_at DESC");

$announcements = $conn->query("SELECT * FROM announcements ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Admin Panel</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h2>Admin Panel</h2>
    <p><a href="dashboard.php" class="btn">Back to Dashboard</a></p>

    <h3>Reservations</h3>
    <?php while ($row = $reservations->fetch_assoc()): ?>
        <div class="card">
            <p><strong>Athlete:</strong> <?php echo htmlspecialchars($row['name']); ?></p>
            <p><strong>Type:</strong> <?php echo htmlspecialchars($row['reservation_type']); ?></p>
            <p><strong>Facility:</strong> <?php echo htmlspecialchars($row['facility_name']); ?></p>
            <p><strong>Date:</strong> <?php echo htmlspecialchars($row['reservation_date']); ?></p>
            <p><strong>Time:</strong> <?php echo htmlspecialchars($row['reservation_time']); ?></p>
            <p><strong>Status:</strong> <?php echo htmlspecialchars($row['status']); ?></p>
            <p>
                <a class="btn" href="admin.php?approve=<?php echo $row['id']; ?>">Approve</a>
                <a class="btn" href="admin.php?deny=<?php echo $row['id']; ?>">Deny</a>
            </p>
        </div>
    <?php endwhile; ?>

    <h3>Wellness Logs</h3>
    <?php while ($row = $wellness->fetch_assoc()): ?>
        <div class="card">
            <p><strong>Athlete:</strong> <?php echo htmlspecialchars($row['name']); ?></p>
            <p><strong>Date:</strong> <?php echo htmlspecialchars($row['log_date']); ?></p>
            <p><strong>Mood:</strong> <?php echo htmlspecialchars($row['mood']); ?></p>
            <p><strong>Stress Level:</strong> <?php echo htmlspecialchars($row['stress_level']); ?></p>
            <p><strong>Sleep Hours:</strong> <?php echo htmlspecialchars($row['sleep_hours']); ?></p>
            <p><strong>Hydration:</strong> <?php echo htmlspecialchars($row['hydration_level']); ?></p>
            <p><strong>Notes:</strong> <?php echo htmlspecialchars($row['notes']); ?></p>
        </div>
    <?php endwhile; ?>

    <h3>Announcements</h3>
    <?php while ($row = $announcements->fetch_assoc()): ?>
        <div class="card">
            <p><strong><?php echo htmlspecialchars($row['title']); ?></strong></p>
            <p><?php echo htmlspecialchars($row['message']); ?></p>
            <p><?php echo htmlspecialchars($row['created_at']); ?></p>
        </div>
    <?php endwhile; ?>
</div>
</body>
</html>