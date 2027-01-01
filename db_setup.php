<?php
$servername = "localhost";
$username = "root";
$password = "";

// Create connection
$conn = new mysqli($servername, $username, $password);

// Check connection
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

// Create database
$sql = "CREATE DATABASE IF NOT EXISTS knix_db";
if ($conn->query($sql) === TRUE) {
  echo "Database created successfully\n";
} else {
  echo "Error creating database: " . $conn->error . "\n";
}

$conn->select_db("knix_db");

// Create users table
$sql = "CREATE TABLE IF NOT EXISTS users (
  id INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(30) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  reg_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
)";

if ($conn->query($sql) === TRUE) {
  echo "Table users created successfully\n";
} else {
  echo "Error creating table users: " . $conn->error . "\n";
}

// Drop applicants table if exists
$conn->query("DROP TABLE IF EXISTS applicants");

// Create applicants table
$sql = "CREATE TABLE IF NOT EXISTS applicants (
  id INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(50) NOT NULL,
  email VARCHAR(50) NOT NULL,
  phone VARCHAR(20) NOT NULL,
  company VARCHAR(100),
  position VARCHAR(100) NOT NULL,
  budget VARCHAR(50),
  deadline DATE,
  experience TEXT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

if ($conn->query($sql) === TRUE) {
  echo "Table applicants created successfully\n";
} else {
  echo "Error creating table applicants: " . $conn->error . "\n";
}

// Insert a default user (admin / admin123)
$admin_user = 'admin';
$admin_pass = password_hash('admin123', PASSWORD_DEFAULT);

$stmt = $conn->prepare("INSERT IGNORE INTO users (username, password) VALUES (?, ?)");
$stmt->bind_param("ss", $admin_user, $admin_pass);
if ($stmt->execute()) {
    echo "Default admin user created\n";
} else {
    echo "Error inserting admin: " . $stmt->error . "\n";
}

$conn->close();
?>
