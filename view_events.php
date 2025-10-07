<?php
require_once 'db_connect.php';

$sql = "SELECT id, event_name, event_date FROM events ORDER BY event_date DESC";
$result = $conn->query($sql);

// Check if the query returned any rows
if ($result->num_rows > 0) {
    echo "<h1>Upcoming Events</h1>";
    echo "<ul>";
    // Loop through each row of the result
    while($row = $result->fetch_assoc()) {
        echo "<li>#" . $row["id"]. " - " . $row["event_name"]. " on " . $row["event_date"]. "</li>";
    }
    echo "</ul>";
} else {
    echo "No events found.";
}

// Close the connection
$conn->close();
?>