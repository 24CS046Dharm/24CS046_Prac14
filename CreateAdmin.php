<?php
include 'db.php';

$username = "AdminUser";
$email = "admin@example.com";
$password = password_hash("admin123", PASSWORD_DEFAULT); // hashed automatically
$role = "admin";
$status = "active";

$stmt = $conn->prepare("INSERT INTO users (username, email, password, role, status) VALUES (?, ?, ?, ?, ?)");
$stmt->bind_param("sssss", $username, $email, $password, $role, $status);

if ($stmt->execute()) {
    echo "✅ Admin created successfully!";
} else {
    echo "❌ Error: " . $stmt->error;
}
?>