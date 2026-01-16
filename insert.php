<?php
ob_start();
session_start();

// --- SETUP AND ERROR LOGGING ---
error_reporting(E_ALL);
ini_set('display_errors', 1); // Enable for debugging - set to 0 for production
ini_set('log_errors', 1);
ini_set('error_log', __DIR__ . '/php_errors.log');

// --- LOAD SECURE CONFIGURATION ---
require_once __DIR__ . '/config.php';

// --- LOAD DEPENDENCIES ---
// CORRECTED: Path points to the 'includes' folder where PHPMailer is located.
require_once __DIR__ . '/includes/PHPMailer-master/src/Exception.php';
require_once __DIR__ . '/includes/PHPMailer-master/src/PHPMailer.php';
require_once __DIR__ . '/includes/PHPMailer-master/src/SMTP.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

// --- HELPER FUNCTION ---
function outputJSON($data) {
    header('Content-Type: application/json');
    echo json_encode($data);
    exit();
}

try {
    // --- DATABASE CONNECTION ---
    require_once __DIR__ . '/conn.php';
    if (!isset($conn) || mysqli_connect_errno()) {
        error_log("Database connection failed: " . mysqli_connect_error());
        outputJSON(['status' => 'error', 'message' => 'Database connection error. Please contact support.']);
    }

    // --- MAIN ACTION ROUTER ---
    $action = $_POST['action'] ?? '';
    error_log("Action: '{$action}' | POST data: " . print_r($_POST, true));

    switch ($action) {
        case 'send_verification_code':
            $email = trim($_POST['email'] ?? '');
            
            if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
                outputJSON(['status' => 'error', 'message' => 'Invalid email address provided.']);
            }

            // Check if email already exists and is verified
            $check_sql = "SELECT user_email_verified FROM user_account_data WHERE user_email = ?";
            $check_stmt = mysqli_prepare($conn, $check_sql);
            if ($check_stmt) {
                mysqli_stmt_bind_param($check_stmt, "s", $email);
                mysqli_stmt_execute($check_stmt);
                $check_result = mysqli_stmt_get_result($check_stmt);
                $existing_user = mysqli_fetch_assoc($check_result);
                mysqli_stmt_close($check_stmt);
                
                if ($existing_user && $existing_user['user_email_verified'] == 1) {
                    outputJSON(['status' => 'error', 'message' => 'This email is already registered and verified.']);
                }
            }

            $verification_code = str_pad(rand(0, 999999), 6, '0', STR_PAD_LEFT);
            date_default_timezone_set('Asia/Kuala_Lumpur');
            $expiry_time = date('Y-m-d H:i:s', strtotime('+5 minutes'));

            $sql = "INSERT INTO user_account_data (user_email, user_verification_code, user_verification_expiry, user_email_verified, user_status) 
                    VALUES (?, ?, ?, 0, 'pending') 
                    ON DUPLICATE KEY UPDATE 
                    user_verification_code = VALUES(user_verification_code),
                    user_verification_expiry = VALUES(user_verification_expiry),
                    user_email_verified = 0,
                    user_status = 'pending'";
            
            $stmt = mysqli_prepare($conn, $sql);
            if (!$stmt) {
                error_log('DB prepare failed: ' . mysqli_error($conn));
                outputJSON(['status' => 'error', 'message' => 'Database operation failed.']);
            }
            mysqli_stmt_bind_param($stmt, "sss", $email, $verification_code, $expiry_time);
            
            if (!mysqli_stmt_execute($stmt)) {
                error_log('DB execute failed: ' . mysqli_stmt_error($stmt));
                mysqli_stmt_close($stmt);
                outputJSON(['status' => 'error', 'message' => 'Error saving verification data.']);
            }
            mysqli_stmt_close($stmt);

            // --- SEND EMAIL ---
            $mail = new PHPMailer(true);
            try {
                // Server settings
                $mail->isSMTP();
                $mail->Host = 'smtp.gmail.com';
                $mail->SMTPAuth = true;
                $mail->Username = SMTP_USER;
                $mail->Password = SMTP_PASS; 
                $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
                $mail->Port = 587;
                $mail->SMTPDebug = 0; 
                $mail->Debugoutput = function($str, $level) {
                    error_log("SMTP Debug: $str");
                };

                // Recipients
                $mail->setFrom(SMTP_USER, 'BioRide Verification');
                $mail->addAddress($email);
                $mail->addReplyTo(SMTP_USER, 'BioRide Support');

                // Content
                $mail->isHTML(true);
                $mail->Subject = 'BioRide - Email Verification Code';
                $mail->Body = "
                    <div style='font-family: Arial, sans-serif; max-width: 600px; margin: 0 auto;'>
                        <div style='background-color: #007bff; color: white; padding: 20px; text-align: center;'>
                            <h1>BioRide Email Verification</h1>
                        </div>
                        <div style='padding: 20px; background-color: #f8f9fa;'>
                            <p>Hello,</p>
                            <p>Thank you for registering with BioRide. Please use the verification code below to complete your registration:</p>
                            <div style='text-align: center; margin: 30px 0;'>
                                <div style='display: inline-block; background-color: #007bff; color: white; padding: 15px 30px; font-size: 24px; font-weight: bold; letter-spacing: 3px; border-radius: 5px;'>
                                    {$verification_code}
                                </div>
                            </div>
                            <p><strong>Important:</strong> This code will expire in 1 minutes.</p>
                            <p>If you didn't request this verification code, please ignore this email.</p>
                            <hr style='margin: 20px 0;'>
                            <p style='color: #6c757d; font-size: 12px;'>
                                This is an automated message from BioRide. Please do not reply to this email.
                            </p>
                        </div>
                    </div>
                ";
                
                $mail->AltBody = "Your BioRide verification code is: {$verification_code}. This code will expire in 5 minutes.";

                if ($mail->send()) {
                    error_log("Verification email sent successfully to {$email} with code: {$verification_code}");
                    outputJSON([
                        'status' => 'success', 
                        'message' => 'Verification code sent successfully to your email.',
                        'debug_code' => $verification_code
                    ]);
                } else {
                    error_log("Email sending failed: " . $mail->ErrorInfo);
                    outputJSON(['status' => 'error', 'message' => 'Failed to send verification email. Error: ' . $mail->ErrorInfo]);
                }

            } catch (Exception $e) {
                error_log("PHPMailer Exception: " . $e->getMessage());
                error_log("PHPMailer Error Info: " . $mail->ErrorInfo);
                outputJSON(['status' => 'error', 'message' => 'Email system error: ' . $e->getMessage()]);
            }
            break;

        case 'verify_verification_code':
            $email = trim($_POST['email'] ?? '');
            $code = trim($_POST['code'] ?? '');

            if (empty($email) || empty($code) || !preg_match('/^\d{6}$/', $code)) {
                outputJSON(['status' => 'error', 'message' => 'Invalid email or verification code format.']);
            }

            date_default_timezone_set('Asia/Kuala_Lumpur');
            
            $sql = "SELECT user_email, user_verification_expiry, user_email_verified FROM user_account_data 
                    WHERE user_email = ? 
                    AND user_verification_code = ?";
            
            $stmt = mysqli_prepare($conn, $sql);
            if (!$stmt) {
                error_log('DB prepare failed: ' . mysqli_error($conn));
                outputJSON(['status' => 'error', 'message' => 'Database query error.']);
            }

            mysqli_stmt_bind_param($stmt, "ss", $email, $code);
            mysqli_stmt_execute($stmt);
            $result = mysqli_stmt_get_result($stmt);
            $user_data = mysqli_fetch_assoc($result);
            mysqli_stmt_close($stmt);

            if ($user_data) {
                if ($user_data['user_email_verified'] == 1) {
                    outputJSON(['status' => 'success', 'message' => 'Email is already verified.']);
                }

                $current_time = new DateTime();
                $expiry_time = new DateTime($user_data['user_verification_expiry']);
                
                if ($current_time <= $expiry_time) {
                    $update_sql = "UPDATE user_account_data 
                                 SET user_email_verified = 1, 
                                     user_verification_code = NULL, 
                                     user_verification_expiry = NULL 
                                 WHERE user_email = ?";
                    
                    $update_stmt = mysqli_prepare($conn, $update_sql);
                    if (!$update_stmt) {
                        error_log('DB prepare failed: ' . mysqli_error($conn));
                        outputJSON(['status' => 'error', 'message' => 'Database update error.']);
                    }

                    mysqli_stmt_bind_param($update_stmt, "s", $email);
                    
                    if (mysqli_stmt_execute($update_stmt)) {
                        mysqli_stmt_close($update_stmt);
                        error_log("Email verified successfully for: {$email}");
                        outputJSON(['status' => 'success', 'message' => 'Email verified successfully.']);
                    } else {
                        error_log('DB execute failed: ' . mysqli_stmt_error($update_stmt));
                        mysqli_stmt_close($update_stmt);
                        outputJSON(['status' => 'error', 'message' => 'Failed to update verification status.']);
                    }
                } else {
                    error_log("Code expired for {$email}. Current: " . $current_time->format('Y-m-d H:i:s') . ", Expiry: " . $expiry_time->format('Y-m-d H:i:s'));
                    outputJSON(['status' => 'error', 'message' => 'Verification code has expired. Please request a new code.']);
                }
            } else {
                error_log("Invalid code attempt - Email: {$email}, Code: {$code}");
                outputJSON(['status' => 'error', 'message' => 'Invalid verification code or email.']);
            }
            break;

        case 'create_account':
            $required_fields = ['first_user_name', 'last_user_name', 'username', 'email', 'password', 'id_number', 'gender', 'user_role'];
            foreach ($required_fields as $field) {
                if (empty($_POST[$field])) {
                    outputJSON(['status' => 'error', 'message' => "Missing required field: {$field}"]);
                }
            }

            $email = trim($_POST['email']);
            $username = trim($_POST['username']);
            $password = $_POST['password'];
            $user_role = $_POST['user_role'];

            // Check if username already exists
            $username_check_sql = "SELECT user_username FROM user_account_data WHERE user_username = ?";
            $username_stmt = mysqli_prepare($conn, $username_check_sql);
            if ($username_stmt) {
                mysqli_stmt_bind_param($username_stmt, "s", $username);
                mysqli_stmt_execute($username_stmt);
                $username_result = mysqli_stmt_get_result($username_stmt);
                if (mysqli_num_rows($username_result) > 0) {
                    mysqli_stmt_close($username_stmt);
                    outputJSON(['status' => 'error', 'message' => 'Username already exists. Please choose a different username.']);
                }
                mysqli_stmt_close($username_stmt);
            }

            // Verify email is already marked as verified
            $sql_verify = "SELECT user_email_verified FROM user_account_data WHERE user_email = ?";
            $stmt_verify = mysqli_prepare($conn, $sql_verify);
            if (!$stmt_verify) {
                error_log('DB prepare failed: ' . mysqli_error($conn));
                outputJSON(['status' => 'error', 'message' => 'Database verification error.']);
            }

            mysqli_stmt_bind_param($stmt_verify, "s", $email);
            mysqli_stmt_execute($stmt_verify);
            $result = mysqli_stmt_get_result($stmt_verify);
            $user_data = mysqli_fetch_assoc($result);
            mysqli_stmt_close($stmt_verify);

            if (!$user_data || $user_data['user_email_verified'] != 1) {
                outputJSON(['status' => 'error', 'message' => 'Email not verified. Please verify your email first.']);
            }

            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            if ($user_role === 'driver') {
                $required_driver_fields = ['license_number', 'vehicle_number', 'vehicle_model'];
                foreach ($required_driver_fields as $field) {
                    if (empty($_POST[$field])) {
                        outputJSON(['status' => 'error', 'message' => "Missing required driver field: {$field}"]);
                    }
                }

                $sql = "UPDATE user_account_data SET 
                        user_firstname = ?, 
                        user_lastname = ?, 
                        user_username = ?, 
                        user_password = ?, 
                        user_gender = ?, 
                        user_role = ?, 
                        user_idnum = ?, 
                        user_licensenum = ?, 
                        user_vehiclenum = ?, 
                        user_vehiclemodel = ?, 
                        user_registration_date = NOW(), 
                        user_status = 'active' 
                        WHERE user_email = ? AND user_email_verified = 1";
                        
                $stmt = mysqli_prepare($conn, $sql);
                if (!$stmt) {
                    error_log('DB prepare failed: ' . mysqli_error($conn));
                    outputJSON(['status' => 'error', 'message' => 'Database operation error.']);
                }
                
                mysqli_stmt_bind_param($stmt, "sssssssssss", 
                    $_POST['first_user_name'], 
                    $_POST['last_user_name'], 
                    $username, 
                    $hashed_password, 
                    $_POST['gender'], 
                    $user_role, 
                    $_POST['id_number'], 
                    $_POST['license_number'], 
                    $_POST['vehicle_number'], 
                    $_POST['vehicle_model'], 
                    $email
                );
            } else {
                $sql = "UPDATE user_account_data SET 
                        user_firstname = ?, 
                        user_lastname = ?, 
                        user_username = ?, 
                        user_password = ?, 
                        user_gender = ?, 
                        user_role = ?, 
                        user_idnum = ?, 
                        user_registration_date = NOW(), 
                        user_status = 'active' 
                        WHERE user_email = ? AND user_email_verified = 1";
                        
                $stmt = mysqli_prepare($conn, $sql);
                if (!$stmt) {
                    error_log('DB prepare failed: ' . mysqli_error($conn));
                    outputJSON(['status' => 'error', 'message' => 'Database operation error.']);
                }
                
                mysqli_stmt_bind_param($stmt, "ssssssss", 
                    $_POST['first_user_name'], 
                    $_POST['last_user_name'], 
                    $username, 
                    $hashed_password, 
                    $_POST['gender'], 
                    $user_role, 
                    $_POST['id_number'], 
                    $email
                );
            }

            if (mysqli_stmt_execute($stmt)) {
                if (mysqli_stmt_affected_rows($stmt) > 0) {
                    $_SESSION['username'] = $username;
                    $_SESSION['user_role'] = $user_role;
                    $_SESSION['user_email'] = $email;
                    
                    error_log("Account created successfully for: {$email}, Username: {$username}");
                    outputJSON(['status' => 'success', 'message' => 'Account created successfully.']);
                } else {
                    error_log("No rows affected during account creation for: {$email}");
                    outputJSON(['status' => 'error', 'message' => 'Failed to create account. The email may not be verified.']);
                }
            } else {
                error_log('DB execute failed: ' . mysqli_stmt_error($stmt));
                outputJSON(['status' => 'error', 'message' => 'Error creating account: ' . mysqli_stmt_error($stmt)]);
            }
            mysqli_stmt_close($stmt);
            break;

        default:
            outputJSON(['status' => 'error', 'message' => 'Invalid action specified.']);
            break;
    }

} catch (Exception $e) {
    error_log("General Exception in insert.php: " . $e->getMessage());
    error_log("Stack trace: " . $e->getTraceAsString());
    outputJSON(['status' => 'error', 'message' => 'An unexpected server error occurred.']);
}

// Close DB connection if it was opened
if (isset($conn) && $conn) {
    mysqli_close($conn);
}
?>