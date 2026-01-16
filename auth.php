<?php
session_start();
require_once __DIR__ . '/conn.php';

// Check if a user is logged in and is a passenger
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'passenger') {
    // If not, redirect to the main login page
    header("Location: index.php");
    exit();
}

// Make essential user data available as global variables
$user_id = $_SESSION['user_id'];
$user_username = $_SESSION['user_username'] ?? 'User';
$user_email = $_SESSION['user_email'] ?? '';
$user_profile_pic = $_SESSION['user_profile_pic'] ?? null;
?>