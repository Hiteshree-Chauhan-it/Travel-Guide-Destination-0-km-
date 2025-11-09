<?php
echo "PERSONALIZE.PHP OPENED ✅<br>";
session_start();
require 'db.php'; // connection to USERS database

// ✅ Check if user is logged in (simple and SAFE)
if (!isset($_SESSION['user_id'])) {
    echo "<h3 style='color:red;'>Please login to submit personalized trip.</h3>";
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // ✅ Collect data
    $user_id = $_SESSION['user_id'];
    $name = trim($_POST['name']);
    $phone = trim($_POST['phone']);
    $destination = trim($_POST['destination']);
    $days = intval($_POST['days']);
    
    // ✅ KEEP budget as STRING — safest
    $budget = trim($_POST['budget']);

    $interests = trim($_POST['interests']);

    // ✅ Prepare insert query
    $sql = "INSERT INTO personalized_trips 
            (user_id, name, phone, destination, days, budget, interests) 
            VALUES (?, ?, ?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);

    if (!$stmt) {
        die("Prepare failed: " . $conn->error);
    }

    // ✅ Correct binding types: 
    // i = int, s = string
    $stmt->bind_param("isssiss", 
        $user_id,
        $name,
        $phone,
        $destination,
        $days,
        $budget,
        $interests
    );

    // ✅ Execute & Check Result
    if ($stmt->execute()) {
        echo "
            <h2 style='color: green;'>✅ Personalized Trip Submitted Successfully!</h2>
            <a href='main.php' 
               style='padding:10px 20px; background:#008CBA; color:white; text-decoration:none;'>
               Back to Dashboard
            </a>
        ";
        exit();
    } else {
        echo "<h3 style='color:red;'>Error: " . $stmt->error . "</h3>";
    }

    $stmt->close();
}
?>

