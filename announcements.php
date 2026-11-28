<?php
session_start();
include 'db.php';

$result = $conn->query("SELECT * FROM announcements ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Announcements</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h2>Announcements</h2>
    <p><a href="dashboard.php" class="btn">Back to Dashboard</a></p>

    <?php if ($result->num_rows > 0): ?>
        <?php while ($row = $result->fetch_assoc()): ?>
            <div class="card">
                <h3><?php echo htmlspecialchars($row['title']); ?></h3>
                <p><?php echo htmlspecialchars($row['message']); ?></p>
                <small><?php echo htmlspecialchars($row['created_at']); ?></small>
            </div>
        <?php endwhile; ?>
    <?php else: ?>
        <p>No announcements yet.</p>
    <?php endif; ?>
</div>
</body>
</html>