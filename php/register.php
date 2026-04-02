<?php
session_start();
require 'db.php';
require 'subjects.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: ../register.php"); exit();
}

$name     = trim($_POST['name']     ?? '');
$email    = trim($_POST['email']    ?? '');
$password =      $_POST['password'] ?? '';
$bio      = trim($_POST['bio']      ?? '');
$selected = $_POST['subjects']      ?? [];   // array of chosen subjects

// ── Validation ──
if (empty($name) || empty($email) || empty($password)) {
    $_SESSION['error'] = "Name, email and password are required.";
    header("Location: ../register.php"); exit();
}

if (count($selected) < 3) {
    $_SESSION['error'] = "Please select at least 3 subjects.";
    header("Location: ../register.php"); exit();
}

// Validate every subject is in the allowed list
foreach ($selected as $s) {
    if (!in_array($s, $SUBJECTS_FLAT)) {
        $_SESSION['error'] = "Invalid subject selected.";
        header("Location: ../register.php"); exit();
    }
}

// Duplicate email check
$email_safe = mysqli_real_escape_string($conn, $email);
$dup = mysqli_query($conn, "SELECT id FROM users WHERE email='$email_safe'");
if (mysqli_num_rows($dup) > 0) {
    $_SESSION['error'] = "An account with this email already exists.";
    header("Location: ../register.php"); exit();
}

// Insert user
$name_safe = mysqli_real_escape_string($conn, $name);
$bio_safe  = mysqli_real_escape_string($conn, $bio);
$hashed    = password_hash($password, PASSWORD_DEFAULT);

mysqli_query($conn,
    "INSERT INTO users (name, email, password, bio)
     VALUES ('$name_safe', '$email_safe', '$hashed', '$bio_safe')"
);
$user_id = mysqli_insert_id($conn);

// Insert subjects
foreach ($selected as $subj) {
    $subj_safe = mysqli_real_escape_string($conn, $subj);
    mysqli_query($conn,
        "INSERT INTO user_subjects (user_id, subject) VALUES ('$user_id', '$subj_safe')"
    );
}

$_SESSION['user_id']   = $user_id;
$_SESSION['user_name'] = $name;
header("Location: ../dashboard.php"); exit();
?>
