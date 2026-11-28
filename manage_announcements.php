<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: dashboard.php");
    exit();
}

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = trim($_POST['title']);
    $messageText = trim($_POST['message']);

    if ($title != "" && $messageText != "") {
        $stmt = $conn->prepare("INSERT INTO announcements (title, message) VALUES (?, ?)");
        $stmt->bind_param("ss", $title, $messageText);
        if ($stmt->execute()) {
            $message = "Announcement posted.";
        }
        $stmt->close();
    }
}

$result = $conn->query("SELECT * FROM announcements ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Manage Announcements</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h2>Manage Announcements</h2>

        <?php if ($message != ""): ?>
            <div class="message"><?php echo $message; ?></div>
        <?php endif; ?>

        <form method="POST">
            <input type="text" name="title" placeholder="Announcement Title" required>
            <textarea name="message" placeholder="Announcement Message" required style="width:100%; height:120px; padding:10px;"></textarea>
            <button type="submit">Post Announcement</button>
        </form>

        <hr>

        <h3>Existing Announcements</h3>

        <?php if ($result && $result->num_rows > 0): ?>
            <?php while ($row = $result->fetch_assoc()): ?>
                <div class="card">
                    <strong><?php echo htmlspecialchars($row['title']); ?></strong><br><br>
                    <?php echo nl2br(htmlspecialchars($row['message'])); ?><br><br>
                    <small><?php echo htmlspecialchars($row['created_at']); ?></small>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <div class="message">No announcements yet.</div>
        <?php endif; ?>

        <a href="admin.php">Back to Admin Panel</a>
    </div>
</body>
</html>
