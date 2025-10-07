<?php
// --- Database Credentials ---
$servername = "localhost"; // Or your DB host
$username = "root";        // Your DB username
$password = "";            // Your DB password
$dbname = "event_portal";  // Your DB name

// --- Create Connection ---
$conn = new mysqli($servername, $username, $password, $dbname);

// --- Check Connection ---
if ($conn->connect_error) {
    // Stop execution and display an error message
    die("Connection failed: " . $conn->connect_error);
}

// Optional: Set charset to utf8mb4 for full Unicode support
$conn->set_charset("utf8mb4");

?>