<?php
require_once 'db_connect.php';

// SQL query to get the 5 most recently added events
$sql = "SELECT event_name, event_date FROM events ORDER BY id DESC LIMIT 5";

$result = $conn->query($sql);

echo "<h2>Latest Events</h2>";

if ($result && $result->num_rows > 0) {
    echo "<ul>";
    // Loop through the results and display them
    while($row = $result->fetch_assoc()) {
        echo "<li><strong>" . htmlspecialchars($row['event_name']) . "</strong> (" . $row['event_date'] . ")</li>";
    }
    echo "</ul>";
} else {
    echo "<p>No recent events to display.</p>";
}

// Close the connection
$conn->close();
?>