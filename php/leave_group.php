<?php
session_start();
require 'db.php';

if (!isset($_SESSION['user_id'])) { header("Location: ../index.php"); exit(); }

$group_id = (int)($_GET['id'] ?? 0);
$user_id  = $_SESSION['user_id'];

$g = mysqli_fetch_assoc(mysqli_query($conn, "SELECT creator_id FROM study_groups WHERE id='$group_id'"));
if ($g && $g['creator_id'] != $user_id) {
    mysqli_query($conn, "DELETE FROM group_members WHERE group_id='$group_id' AND user_id='$user_id'");
    $_SESSION['success'] = "You have left the group.";
} else {
    $_SESSION['error'] = "Creators cannot leave. Delete the group instead.";
}
header("Location: ../dashboard.php"); exit();
?>
