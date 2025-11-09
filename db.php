<?php
// DB connection settings - update if your DB name / credentials are different
$host = "localhost";
$dbname = "users"; // <-- Assumption: your existing database is named 'users'
$username = "root";
$password = "";

// create connection
$conn = new mysqli($host, $username, $password, $dbname);

// check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// optional: set charset
$conn->set_charset("utf8mb4");
