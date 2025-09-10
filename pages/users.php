<?php
session_start();
if (!isset($_SESSION["user_id"]) || $_SESSION["role"] !== "user") {
    header("Location: login.php");
    exit;
}
?>
<h2>User Dashboard</h2>
<p>Welcome, <?php echo $_SESSION["name"]; ?>!</p>
<a href="logout.php">Logout</a>
