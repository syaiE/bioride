<?php
session_start();
include 'conn.php';

// Check if admin is logged in
if (!isset($_SESSION['admin_id'])) {
    echo json_encode(['success' => false, 'message' => 'Not authenticated']);
    exit();
}

// Get statistics
$stats = [
    'total_drivers' => mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM drivers"))['count'],
    'pending_drivers' => mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM drivers WHERE status = 'pending'"))['count'],
    'active_drivers' => mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM drivers WHERE status = 'approved' AND online_status = 'online'"))['count'],
    'total_rides' => mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM ride_requests"))['count'],
    'completed_rides' => mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM ride_requests WHERE status = 'completed'"))['count'],
    'total_users' => mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM users"))['count']
];

echo json_encode([
    'success' => true,
    'stats' => $stats
]); 