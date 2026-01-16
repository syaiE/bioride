<?php
require_once 'driver_auth.php';
require_once __DIR__ . '/config.php'; 

// Load PHPMailer
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'includes/PHPMailer-master/src/Exception.php';
require 'includes/PHPMailer-master/src/PHPMailer.php';
require 'includes/PHPMailer-master/src/SMTP.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['ride_id'])) {
    $ride_id = $_POST['ride_id'];
    
    // 1. Generate a 6-digit OTP
    $otp = rand(100000, 999999);

    // 2. Update the ride request with the OTP and set status to 'in_progress'
    $stmt = $conn->prepare("UPDATE ride_requests SET otp_code = ?, status = 'in_progress' WHERE id = ? AND driver_id = ?");
    $stmt->bind_param("sii", $otp, $ride_id, $driver_id);
    $stmt->execute();
    $stmt->close();
    
    // 3. Fetch passenger and driver details for the email
    $query = $conn->prepare(
        "SELECT 
            p.user_email AS passenger_email,
            d.user_firstname AS driver_firstname,
            d.user_lastname AS driver_lastname,
            d.user_vehiclemodel AS vehicle_model,
            d.user_vehiclenum AS vehicle_number
         FROM ride_requests r
         JOIN user_account_data p ON r.user_id = p.id
         JOIN user_account_data d ON r.driver_id = d.id
         WHERE r.id = ?"
    );
    $query->bind_param("i", $ride_id);
    $query->execute();
    $details = $query->get_result()->fetch_assoc();
    $query->close();

    // 4. Send the email to the passenger
    $mail = new PHPMailer(true);
    try {
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = SMTP_USER; // IMPORTANT: Replace with your email
        $mail->Password = SMTP_PASS;   // IMPORTANT: Replace with your Gmail App Password
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = 587;

        //Recipients
        $mail->setFrom(SMTP_USER, 'BioRide Verification');
        $mail->addAddress($details['passenger_email']);

        //Content
        $mail->isHTML(true);
        $mail->Subject = 'Your BioRide Driver has Arrived!';
        $mail->Body    = "
            <h2>Your BioRide driver is here!</h2>
            <p>Please verify your driver using the details below and provide them with the One-Time Password (OTP).</p>
            <h3>Driver Details:</h3>
            <ul>
                <li><strong>Name:</strong> " . htmlspecialchars($details['driver_firstname']) . " " . htmlspecialchars($details['driver_lastname']) . "</li>
                <li><strong>Vehicle:</strong> " . htmlspecialchars($details['vehicle_model']) . "</li>
                <li><strong>Plate Number:</strong> " . htmlspecialchars($details['vehicle_number']) . "</li>
            </ul>
            <h3>Your OTP is: <span style='font-size: 20px; font-weight: bold; color: #007bff;'>" . $otp . "</span></h3>
        ";
        
        $mail->send();
        
    } catch (Exception $e) {
        // Log the error, but don't stop the driver's flow
        error_log("OTP Mailer Error: {$mail->ErrorInfo}");
    }
}

header("Location: driver_dashboard.php");
exit();
?>