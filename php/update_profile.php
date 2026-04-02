<?php
session_start();
require 'db.php';
require 'subjects.php';

if (!isset($_SESSION['user_id'])) { header("Location: ../index.php"); exit(); }

$user_id  = $_SESSION['user_id'];
$name     = trim($_POST['name'] ?? '');
$bio      = trim($_POST['bio']  ?? '');
$selected = $_POST['subjects']  ?? [];

if (empty($name)) {
    $_SESSION['error'] = "Name cannot be empty.";
    header("Location: ../profile.php"); exit();
}

if (count($selected) < 3) {
    $_SESSION['error'] = "Please select at least 3 subjects.";
    header("Location: ../profile.php"); exit();
}

foreach ($selected as $s) {
    if (!in_array($s, $SUBJECTS_FLAT)) {
        $_SESSION['error'] = "Invalid subject selected.";
        header("Location: ../profile.php"); exit();
    }
}

$name_safe = mysqli_real_escape_string($conn, $name);
$bio_safe  = mysqli_real_escape_string($conn, $bio);
mysqli_query($conn, "UPDATE users SET name='$name_safe', bio='$bio_safe' WHERE id='$user_id'");

// Replace subjects
mysqli_query($conn, "DELETE FROM user_subjects WHERE user_id='$user_id'");
foreach ($selected as $subj) {
    $subj_safe = mysqli_real_escape_string($conn, $subj);
    mysqli_query($conn, "INSERT INTO user_subjects (user_id, subject) VALUES ('$user_id', '$subj_safe')");
}

$_SESSION['user_name'] = $name;
$_SESSION['success']   = "Profile updated!";
header("Location: ../profile.php"); exit();
?>
