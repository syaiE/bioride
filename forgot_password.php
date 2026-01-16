<?php
require_once 'conn.php';
require_once __DIR__ . '/config.php'; // Use the central config for credentials
// Correct paths for PHPMailer
require_once __DIR__ . '/includes/PHPMailer-master/src/Exception.php';
require_once __DIR__ . '/includes/PHPMailer-master/src/PHPMailer.php';
require_once __DIR__ . '/includes/PHPMailer-master/src/SMTP.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

$message = "";
$message_type = ""; // 'success' or 'error'

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');

    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "Please enter a valid email address.";
        $message_type = "error";
    } else {
        // Check if email exists
        $stmt_check = $conn->prepare("SELECT id, user_firstname FROM user_account_data WHERE user_email = ?");
        $stmt_check->bind_param("s", $email);
        $stmt_check->execute();
        $result = $stmt_check->get_result();
        
        if ($user = $result->fetch_assoc()) {
            // Generate token and expiry
            date_default_timezone_set('Asia/Kuala_Lumpur');
            $token = bin2hex(random_bytes(32));
            $expiry = date("Y-m-d H:i:s", strtotime("+5 minutes")); // Shortened for security

            // Save token to database
            $stmt_update = $conn->prepare("UPDATE user_account_data SET reset_token = ?, reset_token_expiry = ? WHERE user_email = ?");
            $stmt_update->bind_param("sss", $token, $expiry, $email);
            
            if ($stmt_update->execute()) {
                // Send email
                $mail = new PHPMailer(true);
                try {
                    $mail->isSMTP();
                    $mail->Host = 'smtp.gmail.com';
                    $mail->SMTPAuth = true;
                    $mail->Username = SMTP_USER; // From config.php
                    $mail->Password = SMTP_PASS; // From config.php
                    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
                    $mail->Port = 587;
                    
                    $mail->setFrom(SMTP_USER, 'BioRide Support');
                    $mail->addAddress($email, $user['user_firstname']);
                    
                    $resetLink = "http://localhost/Bioride-Website-main/reset_password.php?token=$token";
                    
                    $mail->isHTML(true);
                    $mail->Subject = 'BioRide - Password Reset Request';
                    $mail->Body    = "
                        <div style='font-family: Arial, sans-serif; line-height: 1.6;'>
                            <h2>Password Reset Request</h2>
                            <p>Hello " . htmlspecialchars($user['user_firstname']) . ",</p>
                            <p>We received a request to reset your password. Please click the button below to set a new password. This link is valid for <strong>5 minutes</strong>.</p>
                            <p style='text-align: center; margin: 20px 0;'>
                                <a href='" . $resetLink . "' style='background-color: #007bff; color: white; padding: 15px 25px; text-decoration: none; border-radius: 5px; font-weight: bold;'>Reset Your Password</a>
                            </p>
                            <p>If you did not request a password reset, please ignore this email.</p>
                            <p>Thanks,<br>The BioRide Team</p>
                        </div>";

                    $mail->send();
                    $message = "A password reset link has been sent to your email.";
                    $message_type = "success";
                } catch (Exception $e) {
                    error_log("PHPMailer Error: " . $mail->ErrorInfo);
                    $message = "Email could not be sent. Please try again later.";
                    $message_type = "error";
                }
            } else {
                 $message = "Database error saving reset token. Please try again.";
                 $message_type = "error";
            }
        } else {
            $message = "No account found with that email address.";
            $message_type = "error";
        }
        $stmt_check->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Forgot Password - BioRide</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css" rel="stylesheet">
    <style>
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, 'Open Sans', 'Helvetica Neue', sans-serif;
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .form-container {
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 450px;
            overflow: hidden;
            animation: fadeIn 0.5s ease-out;
        }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(-20px); } to { opacity: 1; transform: translateY(0); } }
        
        .form-header {
            background: linear-gradient(135deg, #007bff 0%, #0056b3 100%);
            color: white;
            padding: 30px;
            text-align: center;
        }
        .form-header img {
            max-width: 120px;
            margin-bottom: 15px;
            filter: drop-shadow(0 4px 8px rgba(0,0,0,0.3));
        }
        .form-header h1 {
            font-size: 24px;
            margin: 0;
            font-weight: 600;
        }
        
        .form-body {
            padding: 40px;
        }
        .form-body p {
            color: #6c757d;
            text-align: center;
            margin-bottom: 25px;
        }
        
        .form-control:focus {
            border-color: #007bff;
            box-shadow: 0 0 0 0.25rem rgba(0, 123, 255, 0.25);
        }
        
        .btn-primary {
            background-color: #007bff;
            border-color: #007bff;
            padding: 12px;
            font-weight: 600;
        }
        .btn-primary:hover {
            background-color: #0056b3;
            border-color: #0056b3;
        }
        
        .back-link {
            text-align: center;
            margin-top: 20px;
        }
        .back-link a {
            color: #007bff;
            text-decoration: none;
            font-weight: 500;
        }
    </style>
</head>
<body>
    <div class="form-container">
        <div class="form-header">
            <img src="assets/css/pic/bioride_logo.png" alt="BioRide Logo">
            <h1>Forgot Your Password?</h1>
        </div>
        <div class="form-body">
            <p>No problem. Enter your email below and we'll send you a link to reset it.</p>
            
            <?php if ($message): ?>
                <div class="alert <?php echo ($message_type === 'success') ? 'alert-success' : 'alert-danger'; ?>">
                    <?= htmlspecialchars($message); ?>
                </div>
            <?php endif; ?>

            <form method="POST">
                <div class="mb-3">
                    <label for="email" class="form-label visually-hidden">Email address</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                        <input type="email" class="form-control" id="email" name="email" placeholder="Enter your email" required>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary w-100">Send Reset Link</button>
            </form>
            
            <div class="back-link">
                <a href="index.php"><i class="fas fa-arrow-left"></i> Back to Login</a>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>