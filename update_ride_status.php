<?php
session_start();
include 'conn.php';

if (!isset($_SESSION['driver_id']) || !isset($_POST['ride_id']) || !isset($_POST['status'])) {
    header("Location: driver_dashboard.php");
    exit();
}

$driver_id = $_SESSION['driver_id'];
$ride_id = $_POST['ride_id'];
$new_status = $_POST['status'];

// Validate status
$valid_statuses = ['in_progress', 'completed'];
if (!in_array($new_status, $valid_statuses)) {
    $_SESSION['error'] = "Invalid status update.";
    header("Location: driver_dashboard.php");
    exit();
}

// Check if ride belongs to this driver
$check_sql = "SELECT * FROM ride_requests WHERE id = $ride_id AND driver_id = $driver_id";
$check_result = mysqli_query($conn, $check_sql);

if (mysqli_num_rows($check_result) == 0) {
    $_SESSION['error'] = "Invalid ride request.";
    header("Location: driver_dashboard.php");
    exit();
}

$ride = mysqli_fetch_assoc($check_result);

// Validate status transition
if ($new_status == 'in_progress' && $ride['status'] != 'accepted') {
    $_SESSION['error'] = "Can only start accepted rides.";
    header("Location: driver_dashboard.php");
    exit();
} elseif ($new_status == 'completed' && $ride['status'] != 'in_progress') {
    $_SESSION['error'] = "Can only complete rides in progress.";
    header("Location: driver_dashboard.php");
    exit();
}

// Update ride status
$update_sql = "UPDATE ride_requests SET status = '$new_status'";
if ($new_status == 'in_progress') {
    $update_sql .= ", started_at = NOW()";
} elseif ($new_status == 'completed') {
    $update_sql .= ", completed_at = NOW()";
}
$update_sql .= " WHERE id = $ride_id";

if (mysqli_query($conn, $update_sql)) {
    $_SESSION['success'] = "Ride status updated successfully!";
} else {
    $_SESSION['error'] = "Error updating ride status: " . mysqli_error($conn);
}

header("Location: driver_dashboard.php");
exit(); 