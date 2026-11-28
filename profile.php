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
    $sport = trim($_POST['sport']);
    $position = trim($_POST['position']);
    $year_level = trim($_POST['year_level']);
    $phone = trim($_POST['phone']);
    $bio = trim($_POST['bio']);

    $stmt = $conn->prepare("UPDATE profiles 
                            SET sport = ?, position = ?, year_level = ?, phone = ?, bio = ?
                            WHERE user_id = ?");

    if (!$stmt) {
        die("Update prepare failed: " . $conn->error);
    }

    $stmt->bind_param("sssssi", $sport, $position, $year_level, $phone, $bio, $user_id);

    if ($stmt->execute()) {
        $message = "Profile updated successfully.";
    } else {
        $message = "Error updating profile: " . $stmt->error;
    }
}

$stmt = $conn->prepare("SELECT u.name, u.email, p.sport, p.position, p.year_level, p.phone, p.bio
                        FROM users u
                        LEFT JOIN profiles p ON u.id = p.user_id
                        WHERE u.id = ?");

if (!$stmt) {
    die("Select prepare failed: " . $conn->error);
}

$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$profile = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>My Profile</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h2>My Profile</h2>

    <?php if (!empty($message)) echo "<p>$message</p>"; ?>

    <form method="POST">
        <p><strong>Name:</strong> <?php echo htmlspecialchars($profile['name'] ?? ''); ?></p>
        <p><strong>Email:</strong> <?php echo htmlspecialchars($profile['email'] ?? ''); ?></p>

        <p>
            <label>Sport</label><br>
            <input type="text" name="sport" value="<?php echo htmlspecialchars($profile['sport'] ?? ''); ?>">
        </p>

        <p>
            <label>Position</label><br>
            <input type="text" name="position" value="<?php echo htmlspecialchars($profile['position'] ?? ''); ?>">
        </p>

        <p>
            <label>Year Level</label><br>
            <input type="text" name="year_level" value="<?php echo htmlspecialchars($profile['year_level'] ?? ''); ?>">
        </p>

        <p>
            <label>Phone</label><br>
            <input type="text" name="phone" value="<?php echo htmlspecialchars($profile['phone'] ?? ''); ?>">
        </p>

        <p>
            <label>Bio</label><br>
            <textarea name="bio" rows="4"><?php echo htmlspecialchars($profile['bio'] ?? ''); ?></textarea>
        </p>

        <p><button type="submit" class="btn">Save Profile</button></p>
        <p><a href="dashboard.php" class="btn">Back to Dashboard</a></p>
    </form>
</div>
</body>
</html>