<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

$stmt = $conn->prepare("SELECT facility_name, reservation_date, reservation_time, status, created_at FROM reservations WHERE user_id = ? ORDER BY reservation_date, reservation_time");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html>
<head>
    <title>My Reservations</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h2>My Reservations</h2>

        <?php if ($result->num_rows > 0): ?>
            <?php while ($row = $result->fetch_assoc()): ?>
                <div class="card">
                    <strong>Facility:</strong> <?php echo htmlspecialchars($row['facility_name']); ?><br>
                    <strong>Date:</strong> <?php echo htmlspecialchars($row['reservation_date']); ?><br>
                    <strong>Time:</strong> <?php echo htmlspecialchars($row['reservation_time']); ?><br>
                    <strong>Status:</strong> <?php echo htmlspecialchars($row['status']); ?><br>
                    <strong>Booked:</strong> <?php echo htmlspecialchars($row['created_at']); ?>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <div class="message">No reservations found.</div>
        <?php endif; ?>

        <a href="dashboard.php">Back to Dashboard</a>
    </div>
</body>
</html>
