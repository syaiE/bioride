<?php
error_reporting(0);
ini_set('display_errors', 0);

session_start();
header('Content-Type: application/json');
require_once 'conn.php';
require_once 'admin_security_functions.php';

if (!isset($_SESSION['admin_id'])) {
    echo json_encode(['status' => 'error', 'message' => 'Unauthorized']);
    exit();
}

$driver_id = $_GET['id'] ?? 0;
if (empty($driver_id)) {
    echo json_encode(['status' => 'error', 'message' => 'Driver ID is required.']);
    exit();
}

$response = [
    'driver_info' => getDriverInfo($conn, $driver_id),
    'document_checklist' => getDocumentChecklist($conn, $driver_id)
];

echo json_encode(['status' => 'success', 'data' => $response]);


function getDriverInfo($conn, $driver_id) {
    $stmt = $conn->prepare("SELECT user_firstname, user_lastname, user_email, user_phone, user_vehiclemodel, user_vehiclenum, user_licensenum FROM user_account_data WHERE id = ?");
    $stmt->bind_param("i", $driver_id);
    $stmt->execute();
    return $stmt->get_result()->fetch_assoc();
}

function getDocumentChecklist($conn, $driver_id) {
    // This query gets ALL required docs and joins them with the ones the driver HAS uploaded.
    $sql = "
        SELECT
            rd.doc_type_key,
            rd.doc_name,
            dd.doc_id,
            dd.file_path,
            dd.verification_status
        FROM
            required_documents rd
        LEFT JOIN
            driver_documents dd ON rd.doc_type_key = dd.document_type AND dd.driver_id = ?
    ";
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $driver_id);
    $stmt->execute();
    return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
}
?>