<?php
error_reporting(0);
ini_set('display_errors', 0);
session_start();
header('Content-Type: application/json');

require_once 'conn.php';
require_once 'admin_security_functions.php';

$action = $_GET['action'] ?? '';

switch ($action) {
    case 'get_rides':
        if (!isset($_SESSION['admin_id'])) { exit(json_encode(['status'=>'error', 'message'=>'Unauthorized'])); }
        getRides($conn, $_GET['status'] ?? 'all', $_GET['search'] ?? '', $_GET['start_date'] ?? '', $_GET['end_date'] ?? '');
        break;

    case 'cancel_ride':
    case 'delete_ride':
    case 'update_ride':
        validate_csrf_and_session();
        $data = json_decode(file_get_contents('php://input'), true);
        
        if ($action === 'cancel_ride') {
            updateRideStatus($conn, $data['ride_id'], 'cancelled');
        } elseif ($action === 'delete_ride') {
            deleteRide($conn, $data['ride_id']);
        } elseif ($action === 'update_ride') {
            updateRideDetails($conn, $data);
        }
        break;

    default:
        echo json_encode(['status' => 'error', 'message' => 'Invalid action.']);
}

function updateRideStatus($conn, $ride_id, $new_status) {
    $stmt = $conn->prepare("UPDATE ride_requests SET status = ? WHERE id = ?");
    $stmt->bind_param("si", $new_status, $ride_id);
    if ($stmt->execute()) {
        log_admin_action($conn, "Updated ride #$ride_id status to '$new_status'");
        echo json_encode(['status' => 'success']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'DB error.']);
    }
}

function deleteRide($conn, $ride_id) {
    $stmt = $conn->prepare("DELETE FROM ride_requests WHERE id = ?");
    $stmt->bind_param("i", $ride_id);
    if ($stmt->execute()) {
        log_admin_action($conn, "Deleted ride", $ride_id);
        echo json_encode(['status' => 'success']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'DB error.']);
    }
}

function updateRideDetails($conn, $data) {
    $stmt = $conn->prepare("UPDATE ride_requests SET fare = ?, status = ? WHERE id = ?");
    $stmt->bind_param("dsi", $data['fare'], $data['status'], $data['ride_id']);
    if ($stmt->execute()) {
        log_admin_action($conn, "Edited ride details", $data['ride_id']);
        echo json_encode(['status' => 'success']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'DB error.']);
    }
}

function getRides($conn, $status, $searchTerm, $startDate, $endDate) {
        $sql = "SELECT 
        r.id as ride_id, 
        r.pickup_location, 
        r.dropoff_location, 
        r.fare, 
        r.status, 
        r.created_at,
        c.user_firstname as customer_firstname, 
        c.user_lastname as customer_lastname,
        d.user_firstname as driver_firstname, 
        d.user_lastname as driver_lastname
    FROM ride_requests r
    JOIN user_account_data c ON r.user_id = c.id
    LEFT JOIN user_account_data d ON r.driver_id = d.id
    WHERE 1=1";

$params = [];
$types = '';

if ($status !== 'all') {
    $sql .= " AND r.status = ?";
    $params[] = $status;
    $types .= 's';
}

// Filter by date range
if (!empty($startDate) && !empty($endDate)) {
    $sql .= " AND DATE(r.created_at) BETWEEN ? AND ?";
    $params[] = $startDate;
    $params[] = $endDate;
    $types .= 'ss';
}

// Filter by search term for customer or driver name
if (!empty($searchTerm)) {
    $sql .= " AND (CONCAT(c.user_firstname, ' ', c.user_lastname) LIKE ? OR CONCAT(d.user_firstname, ' ', d.user_lastname) LIKE ?)";
    $likeTerm = "%" . $searchTerm . "%";
    $params[] = $likeTerm;
    $params[] = $likeTerm;
    $types .= 'ss';
}

$sql .= " ORDER BY r.created_at DESC LIMIT 200"; // Added a LIMIT to prevent fetching too much data

$stmt = $conn->prepare($sql);

// This check is crucial for debugging. If the query fails to prepare, it will tell us why.
if ($stmt === false) {
    die(json_encode(['status' => 'error', 'message' => 'Query failed: ' . $conn->error]));
}

if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}

$stmt->execute();
$result = $stmt->get_result();
$rides = $result->fetch_all(MYSQLI_ASSOC);

// If we get here, the query was successful.
echo json_encode(['status' => 'success', 'data' => $rides]);
}
?>