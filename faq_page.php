<?php
    session_start();
    if(!isset($_SESSION['user_email'])) {
        header("Location: index.php");
        exit();
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BioRide</title>
    <link rel="stylesheet" href="assets/css/faq_page.css">
</head>
<body>
    <nav class="navbar">
        <div class="logo">
            <img id="logo-image" src="assets/css/pic/bioride_logo_light.png" alt="BioRide Logo">
        </div>
        <div class="button">
            <a class="btn-primary">Go Back</a>
        </div>
    </nav>
    
    <div class="faq-title">
            <center>
            <h3>Frequently Asked Questions (FAQ)</h3>
            </center>
    </div>

            <h5>1. What is BioRide?</h5>
            <p>BioRide is a ride-hailing web application designed for Kereta Sewa and Teksi services in Batu Pahat, Johor. It connects passengers with local drivers in a simple, secure way using a verification key system.</p>

            <h5>2. How do I book a ride?</h5>
            <p>After logging in, you can select your pickup and drop-off locations. Once a driver is assigned, you will receive a verification key from the email, which you must enter to confirm and start the ride.</p>

            <h5>3. What is a verification key?</h5>
            <p>A verification key is a unique code generated through email. You must enter this code to ensure you’re getting into the correct vehicle and to authenticate the ride.</p>

            <h5>4. Do I need to share my location?</h5>
            <p>No. BioRide is designed with privacy in mind. We do not track your real-time location unless explicitly allowed for route accuracy.</p>

            <h5>5. Can I cancel my ride?</h5>
            <p>Yes, you can cancel your ride before it starts. Please notify the driver promptly to avoid inconvenience.</p>

            <h5>6. How can I become a driver?</h5>
            <p>If you're a licensed Kereta Sewa or Teksi driver in Batu Pahat, you can register through our Driver Registration page. After verification, you'll be able to accept bookings via the BioRide platform.</p>

            <h5>7. Is BioRide available outside Batu Pahat?</h5>
            <p>Currently, BioRide is focused on serving Batu Pahat, Johor. Expansion to other regions may be considered in the future.</p>

            <h5>8. Is there a fee for using BioRide?</h5>
            <p>Passengers pay the fare displayed when booking a ride. No extra platform usage fee is charged to riders. Drivers may be subject to a small commission fee per ride.</p>

            <h5>9. How is my personal information protected?</h5>
            <p>We prioritize your privacy and security. Your data is securely stored and not shared with third parties. See our <a href="privacy_policy.php">Privacy Policy</a> for full details.</p>

            <h5>10. What should I do if I have a problem with my ride?</h5>
            <p>If you experience any issues during or after your ride, please use the contact or support feature to report the problem. Our team will respond as soon as possible.</p>


    <script src="assets/javascript/privacy_policy.js"></script>
    <script src="assets/javascript/darkmode.js"></script>
</body>
</html>

