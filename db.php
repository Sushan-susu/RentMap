<?php
require_once __DIR__ . '/config.php';
mysqli_report(MYSQLI_REPORT_OFF);
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
if ($conn->connect_errno) {
    error_log('RentMap database connection failed: ' . $conn->connect_error);
    http_response_code(500);
    exit('Application unavailable. Please check the database configuration.');
}
if (!$conn->set_charset('utf8mb4')) {
    error_log('RentMap charset setup failed: ' . $conn->error);
    http_response_code(500);
    exit('Could not initialize the database connection.');
}
?>