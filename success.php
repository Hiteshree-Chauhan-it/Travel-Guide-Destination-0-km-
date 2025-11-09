<?php
// Get data from URL parameters
$name = isset($_GET['name']) ? htmlspecialchars($_GET['name']) : '';
$email = isset($_GET['email']) ? htmlspecialchars($_GET['email']) : '';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Successful</title>
    <link rel="stylesheet" href="register.css">
</head>
<body>
    <div class="login">
        <div class="right">
            <h1>Registration Successful!</h1>
            <hr><br>
            <p>Thank you <b><?php echo $name; ?></b> for registering.</p>
            <p>Your registered email is: <b><?php echo $email; ?></b></p>
            <br>
            <button onclick="location.href='login.html'">Go to Login</button>
        </div>
        <div class="left"></div>
    </div>
</body>
</html>
