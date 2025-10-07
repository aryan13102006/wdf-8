<?php
require_once 'db_connect.php';

// Data from a form (example)
$eventId = 1; // The ID of the event to update
$newName = "Annual Tech & Innovation Summit";
$newDate = "2025-10-20";

// Prepare the SQL statement
$stmt = $conn->prepare("UPDATE events SET event_name = ?, event_date = ? WHERE id = ?");

// Check if the statement was prepared successfully
if ($stmt === false) {
    die("Error preparing statement: " . $conn->error);
}

// Bind parameters: 's' for string, 's' for string, 'i' for integer
$stmt->bind_param("ssi", $newName, $newDate, $eventId);

// Execute the statement and check for errors
if ($stmt->execute()) {
    // Check if any row was actually updated
    if ($stmt->affected_rows > 0) {
        echo "Event updated successfully!";
    } else {
        echo "No event found with that ID or data is the same.";
    }
} else {
    echo "Error executing statement: " . $stmt->error;
}

// Close the statement and connection
$stmt->close();
$conn->close();
?>