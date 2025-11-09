<?php
// submit_booking.php
require_once 'db_booking.php'; // db_booking.php now defines $conn_bookings

// Only allow POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Method not allowed');
}

// Simple sanitizer
function clean($v) {
    return trim($v);
}

// Collect form values
$name        = isset($_POST['name']) ? clean($_POST['name']) : '';
$phone       = isset($_POST['phone']) ? clean($_POST['phone']) : '';
$interests   = isset($_POST['interests']) ? clean($_POST['interests']) : '';
$destination = isset($_POST['destination']) ? clean($_POST['destination']) : 'Unknown';

// Validation
$errors = [];

if (strlen($name) < 2) {
    $errors[] = 'Please enter a valid name.';
}

$digits = preg_replace('/\D+/', '', $phone);
if (strlen($digits) < 10) {
    $errors[] = 'Please enter a valid phone number (10+ digits).';
}

if (empty($destination)) {
    $errors[] = 'Destination missing';
}

if (!empty($errors)) {
    $msg = htmlspecialchars($errors[0], ENT_QUOTES, 'UTF-8');
    exit("Error: $msg");
}

// Prepare insert query using $conn_bookings
$stmt = $conn_bookings->prepare("
    INSERT INTO bookings (destination, name, phone, interests, user_ip)
    VALUES (?, ?, ?, ?, ?)
");

if (!$stmt) {
    error_log("Prepare failed: " . $conn_bookings->error);
    http_response_code(500);
    exit("Server error.");
}

$user_ip = $_SERVER['REMOTE_ADDR'] ?? '';

$stmt->bind_param("sssss", $destination, $name, $phone, $interests, $user_ip);

if ($stmt->execute()) {
    $stmt->close();
    header("Location: booking-success.php");
    exit;
} else {
    error_log('Execute failed: ' . $stmt->error);
    http_response_code(500);
    exit("Failed to save booking. Please try again later.");
}
?>
