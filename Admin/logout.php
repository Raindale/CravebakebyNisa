<?php
session_start();

// Destroy the session to log the user out
session_destroy();

// Clear all session variables
session_unset();

// Set cache control headers to prevent caching
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");

// Redirect to the login page
header("Location: admin_login.php");
die();
?>
