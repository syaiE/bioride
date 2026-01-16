<?php
require_once 'config.php';
require_once 'vendor/autoload.php';

use Twilio\Rest\Client;

// Test database connection
try {
    $db = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    if ($db->connect_error) {
        throw new Exception("Database connection failed: " . $db->connect_error);
    }
    echo "Database connection successful<br>";
} catch (Exception $e) {
    die("Database Error: " . $e->getMessage());
}

// Test Twilio connection
try {
    $twilio = new Client(TWILIO_ACCOUNT_SID, TWILIO_AUTH_TOKEN);
    echo "Twilio connection successful<br>";
} catch (Exception $e) {
    die("Twilio Error: " . $e->getMessage());
}

// Test OTP table
$result = $db->query("SHOW TABLES LIKE 'otp_verification'");
if ($result->num_rows === 0) {
    // Create OTP table if it doesn't exist
    $sql = "CREATE TABLE IF NOT EXISTS `otp_verification` (
        `id` bigint(20) NOT NULL AUTO_INCREMENT,
        `phone_number` varchar(15) NOT NULL,
        `otp_code` varchar(6) NOT NULL,
        `expires_at` datetime NOT NULL,
        `is_verified` tinyint(1) NOT NULL DEFAULT 0,
        `attempts` int(11) NOT NULL DEFAULT 0,
        `last_attempt` datetime DEFAULT NULL,
        `ip_address` varchar(45) NOT NULL,
        `user_agent` varchar(255) NOT NULL,
        `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
        PRIMARY KEY (`id`),
        KEY `phone_number` (`phone_number`),
        KEY `expires_at` (`expires_at`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;";
    
    if ($db->query($sql)) {
        echo "OTP table created successfully<br>";
    } else {
        echo "Error creating OTP table: " . $db->error . "<br>";
    }
} else {
    echo "OTP table exists<br>";
}

// Test OTP generation and storage
$testPhone = "1234567890"; // Replace with a real phone number for testing
$otp = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);
$expiresAt = date('Y-m-d H:i:s', strtotime("+5 minutes"));
$ipAddress = $_SERVER['REMOTE_ADDR'];
$userAgent = $_SERVER['HTTP_USER_AGENT'];

$stmt = $db->prepare("INSERT INTO otp_verification (phone_number, otp_code, expires_at, ip_address, user_agent) VALUES (?, ?, ?, ?, ?)");
$stmt->bind_param("sssss", $testPhone, $otp, $expiresAt, $ipAddress, $userAgent);

if ($stmt->execute()) {
    echo "Test OTP stored successfully<br>";
    echo "Test OTP: " . $otp . "<br>";
} else {
    echo "Error storing test OTP: " . $stmt->error . "<br>";
}

// Test OTP verification
$stmt = $db->prepare("SELECT * FROM otp_verification WHERE phone_number = ? AND expires_at > NOW() AND is_verified = FALSE ORDER BY created_at DESC LIMIT 1");
$stmt->bind_param("s", $testPhone);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    echo "Test OTP verification query successful<br>";
} else {
    echo "No valid OTP found for test phone number<br>";
}

$db->close();
?> 