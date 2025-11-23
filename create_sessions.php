<?php
$conn = new mysqli('localhost', 'root', '', 'wcpu_silang');
if ($conn->connect_error) {
    die('Connection failed: ' . $conn->connect_error);
}

$sql = "CREATE TABLE IF NOT EXISTS sessions (
    id varchar(255) not null primary key,
    user_id bigint unsigned null,
    ip_address varchar(45) null,
    user_agent text null,
    payload longtext not null,
    last_activity int not null,
    created_at timestamp null,
    updated_at timestamp null,
    index sessions_user_id_index (user_id),
    index sessions_last_activity_index (last_activity)
) engine=InnoDB default charset=utf8mb4 collate=utf8mb4_unicode_ci;";

if ($conn->query($sql)) {
    echo "Sessions table created successfully!\n";
} else {
    echo "Error: " . $conn->error . "\n";
}

// Also create users table if not exists
$users_sql = "CREATE TABLE IF NOT EXISTS users (
    id bigint unsigned primary key auto_increment,
    name varchar(255) not null,
    email varchar(255) not null unique,
    email_verified_at timestamp null,
    password varchar(255) not null,
    remember_token varchar(100) null,
    created_at timestamp null,
    updated_at timestamp null
) engine=InnoDB default charset=utf8mb4 collate=utf8mb4_unicode_ci;";

if ($conn->query($users_sql)) {
    echo "Users table verified/created!\n";
} else {
    echo "Users table error: " . $conn->error . "\n";
}

$conn->close();
?>
