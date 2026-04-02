<?php
session_start();
require 'db.php';

if (!isset($_SESSION['user_id'])) { header("Location: ../index.php"); exit(); }

$group_id = (int)($_GET['id'] ?? 0);
$user_id  = $_SESSION['user_id'];

$check = mysqli_fetch_assoc(mysqli_query($conn,
    "SELECT id FROM study_groups WHERE id='$group_id' AND creator_id='$user_id'"
));

if ($check) {
    mysqli_query($conn, "DELETE FROM messages      WHERE group_id='$group_id'");
    mysqli_query($conn, "DELETE FROM group_subjects WHERE group_id='$group_id'");
    mysqli_query($conn, "DELETE FROM group_members  WHERE group_id='$group_id'");
    mysqli_query($conn, "DELETE FROM study_groups   WHERE id='$group_id'");
    $_SESSION['success'] = "Group deleted.";
} else {
    $_SESSION['error'] = "Permission denied.";
}
header("Location: ../dashboard.php"); exit();
?>
