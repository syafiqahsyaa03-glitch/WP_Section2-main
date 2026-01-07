<?php
include('db.php');

$email = 'admin@test';
$newPassword = 'admin1234'; 
$newHash = password_hash($newPassword, PASSWORD_DEFAULT);

$stmt = $conn->prepare("UPDATE users SET password=? WHERE email=? AND role='admin'");
$stmt->bind_param("ss", $newHash, $email);
$stmt->execute();

echo $stmt->affected_rows ? "Admin password updated." : "No admin row updated.";
