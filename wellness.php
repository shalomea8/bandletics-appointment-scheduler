<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $mood = trim($_POST['mood']);
    $stress_level = (int)$_POST['stress_level'];
    $sleep_hours = (float)$_POST['sleep_hours'];
    $hydration_level = trim($_POST['hydration_level']);
    $notes = trim($_POST['notes']);
    $log_date = $_POST['log_date'];

    $stmt = $conn->prepare("INSERT INTO wellness_logs (user_id, mood, stress_level, sleep_hours, hydration_level, notes, log_date)
                            VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("isidsss", $user_id, $mood, $stress_level, $sleep_hours, $hydration_level, $notes, $log_date);

    if ($stmt->execute()) {
        $message = "Wellness log submitted successfully.";
    } else {
        $message = "Error submitting wellness log.";
    }
}

$logsStmt = $conn->prepare("SELECT * FROM wellness_logs WHERE user_id = ? ORDER BY log_date DESC, created_at DESC");
$logsStmt->bind_param("i", $user_id);
$logsStmt->execute();
$logs = $logsStmt->get_result();
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Wellness Logs</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h2>Wellness Logs</h2>
    <?php if (!empty($message)) echo "<p>$message</p>"; ?>

    <form method="POST">
        <p>
            <label>Date</label><br>
            <input type="date" name="log_date" required value="<?php echo date('Y-m-d'); ?>">
        </p>

        <p>
            <label>Mood</label><br>
            <select name="mood" required>
                <option value="">Select Mood</option>
                <option value="Good">Good</option>
                <option value="Okay">Okay</option>
                <option value="Bad">Bad</option>
            </select>
        </p>

        <p>
            <label>Stress Level (1-10)</label><br>
            <input type="number" name="stress_level" min="1" max="10" required>
        </p>

        <p>
            <label>Sleep Hours</label><br>
            <input type="number" step="0.1" name="sleep_hours" min="0" max="24" required>
        </p>

        <p>
            <label>Hydration Level</label><br>
            <select name="hydration_level" required>
                <option value="">Select</option>
                <option value="Low">Low</option>
                <option value="Medium">Medium</option>
                <option value="High">High</option>
            </select>
        </p>

        <p>
            <label>Notes</label><br>
            <textarea name="notes" rows="4"></textarea>
        </p>

        <p><button type="submit" class="btn">Submit Wellness Log</button></p>
        <p><a href="dashboard.php" class="btn">Back to Dashboard</a></p>
    </form>

    <hr>

    <h3>My Previous Wellness Logs</h3>

    <?php if ($logs->num_rows > 0): ?>
        <?php while ($row = $logs->fetch_assoc()): ?>
            <div class="card">
                <p><strong>Date:</strong> <?php echo htmlspecialchars($row['log_date']); ?></p>
                <p><strong>Mood:</strong> <?php echo htmlspecialchars($row['mood']); ?></p>
                <p><strong>Stress Level:</strong> <?php echo htmlspecialchars($row['stress_level']); ?></p>
                <p><strong>Sleep Hours:</strong> <?php echo htmlspecialchars($row['sleep_hours']); ?></p>
                <p><strong>Hydration:</strong> <?php echo htmlspecialchars($row['hydration_level']); ?></p>
                <p><strong>Notes:</strong> <?php echo htmlspecialchars($row['notes']); ?></p>
            </div>
        <?php endwhile; ?>
    <?php else: ?>
        <p>No wellness logs yet.</p>
    <?php endif; ?>
</div>
</body>
</html>