<?php
include 'db.php';

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $plainPassword = $_POST['password'];
    $role = "athlete";

    $password = password_hash($plainPassword, PASSWORD_DEFAULT);

    $check = $conn->prepare("SELECT id FROM users WHERE email = ?");
    $check->bind_param("s", $email);
    $check->execute();
    $result = $check->get_result();

    if ($result->num_rows > 0) {
        $message = "That email is already registered.";
    } else {
        $stmt = $conn->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $name, $email, $password, $role);

        if ($stmt->execute()) {
            $user_id = $stmt->insert_id;

            $profileStmt = $conn->prepare("INSERT INTO profiles (user_id) VALUES (?)");
            $profileStmt->bind_param("i", $user_id);
            $profileStmt->execute();

            $message = "Account created successfully. <a href='login.php'>Login here</a>";
        } else {
            $message = "Error creating account.";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Register</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h2>Create Account</h2>
    <?php if (!empty($message)) echo "<p>$message</p>"; ?>

    <form method="POST">
        <p><input type="text" name="name" placeholder="Full Name" required></p>
        <p><input type="email" name="email" placeholder="Email" required></p>
        <p><input type="password" name="password" placeholder="Password" required></p>
        <p><button type="submit" class="btn">Register</button></p>
    </form>
</div>
</body>
</html>