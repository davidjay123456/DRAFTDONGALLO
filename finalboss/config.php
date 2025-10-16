<?php
// config.php - simple localhost settings
$DB_HOST = 'localhost';
$DB_USER = 'root';
$DB_PASS = '';        // leave empty if using default XAMPP/MAMP
$DB_NAME = 'dongallo';

// create mysqli connection (simple)
$conn = new mysqli($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME);
if ($conn->connect_error) {
    die("DB connection failed: " . $conn->connect_error);
}
$conn->set_charset("utf8mb4");
