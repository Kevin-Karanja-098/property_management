<?php
session_start();

// Clear all session data
$_SESSION = [];

// Destroy the session completely
session_destroy();

// Redirect to login page (or homepage)
header("Location: login.php");
exit;
