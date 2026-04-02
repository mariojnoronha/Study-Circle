<?php
session_start();
require 'db.php';
require 'subjects.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../index.php"); exit();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: ../dashboard.php"); exit();
}

$user_id     = $_SESSION['user_id'];
$name        = trim($_POST['group_name']   ?? '');
$description = trim($_POST['description'] ?? '');
$selected    = $_POST['subjects']         ?? [];

// Validation
if (empty($name)) {
    $_SESSION['error'] = "Group name is required.";
    header("Location: ../dashboard.php"); exit();
}

if (count($selected) < 1 || count($selected) > 4) {
    $_SESSION['error'] = "Please select between 1 and 4 subjects for the group.";
    header("Location: ../dashboard.php"); exit();
}

foreach ($selected as $s) {
    if (!in_array($s, $SUBJECTS_FLAT)) {
        $_SESSION['error'] = "Invalid subject selected.";
        header("Location: ../dashboard.php"); exit();
    }
}

// Insert group
$name_safe = mysqli_real_escape_string($conn, $name);
$desc_safe = mysqli_real_escape_string($conn, $description);

mysqli_query($conn,
    "INSERT INTO study_groups (name, description, creator_id)
     VALUES ('$name_safe', '$desc_safe', '$user_id')"
);
$group_id = mysqli_insert_id($conn);

// Insert group subjects
foreach ($selected as $subj) {
    $subj_safe = mysqli_real_escape_string($conn, $subj);
    mysqli_query($conn,
        "INSERT INTO group_subjects (group_id, subject) VALUES ('$group_id', '$subj_safe')"
    );
}

// Auto-join creator
mysqli_query($conn,
    "INSERT INTO group_members (group_id, user_id) VALUES ('$group_id', '$user_id')"
);

header("Location: ../group.php?id=$group_id"); exit();
?>
