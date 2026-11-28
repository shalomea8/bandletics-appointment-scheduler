<?php
// Copy this file to db.php and enter your local database credentials.
$host = "localhost";
$username = "root";
$password = "";
$database = "athlete_scheduler";

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
try {
    $conn = new mysqli($host, $username, $password, $database);
    $conn->set_charset("utf8mb4");
} catch (mysqli_sql_exception $e) {
    http_response_code(500);
    exit("Database connection failed. Check your local configuration.");
}
