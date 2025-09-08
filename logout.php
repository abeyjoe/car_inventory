<?php
require_once __DIR__ . '/includes/functions.php';

// Destroy session
session_destroy();

// Redirect to login page
header("Location: login.php");
exit();
?>