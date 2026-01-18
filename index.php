<?php
/**
 * Scholarship Portal - Main Entry Point
 * 
 * This file handles the initial request to the application.
 * Users are redirected based on their authentication status.
 */

include 'config.php';

// If user is logged in, redirect to scholarships
if (isset($_SESSION['user_id'])) {
    header("Location: scholarships.php");
    exit();
}

// Otherwise, redirect to login
header("Location: login.php");
exit();
?>
