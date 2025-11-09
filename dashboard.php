<?php
// Start session
session_start();

// Include database connection
include 'db.php';

// Check if user is logged in via session
if (!isset($_SESSION['user_id'])) {
    // Check "Remember Me" cookie
    if (isset($_COOKIE['user_email'])) {
        $email = $_COOKIE['user_email'];
        
        // Fetch user info from DB
        $stmt = $conn->prepare("SELECT id, name FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();
        $stmt->bind_result($id, $name);
        if ($stmt->num_rows == 1) {
            $stmt->fetch();
            $_SESSION['user_id'] = $id;
            $_SESSION['user_name'] = $name;
        } else {
            // Invalid cookie, redirect to login
            header("Location: login.html");
            exit;
        }
        $stmt->close();
    } else {
        // No session and no cookie, redirect to login
        header("Location: login.html");
        exit;
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard - Travel Guide</title>
</head>
<body>
    <h2>Welcome, <?php echo htmlspecialchars($_SESSION['user_name']); ?>!</h2>
    
    <p>Choose your next action:</p>
    <ul>
        <li><a href="../personalized.html">Personalize Your Trip</a></li>
        <li><a href="../indian_trip.html">Indian Trips</a></li>
        <li><a href="logout.php">Logout</a></li>
    </ul>
</body>
</html>
