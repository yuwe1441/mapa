<?php
$conn = new mysqli('localhost', 'root', '', 'wcpu_silang');
if ($conn->connect_error) {
    die('Connection failed: ' . $conn->connect_error);
}

// Get table structure
echo "=== USERS TABLE STRUCTURE ===\n";
$result = $conn->query("DESCRIBE users;");
while ($row = $result->fetch_assoc()) {
    echo $row['Field'] . " - " . $row['Type'] . "\n";
}

echo "\n=== CHECKING FOR USERS ===\n";
$result = $conn->query("SELECT * FROM users LIMIT 5;");
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        print_r($row);
    }
} else {
    echo "No users found in database.\n";
}

$conn->close();
?>
