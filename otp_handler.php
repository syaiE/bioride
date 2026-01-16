<?php
require_once 'config.php';
require_once 'vendor/autoload.php'; // For Twilio SDK

use Twilio\Rest\Client;

class OTPHandler {
    private $db;
    private $twilio;
    private $maxAttempts = 3;
    private $otpExpiryMinutes = 5;
    private $resendCooldownSeconds = 30;

    public function __construct() {
        // Initialize database connection
        $this->db = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
        if ($this->db->connect_error) {
            throw new Exception("Database connection failed: " . $this->db->connect_error);
        }

        // Initialize Twilio client
        try {
            $this->twilio = new Client(TWILIO_ACCOUNT_SID, TWILIO_AUTH_TOKEN);
        } catch (Exception $e) {
            throw new Exception("Twilio initialization failed: " . $e->getMessage());
        }
    }

    public function generateAndSendOTP($phoneNumber) {
        // Validate phone number
        if (!preg_match('/^\d{10}$/', $phoneNumber)) {
            throw new Exception("Invalid phone number format");
        }

        // Check rate limiting
        if ($this->isRateLimited($phoneNumber)) {
            throw new Exception("Please wait before requesting another OTP");
        }

        // Generate OTP
        $otp = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);
        $expiresAt = date('Y-m-d H:i:s', strtotime("+{$this->otpExpiryMinutes} minutes"));
        $ipAddress = $_SERVER['REMOTE_ADDR'];
        $userAgent = $_SERVER['HTTP_USER_AGENT'];

        // Store OTP in database
        $stmt = $this->db->prepare("INSERT INTO otp_verification (phone_number, otp_code, expires_at, ip_address, user_agent) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssss", $phoneNumber, $otp, $expiresAt, $ipAddress, $userAgent);
        
        if (!$stmt->execute()) {
            throw new Exception("Failed to store OTP");
        }

        // Send OTP via Twilio
        try {
            $message = $this->twilio->messages->create(
                $phoneNumber,
                [
                    'from' => TWILIO_PHONE_NUMBER,
                    'body' => "Your BioRide verification code is: {$otp}. Valid for {$this->otpExpiryMinutes} minutes."
                ]
            );
            return true;
        } catch (Exception $e) {
            // Log the error but don't expose it to the user
            error_log("Twilio SMS Error: " . $e->getMessage());
            throw new Exception("Failed to send OTP. Please try again later.");
        }
    }

    public function verifyOTP($phoneNumber, $otp) {
        // Validate inputs
        if (!preg_match('/^\d{10}$/', $phoneNumber) || !preg_match('/^\d{6}$/', $otp)) {
            throw new Exception("Invalid input format");
        }

        // Get the latest unverified OTP for this phone number
        $stmt = $this->db->prepare("SELECT * FROM otp_verification WHERE phone_number = ? AND expires_at > NOW() AND is_verified = FALSE ORDER BY created_at DESC LIMIT 1");
        $stmt->bind_param("s", $phoneNumber);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 0) {
            throw new Exception("No valid OTP found");
        }

        $otpRecord = $result->fetch_assoc();

        // Check attempts
        if ($otpRecord['attempts'] >= $this->maxAttempts) {
            throw new Exception("Too many failed attempts. Please request a new OTP.");
        }

        // Update attempts
        $stmt = $this->db->prepare("UPDATE otp_verification SET attempts = attempts + 1, last_attempt = NOW() WHERE id = ?");
        $stmt->bind_param("i", $otpRecord['id']);
        $stmt->execute();

        // Verify OTP
        if ($otpRecord['otp_code'] === $otp) {
            // Mark as verified
            $stmt = $this->db->prepare("UPDATE otp_verification SET is_verified = TRUE WHERE id = ?");
            $stmt->bind_param("i", $otpRecord['id']);
            $stmt->execute();
            return true;
        }

        return false;
    }

    private function isRateLimited($phoneNumber) {
        $stmt = $this->db->prepare("SELECT COUNT(*) as count FROM otp_verification WHERE phone_number = ? AND created_at > DATE_SUB(NOW(), INTERVAL ? SECOND)");
        $stmt->bind_param("si", $phoneNumber, $this->resendCooldownSeconds);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();
        return $row['count'] > 0;
    }

    public function __destruct() {
        if ($this->db) {
            $this->db->close();
        }
    }
}

// Handle API requests
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    header('Content-Type: application/json');
    
    try {
        $otpHandler = new OTPHandler();
        $action = $_POST['action'] ?? '';
        $phoneNumber = $_POST['phone'] ?? '';
        $otp = $_POST['otp'] ?? '';

        switch ($action) {
            case 'send':
                $result = $otpHandler->generateAndSendOTP($phoneNumber);
                break;
            case 'verify':
                $result = $otpHandler->verifyOTP($phoneNumber, $otp);
                break;
            default:
                $result = [
                    'success' => false,
                    'message' => 'Invalid action'
                ];
        }

        echo json_encode($result);
    } catch (Exception $e) {
        echo json_encode([
            'success' => false,
            'message' => 'An error occurred'
        ]);
        error_log($e->getMessage());
    }
} 