<?php
header('Content-Type: application/json');
require_once '../otp_handler.php';

// Handle CORS
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
    exit();
}

// Get JSON input
$input = json_decode(file_get_contents('php://input'), true);

if (!isset($input['action']) || !isset($input['phone_number'])) {
    http_response_code(400);
    echo json_encode(['error' => 'Missing required parameters']);
    exit();
}

try {
    $otpHandler = new OTPHandler();
    $response = [];

    switch ($input['action']) {
        case 'send':
            if ($otpHandler->generateAndSendOTP($input['phone_number'])) {
                $response = [
                    'success' => true,
                    'message' => 'OTP sent successfully'
                ];
            }
            break;

        case 'verify':
            if (!isset($input['otp'])) {
                throw new Exception('OTP code is required for verification');
            }
            
            if ($otpHandler->verifyOTP($input['phone_number'], $input['otp'])) {
                $response = [
                    'success' => true,
                    'message' => 'OTP verified successfully'
                ];
            } else {
                $response = [
                    'success' => false,
                    'message' => 'Invalid OTP'
                ];
            }
            break;

        default:
            throw new Exception('Invalid action');
    }

    echo json_encode($response);

} catch (Exception $e) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}
?> 