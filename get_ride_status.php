<?php
session_start();
require_once 'conn.php';

// Set header to return JSON
header('Content-Type: application/json');

// Ensure user is logged in
if (!isset($_SESSION['user_id'])) {
    // Return an error or empty object and stop
    echo json_encode(null); 
    exit();
}

$user_id = $_SESSION['user_id'];
$active_ride = null;

$stmt = $conn->prepare(
    "SELECT r.*, d.user_firstname AS driver_firstname, d.user_lastname AS driver_lastname, d.user_vehiclemodel, d.user_vehiclenum 
     FROM ride_requests r
     LEFT JOIN user_account_data d ON r.driver_id = d.id
     WHERE r.user_id = ? AND r.status IN ('accepted', 'in_progress')"
);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $active_ride = $result->fetch_assoc();
}
$stmt->close();
$conn->close();

// Echo the result as a JSON string. It will be null if no ride is found.
echo json_encode($active_ride);
?>