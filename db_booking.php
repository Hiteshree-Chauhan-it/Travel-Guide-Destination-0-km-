<?php
// db_booking.php — Database connection for bookings

$DB_HOST = 'localhost';
$DB_USER = 'root';
$DB_PASS = '';
$DB_NAME = 'destination0km';

// Create connection
$conn_bookings = new mysqli($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME);

// Check connection
if ($conn_bookings->connect_error) {
    error_log('Booking DB connect error: ' . $conn_bookings->connect_error);
    http_response_code(500);
    exit('Database connection error.');
}

// Set charset
$conn_bookings->set_charset('utf8mb4');
?>
