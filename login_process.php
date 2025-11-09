<?php
session_start();
include "db.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    echo "Invalid Request!";
    exit;
}

$email = filter_var(trim($_POST['email']), FILTER_VALIDATE_EMAIL);
$password = $_POST['password'];

$stmt = $conn->prepare("SELECT id, name, password FROM users WHERE email=?");
$stmt->bind_param("s", $email);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows === 1) {
    $stmt->bind_result($id, $name, $hashedPassword);
    $stmt->fetch();

    if (password_verify($password, $hashedPassword)) {

        // ✅ Store session
        $_SESSION['user_id'] = $id;
        $_SESSION['user_name'] = $name;

        header("Location: main.php");
        exit;
    } else {
        echo "<script>alert('Incorrect Password'); window.location='login.html';</script>";
    }
}
else {
    echo "<script>alert('Email not registered'); window.location='register.html';</script>";
}
?>
