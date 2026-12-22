<?php
session_start();
session_destroy(); // Expire the session
header("Location: login.php");
exit;
?>
