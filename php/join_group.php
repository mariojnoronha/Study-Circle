<?php
session_start();
require 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../index.php"); exit();
}

$group_id = (int)($_GET['id'] ?? 0);
$user_id  = $_SESSION['user_id'];

if ($group_id === 0) {
    header("Location: ../dashboard.php"); exit();
}

// Check already a member
$already = mysqli_query($conn,
    "SELECT id FROM group_members WHERE group_id='$group_id' AND user_id='$user_id'"
);
if (mysqli_num_rows($already) > 0) {
    header("Location: ../group.php?id=$group_id"); exit();
}

// Enforce 35-member cap
$count_res = mysqli_fetch_assoc(mysqli_query($conn,
    "SELECT COUNT(*) AS cnt FROM group_members WHERE group_id='$group_id'"
));
if ((int)$count_res['cnt'] >= 35) {
    $_SESSION['error'] = "This group is full (maximum 35 members).";
    header("Location: ../group.php?id=$group_id"); exit();
}

mysqli_query($conn,
    "INSERT INTO group_members (group_id, user_id) VALUES ('$group_id', '$user_id')"
);
header("Location: ../group.php?id=$group_id"); exit();
?>
