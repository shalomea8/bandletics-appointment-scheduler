<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$message = "";
$user_id = $_SESSION['user_id'];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $reservation_type = "Weight Room";
    $facility_name = trim($_POST['facility_name']);
    $reservation_date = $_POST['reservation_date'];
    $reservation_time = $_POST['reservation_time'];

    $check = $conn->prepare("SELECT id FROM reservations
                             WHERE facility_name = ?
                             AND reservation_date = ?
                             AND reservation_time = ?
                             AND status IN ('Pending', 'Approved')");
    $check->bind_param("sss", $facility_name, $reservation_date, $reservation_time);
    $check->execute();
    $result = $check->get_result();

    if ($result->num_rows > 0) {
        $message = "That weight room slot is already reserved for that date and time.";
    } else {
        $stmt = $conn->prepare("INSERT INTO reservations (user_id, reservation_type, facility_name, reservation_date, reservation_time)
                                VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("issss", $user_id, $reservation_type, $facility_name, $reservation_date, $reservation_time);

        if ($stmt->execute()) {
            $message = "Weight room reservation submitted successfully.";
        } else {
            $message = "Error submitting reservation.";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Reserve Weight Room</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h2>Weight Room Reservation</h2>
    <?php if (!empty($message)) echo "<p>$message</p>"; ?>

    <form method="POST">
        <p>
            <label>Facility Name</label><br>
            <input type="text" name="facility_name" required>
        </p>
        <p>
            <label>Date</label><br>
            <input type="date" name="reservation_date" required>
        </p>
        <p>
            <label>Time</label><br>
            <input type="time" name="reservation_time" required>
        </p>
        <p><button type="submit" class="btn">Reserve Weight Room</button></p>
        <p><a href="dashboard.php" class="btn">Back to Dashboard</a></p>
    </form>
</div>
</body>
</html>