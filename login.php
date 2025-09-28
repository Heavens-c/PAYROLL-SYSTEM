<?php
session_start();
include('admin/connection.php'); // This should set up $pdo
include('sanitise.php'); // Keep this for input cleaning

$username = sanitise($_POST['username']);
$password = sanitise($_POST['password']);

// Prepare the SQL query using placeholders to prevent SQL injection
$stmt = $pdo->prepare("SELECT * FROM admin WHERE username = :username AND password = :password");
$stmt->execute([
    ':username' => $username,
    ':password' => $password
]);

// Check if a user matched
if ($stmt->rowCount() === 1) {
    $_SESSION['username'] = $username;
    header('Location: admin/index.php');
    exit;
} else {
    echo "Invalid username or password.";
}
?>
