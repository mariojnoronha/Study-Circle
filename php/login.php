<?php
session_start();
require 'db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: ../index.php"); exit();
}

$email    = trim($_POST['email']    ?? '');
$password =      $_POST['password'] ?? '';

if (empty($email) || empty($password)) {
    $_SESSION['error'] = "Please fill in all fields.";
    header("Location: ../index.php"); exit();
}

$email_safe = mysqli_real_escape_string($conn, $email);
$result = mysqli_query($conn, "SELECT * FROM users WHERE email='$email_safe'");

if ($result && mysqli_num_rows($result) === 1) {
    $user = mysqli_fetch_assoc($result);
    if (password_verify($password, $user['password'])) {
        $_SESSION['user_id']   = $user['id'];
        $_SESSION['user_name'] = $user['name'];
        header("Location: ../dashboard.php"); exit();
    }
}

$_SESSION['error'] = "Invalid email or password.";
header("Location: ../index.php"); exit();
?>
