<?php include 'session_check.php'; ?>
<?php include 'db.php'; ?>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $contact = $_POST['contact'];
    $date = $_POST['date'];
    $people = $_POST['people'];

    $stmt = $conn->prepare("INSERT INTO kerala_bookings(user_id, name, contact, trip_date, people) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("isssi", $_SESSION['user_id'], $name, $contact, $date, $people);
    $stmt->execute();
    $stmt->close();

    echo "<h3>Booking confirmed!</h3><a href='main.php'>Back to Dashboard</a>";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Kerala Trip</title>
</head>
<body>
    <h2>10 Days Kerala Trip</h2>
    <p>Trip description and available dates...</p>

    <form method="POST" action="">
        Your Name: <input type="text" name="name" required><br>
        Your Contact Number: <input type="text" name="contact" required><br>
        Date Chosen: <input type="date" name="date" required><br>
        Number of People: <input type="number" name="people" required><br>
        <input type="submit" value="Book Trip">
    </form>
</body>
</html>
