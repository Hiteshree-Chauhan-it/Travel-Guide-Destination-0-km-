<?php
// Only process POST requests
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Sanitize inputs
    $name = htmlspecialchars(trim($_POST['name']));
    $email = htmlspecialchars(trim($_POST['email']));
    $password = htmlspecialchars(trim($_POST['password']));
    $confirm = htmlspecialchars(trim($_POST['confirm']));

    // Basic validation
    $errors = [];

    if (empty($name)) {
        $errors[] = "Full Name is required.";
    }
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Valid email is required.";
    }
    if (empty($password)) {
        $errors[] = "Password is required.";
    }
    if ($password !== $confirm) {
        $errors[] = "Passwords do not match.";
    }

    // If there are errors, display them
    if (!empty($errors)) {
        echo "<h2>Registration Failed!</h2>";
        echo "<ul>";
        foreach ($errors as $error) {
            echo "<li style='color:red;'>$error</li>";
        }
        echo "</ul>";
        echo "<a href='register.html'>Go back to Register</a>";
        exit();
    }

    // If all validations pass, redirect to success page with data
    // Using GET for simplicity (since we are not storing in DB or file)
    $query = http_build_query([
        'name' => $name,
        'email' => $email
    ]);

    header("Location: success.php?$query");
    exit();
} else {
    echo "<h2>Invalid Request</h2>";
    echo "<a href='register.html'>Go back to Register</a>";
}
?>
