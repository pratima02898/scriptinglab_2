<?php
// dashboard.php
session_start();
if (!isset($_SESSION['loggedin'])) {
    header("Location: login.php");
    exit;
}
echo "Welcome, " . htmlspecialchars($_SESSION['username']) . "!";
echo " <a href='logout.php'>Logout</a>";