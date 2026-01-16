<?php
session_start();
include 'conn.php';

// Check if driver is logged in
if (!isset($_SESSION['driver_id'])) {
    echo json_encode(['success' => false, 'message' => 'Not authenticated']);
    exit();
}

$driver_id = $_SESSION['driver_id'];

// Get driver's current status
$status_sql = "SELECT online_status FROM drivers WHERE id = $driver_id";
$status_result = mysqli_query($conn, $status_sql);
$driver_status = mysqli_fetch_assoc($status_result)['online_status'];

// Get active ride requests
$requests_sql = "SELECT r.*, u.fullname as customer_name, u.phone as customer_phone 
                FROM ride_requests r 
                JOIN users u ON r.user_id = u.id 
                WHERE r.status = 'pending' 
                AND r.driver_id IS NULL 
                ORDER BY r.created_at DESC";
$requests_result = mysqli_query($conn, $requests_sql);

$rides = [];
while ($ride = mysqli_fetch_assoc($requests_result)) {
    $rides[] = [
        'id' => $ride['id'],
        'customer_name' => $ride['customer_name'],
        'customer_phone' => $ride['customer_phone'],
        'pickup_location' => $ride['pickup_location'],
        'destination' => $ride['destination'],
        'created_at' => $ride['created_at']
    ];
}

echo json_encode([
    'success' => true,
    'rides' => $rides,
    'driver_status' => $driver_status
]); 