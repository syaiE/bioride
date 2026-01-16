<?php
error_reporting(0);
ini_set('display_errors', 0);

session_start();
header('Content-Type: application/json');
require_once 'conn.php';
require_once 'admin_security_functions.php'; // Our shared security functions

$action = $_GET['action'] ?? '';

switch ($action) {
    case 'get_passengers':
        // Read-only action, basic session check is sufficient
        if (!isset($_SESSION['admin_id'])) { exit(json_encode(['status'=>'error', 'message'=>'Unauthorized'])); }
        getPassengers($conn, $_GET['search'] ?? '');
        break;

    case 'update_passenger_status':
    case 'delete_passenger':
        // Data-modifying actions require full CSRF validation
        validate_csrf_and_session();
        $data = json_decode(file_get_contents('php://input'), true);
        
        if ($action === 'update_passenger_status') {
            updatePassengerStatus($conn, $data['passenger_id'], $data['new_status']);
        } elseif ($action === 'delete_passenger') {
            deletePassenger($conn, $data['passenger_id']);
        }
        break;

    default:
        echo json_encode(['status' => 'error', 'message' => 'Invalid action.']);
}

function getPassengers($conn, $searchTerm) {
    // This query fetches all users who are NOT drivers or admins.
    // It also counts the total number of rides for each passenger.
    $sql = "SELECT 
                u.id, u.user_firstname, u.user_lastname, u.user_email, u.user_phone, 
                u.user_registration_date, u.user_status,
                (SELECT COUNT(*) FROM ride_requests r WHERE r.user_id = u.id) as total_rides
            FROM user_account_data u
            WHERE u.user_role NOT IN ('driver', 'admin')";

    $params = [];
    $types = '';

    if (!empty($searchTerm)) {
        $sql .= " AND (CONCAT(u.user_firstname, ' ', u.user_lastname) LIKE ? OR u.user_email LIKE ? OR u.user_phone LIKE ?)";
        $likeTerm = "%" . $searchTerm . "%";
        $params[] = $likeTerm;
        $params[] = $likeTerm;
        $params[] = $likeTerm;
        $types .= 'sss';
    }

    $sql .= " ORDER BY u.user_registration_date DESC";

    $stmt = $conn->prepare($sql);
    if (!empty($params)) {
        $stmt->bind_param($types, ...$params);
    }
    $stmt->execute();
    $result = $stmt->get_result();
    $passengers = $result->fetch_all(MYSQLI_ASSOC);

    echo json_encode(['status' => 'success', 'data' => $passengers]);
}

function updatePassengerStatus($conn, $passenger_id, $new_status) {
    // We update the 'user_status' column. You can define what these statuses mean (e.g., 'active', 'suspended').
    $stmt = $conn->prepare("UPDATE user_account_data SET user_status = ? WHERE id = ? AND user_role NOT IN ('driver', 'admin')");
    $stmt->bind_param("si", $new_status, $passenger_id);

    if ($stmt->execute()) {
        log_admin_action($conn, "Updated passenger #$passenger_id status to '$new_status'");
        echo json_encode(['status' => 'success', 'message' => 'Passenger status updated.']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Database update failed.']);
    }
}

function deletePassenger($conn, $passenger_id) {
    // Before deleting, log the user's info for audit trail
    $info_stmt = $conn->prepare("SELECT user_email, user_firstname, user_lastname FROM user_account_data WHERE id = ?");
    $info_stmt->bind_param("i", $passenger_id);
    $info_stmt->execute();
    $info = $info_stmt->get_result()->fetch_assoc();
    $details = "Deleted passenger: {$info['user_firstname']} {$info['user_lastname']} ({$info['user_email']})";

    $stmt = $conn->prepare("DELETE FROM user_account_data WHERE id = ? AND user_role NOT IN ('driver', 'admin')");
    $stmt->bind_param("i", $passenger_id);

    if ($stmt->execute()) {
        log_admin_action($conn, "Deleted passenger", $passenger_id, $details);
        echo json_encode(['status' => 'success', 'message' => 'Passenger deleted.']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Database delete failed.']);
    }
}
?>