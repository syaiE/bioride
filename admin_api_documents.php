<?php
error_reporting(0);
ini_set('display_errors', 0);

session_start(); 
header('Content-Type: application/json');
require_once 'conn.php';
require_once 'admin_security_functions.php';

$action = $_GET['action'] ?? '';

switch ($action) {
    case 'get_documents':
        // For read-only actions, a basic session check is enough.
        if (!isset($_SESSION['admin_id'])) {
            echo json_encode(['status' => 'error', 'message' => 'Unauthorized']);
            exit();
        }
        getDocuments($conn, $_GET['status'] ?? 'pending');
        break;

    case 'update_document_status':
        validate_csrf_and_session(); 
        
        $data = json_decode(file_get_contents('php://input'), true);
        updateDocumentStatus($conn, $data['doc_id'], $data['new_status']);
        break;
        
    default:
        echo json_encode(['status' => 'error', 'message' => 'Invalid action specified.']);
}

function getDocuments($conn, $status) {
    $sql = "SELECT d.doc_id, d.document_type, d.file_path, d.upload_date, u.id as driver_id, u.user_firstname, u.user_lastname
            FROM driver_documents d
            JOIN user_account_data u ON d.driver_id = u.id
            WHERE d.verification_status = ?
            ORDER BY d.upload_date DESC";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $status);
    $stmt->execute();
    $result = $stmt->get_result();
    $documents = $result->fetch_all(MYSQLI_ASSOC);

    echo json_encode(['status' => 'success', 'data' => $documents]);
}

function updateDocumentStatus($conn, $doc_id, $new_status) {
    $stmt = $conn->prepare("UPDATE driver_documents SET verification_status = ? WHERE doc_id = ?");
    $stmt->bind_param("si", $new_status, $doc_id);

    if ($stmt->execute()) {
        log_admin_action($conn, "Updated document (ID: $doc_id) status to '$new_status'");
        echo json_encode(['status' => 'success']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Database update failed.']);
    }
}
?>