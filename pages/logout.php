<?php
session_start();
require "db.php";

if (isset($_SESSION["user_id"])) {
    $user_id = $_SESSION["user_id"];

    // update logout_time for latest session of this user
    $stmt = $conn->prepare("
        UPDATE user_sessions 
        SET logout_time = NOW() 
        WHERE user_id = ? 
        ORDER BY id DESC 
        LIMIT 1
    ");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
}

session_unset();
session_destroy();

header("Location: login.php");
exit;
