<?php

function validate_csrf_and_session() {
    if (session_status() == PHP_SESSION_NONE) { session_start(); }

    if (!isset($_SESSION['admin_id'])) {
        echo json_encode(['status' => 'error', 'message' => 'Unauthorized: No active session.']);
        exit();
    }
    $request_headers = getallheaders();
    $csrf_token_header = $request_headers['X-CSRF-TOKEN'] ?? '';

    if (empty($csrf_token_header) || !isset($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $csrf_token_header)) {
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
?>