<?php
session_start();
require_once __DIR__ . '/conn.php';

// Check if a user is logged in and has the 'driver' role.
if (!isset($_SESSION['driver_id']) || $_SESSION['user_role'] !== 'driver') {
    // If not, redirect to the main login page.
    header("Location: index.php");
    exit();
}

// Make the driver's ID available for use on any page.
$driver_id = $_SESSION['driver_id'];

// Fetch all driver information from user_account_data table
$stmt = $conn->prepare("
    SELECT user_firstname, user_lastname, user_profile_pic, user_email, 
           driver_availability, user_phone, user_idnum, user_licensenum,
           user_vehiclenum, user_vehiclemodel, driver_rating, driver_total_ratings
    FROM user_account_data 
    WHERE id = ? AND user_role = 'driver'
");
$stmt->bind_param("i", $driver_id);
$stmt->execute();
$driver_data = $stmt->get_result()->fetch_assoc();
$stmt->close();

// Set session variables
$_SESSION['driver_name'] = $driver_data['user_firstname'];
$_SESSION['driver_profile_pic'] = $driver_data['user_profile_pic'];

// Set driver variables for use in pages
$driver_name = $driver_data['user_firstname'];
$driver_profile_pic = $driver_data['user_profile_pic'];
$driver_online_status = $driver_data['driver_availability']; // This is 'online' or 'offline'

// Set complete driver details array for pages that need it
$driver_details = $driver_data;
$driver_details['id'] = $driver_id;

?>