<?php
session_start();
include "db.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    echo "Invalid Request!";
    exit;
}

$name = trim($_POST['name']);
$email = filter_var(trim($_POST['email']), FILTER_VALIDATE_EMAIL);
$password = $_POST['password'];

$hashedPassword = password_hash($password, PASSWORD_DEFAULT);

$stmt = $conn->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
$stmt->bind_param("sss", $name, $email, $hashedPassword);

if ($stmt->execute()) {

    // ✅ Auto login after registration
    $_SESSION['user_id'] = $stmt->insert_id;
    $_SESSION['user_name'] = $name;

    header("Location: main.php");
    exit;
} 
else {
    echo "<script>alert('Email already exists'); window.location='register.html';</script>";
}
?>
