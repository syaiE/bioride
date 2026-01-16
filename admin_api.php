<?php
error_reporting(0);
ini_set('display_errors', 0);

session_start();
header('Content-Type: application/json');
require_once 'conn.php';

if (!isset($_SESSION['admin_id'])) {
    echo json_encode(['status' => 'error', 'message' => 'Unauthorized']);
    exit();
}

$action = $_GET['action'] ?? '';
$users_table = 'user_account_data';
$rides_table = 'ride_requests';

switch ($action) {
    case 'get_stats':
        
        $query = "
            SELECT
                (SELECT COUNT(*) FROM $users_table WHERE user_role = 'driver') as total_drivers,
                (SELECT COUNT(*) FROM $users_table WHERE user_role != 'driver' AND user_role != 'admin') as total_customers,
                
                (SELECT COUNT(*) FROM $rides_table) as total_rides,
                (SELECT COUNT(*) FROM $rides_table WHERE status = 'completed') as completed_rides,
                (SELECT COUNT(*) FROM $rides_table WHERE status IN ('accepted', 'in_progress')) as ongoing_rides,
                (SELECT COUNT(*) FROM $rides_table WHERE status = 'cancelled') as cancelled_rides,
                (SELECT SUM(fare) FROM $rides_table WHERE status = 'completed') as total_revenue
        ";
        $result = mysqli_query($conn, $query);
        $data = mysqli_fetch_assoc($result);
        echo json_encode(['status' => 'success', 'data' => $data]);
        break;

    case 'get_pending_drivers':
        $query = "SELECT id, user_firstname, user_lastname, user_vehiclemodel, user_vehiclenum FROM $users_table WHERE user_role = 'driver' AND driver_status = 'pending' ORDER BY user_registration_date DESC LIMIT 5";
        $result = mysqli_query($conn, $query);
        $data = mysqli_fetch_all($result, MYSQLI_ASSOC);
        echo json_encode(['status' => 'success', 'data' => $data]);
        break;
        
    case 'get_ride_chart_data':
        $query = "SELECT DATE(created_at) as ride_date, COUNT(*) as ride_count FROM $rides_table WHERE created_at >= CURDATE() - INTERVAL 7 DAY GROUP BY ride_date ORDER BY ride_date ASC";
        $result = mysqli_query($conn, $query);
        $data = mysqli_fetch_all($result, MYSQLI_ASSOC);
        echo json_encode(['status' => 'success', 'data' => $data]);
        break;
    
    
    case 'get_driver_chart_data':
        $query = "SELECT driver_status, COUNT(*) as count FROM $users_table WHERE user_role = 'driver' GROUP BY driver_status";
        $result = mysqli_query($conn, $query);
        $data = mysqli_fetch_all($result, MYSQLI_ASSOC);
        echo json_encode(['status' => 'success', 'data' => $data]);
        break;

    case 'approve_driver':
        $post_data = json_decode(file_get_contents('php://input'), true);
        $driver_id = $post_data['driver_id']; 
        $query = "UPDATE $users_table SET driver_status = 'approved' WHERE id = ?";
        $stmt = $conn->prepare($query);
        $stmt->bind_param('i', $driver_id);
        if ($stmt->execute()) {
            echo json_encode(['status' => 'success', 'message' => 'Driver approved.']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Database error.']);
        }
        $stmt->close();
        break;

    default:
        echo json_encode(['status' => 'error', 'message' => 'Invalid action.']);
}
?>