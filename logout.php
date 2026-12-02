<?php
// logout.php
session_start();
session_destroy();
setcookie("remembered_user", "", time() - 3600, "/"); // expire cookie
header("Location: login.php");
exit;