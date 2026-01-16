<?php
error_reporting(0);
ini_set('display_errors', 0);

session_start();
header('Content-Type: application/json');

// --- Reusable Security Functions ---
function validate_csrf_and_session() {
    if (!isset($_SESSION['admin_id'])) {
        echo json_encode(['status' => 'error', 'message' => 'Unauthorized: No active session.']);
        exit();
    }
    
    $request_headers = getallheaders();
    $csrf_token_header = $request_headers['X-CSRF-TOKEN'] ?? '';

    if (empty($csrf_token_header) || !hash_equals($_SESSION['csrf_token'], $csrf_token_header)) {
        echo json_encode(['status' => 'error', 'message' => 'Invalid security token. Please refresh the page.']);
        exit();
    }
}

function log_admin_action($conn, $action, $target_id = null, $details = '') {
    $admin_id = $_SESSION['admin_id'];
    $ip_address = $_SERVER['REMOTE_ADDR'];
    
    $stmt = $conn->prepare("INSERT INTO admin_logs (admin_id, action, target_id, details, ip_address) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("isiss", $admin_id, $action, $target_id, $details, $ip_address);
    $stmt->execute();
}

require_once 'conn.php';
$users_table = 'user_account_data';

$action = $_GET['action'] ?? '';

// --- API Action Router ---
switch ($action) {
    case 'get_drivers':
        if (!isset($_SESSION['admin_id'])) { exit(); } // Basic session check is still good
        getDrivers($conn, $users_table, $_GET['status'] ?? 'pending', $_GET['search'] ?? '');
        break;

    case 'update_driver_status':
        validate_csrf_and_session(); 
        $data = json_decode(file_get_contents('php://input'), true);
        updateDriverStatus($conn, $users_table, $data['driver_id'], $data['new_status']);
        break;

    case 'delete_driver':
        validate_csrf_and_session(); 
        $data = json_decode(file_get_contents('php://input'), true);
        deleteDriver($conn, $users_table, $data['driver_id']);
        break;

    default:
        echo json_encode(['status' => 'error', 'message' => 'Invalid action.']);
}


// --- API Functions ---
function updateDriverStatus($conn, $table, $driver_id, $new_status) {
    $stmt = $conn->prepare("UPDATE $table SET driver_status = ? WHERE id = ?");
    $stmt->bind_param("si", $new_status, $driver_id);
    
    if ($stmt->execute()) {
        log_admin_action($conn, "Updated driver status to '$new_status'", $driver_id);
        echo json_encode(['status' => 'success', 'message' => "Driver status updated."]);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Database update failed.']);
    }
}

function deleteDriver($conn, $table, $driver_id) {
    // First, log the driver's info before deleting for audit purposes
    $info_stmt = $conn->prepare("SELECT user_email, user_firstname, user_lastname FROM $table WHERE id = ?");
    $info_stmt->bind_param("i", $driver_id);
    $info_stmt->execute();
    $driver_info = $info_stmt->get_result()->fetch_assoc();
    $details = "Deleted driver: " . $driver_info['user_firstname'] . " " . $driver_info['user_lastname'] . " (" . $driver_info['user_email'] . ")";

    $stmt = $conn->prepare("DELETE FROM $table WHERE id = ? AND user_role = 'driver'");
    $stmt->bind_param("i", $driver_id);
    if ($stmt->execute()) {
        log_admin_action($conn, "Deleted driver", $driver_id, $details);
        echo json_encode(['status' => 'success', 'message' => "Driver deleted."]);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Database delete failed.']);
    }
}

// getDrivers function remains the same as before
function getDrivers($conn, $table, $status, $searchTerm) {
    $allowed_statuses = ['pending', 'approved', 'rejected'];
    if (!in_array($status, $allowed_statuses)) $status = 'pending';
    $sql = "SELECT id, user_firstname, user_lastname, user_email, user_phone, user_vehiclemodel, user_vehiclenum, user_registration_date FROM $table WHERE user_role = 'driver' AND driver_status = ?";
    $params = [$status];
    if (!empty($searchTerm)) {
        $sql .= " AND (user_firstname LIKE ? OR user_lastname LIKE ? OR user_email LIKE ? OR user_phone LIKE ?)";
        $likeTerm = "%" . $searchTerm . "%";
        array_push($params, $likeTerm, $likeTerm, $likeTerm, $likeTerm);
    }
    $sql .= " ORDER BY user_registration_date DESC";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param(str_repeat('s', count($params)), ...$params);
    $stmt->execute();
    $result = $stmt->get_result();
    $drivers = $result->fetch_all(MYSQLI_ASSOC);
    echo json_encode(['status' => 'success', 'data' => $drivers]);
}

?>