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

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = trim($_POST['title']);
    $body = trim($_POST['message']);

    $stmt = $conn->prepare("INSERT INTO announcements (title, message) VALUES (?, ?)");
    $stmt->bind_param("ss", $title, $body);

    if ($stmt->execute()) {
        $message = "Announcement posted successfully.";
    } else {
        $message = "Error posting announcement.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Create Announcement</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h2>Create Announcement</h2>
    <?php if (!empty($message)) echo "<p>$message</p>"; ?>

    <form method="POST">
        <p>
            <label>Title</label><br>
            <input type="text" name="title" required>
        </p>
        <p>
            <label>Message</label><br>
            <textarea name="message" rows="5" required></textarea>
        </p>
        <p><button type="submit" class="btn">Post Announcement</button></p>
        <p><a href="admin.php" class="btn">Back to Admin Panel</a></p>
    </form>
</div>
</body>
</html>