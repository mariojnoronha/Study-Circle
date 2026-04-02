<?php
session_start();
require 'db.php';

if (!isset($_SESSION['user_id'])) { header("Location: ../index.php"); exit(); }

$group_id = (int)($_POST['group_id'] ?? 0);
$user_id  = $_SESSION['user_id'];
$message  = trim($_POST['message'] ?? '');

if ($group_id > 0 && !empty($message)) {
    $msg_safe = mysqli_real_escape_string($conn, $message);
    mysqli_query($conn,
        "INSERT INTO messages (group_id, user_id, message) VALUES ('$group_id', '$user_id', '$msg_safe')"
    );
}
header("Location: ../group.php?id=$group_id"); exit();
?>
