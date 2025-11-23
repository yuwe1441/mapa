<?php
$conn = new mysqli('localhost', 'root', '', 'wcpu_silang');
if ($conn->connect_error) {
    die('Connection failed: ' . $conn->connect_error);
}

// Check if testofficer user exists
$result = $conn->query("SELECT * FROM users WHERE email='testofficer' OR name='testofficer' LIMIT 1;");
if ($result && $result->num_rows > 0) {
    $user = $result->fetch_assoc();
    echo "User found:\n";
    echo "ID: " . $user['id'] . "\n";
    echo "Name: " . $user['name'] . "\n";
    echo "Email: " . $user['email'] . "\n";
} else {
    echo "User 'testofficer' not found. Need to create it.\n";
    
    // Create the user with hashed password
    $password = password_hash('Test@123', PASSWORD_BCRYPT);
    $insert = $conn->prepare("INSERT INTO users (name, email, password, created_at, updated_at) VALUES (?, ?, ?, NOW(), NOW())");
    $insert->bind_param("sss", $name, $email, $password);
    $name = "testofficer";
    $email = "testofficer@wcpu.local";
    
    if ($insert->execute()) {
        echo "User 'testofficer' created successfully!\n";
        echo "Email: testofficer@wcpu.local\n";
        echo "Password: Test@123\n";
    } else {
        echo "Error creating user: " . $conn->error . "\n";
    }
}

$conn->close();
?>
