<?php
session_start();
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = htmlspecialchars(trim($_POST['email']));
    $password = $_POST['password'];
    $remember = isset($_POST['remember']);

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "<h3>Invalid email format.</h3><a href='login.html'>Go Back</a>";
        exit;
    }

    $stmt = $conn->prepare("SELECT id, password, name, role FROM users WHERE email=?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows == 1) {
        $stmt->bind_result($id, $hashedPassword, $name, $role);
        $stmt->fetch();

        if (password_verify($password, $hashedPassword)) {
            $_SESSION['user_id'] = $id;
            $_SESSION['user_name'] = $name;
            $_SESSION['role'] = $role;
            $_SESSION['last_activity'] = time();

            if ($remember) {
                setcookie("user_email", $email, time() + (86400 * 30), "/");
            }

            header("Location: ../HTML/main.php");
            exit();
        } else {
            echo "<h3>Incorrect password!</h3><a href='login.html'>Go Back</a>";
        }
    } else {
        echo "<h3>User not found. Please register first!</h3><a href='register.html'>Register</a>";
    }

    $stmt->close();
    $conn->close();
} else {
    echo "Invalid Request!";
}
?>
