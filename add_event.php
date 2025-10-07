<?php
require_once 'db_connect.php';

// Data from a form (example)
$eventName = "Annual Tech Conference";
$eventDate = "2025-10-15";
$description = "A conference about the future of technology.";

// Prepare the SQL statement to prevent SQL injection
$stmt = $conn->prepare("INSERT INTO events (event_name, event_date, description) VALUES (?, ?, ?)");

// Check if the statement was prepared successfully
if ($stmt === false) {
    die("Error preparing statement: " . $conn->error);
}

// Bind parameters: 's' for string, 's' for string, 's' for string
$stmt->bind_param("sss", $eventName, $eventDate, $description);

// Execute the statement and check for errors
if ($stmt->execute()) {
    echo "New event created successfully!";
} else {
    echo "Error executing statement: " . $stmt->error;
}

// Close the statement and connection
$stmt->close();
$conn->close();
?>
