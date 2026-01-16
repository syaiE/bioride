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
    <link rel="stylesheet" href="assets/css/privacy_policy.css"/>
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

    <div class="container">
    <center>
            <h1><b>Privacy Policy</b></h1>
    </center>
    <br>
        <p>Your privacy is important to us. This policy explains how we collect, use, and protect your personal information when using BioRide.</p>

        <h4>1. Information We Collect</h4>
        <ul>
            <li>Name, contact number, and email during registration</li>
            <li>Ride booking details and verification key usage</li>
            <li>Location data (if applicable, with your permission)</li>
        </ul>

        <h4>2. How We Use Your Information</h4>
        <ul>
            <li>To facilitate ride bookings and driver-passenger verification</li>
            <li>To improve our services and enhance user experience</li>
            <li>To contact you for support, updates, or account-related information</li>
        </ul>

        <h4>3. Data Security</h4>
        <p>We implement secure technologies and encryption to protect your data. However, no system is completely secure, and users are advised to practice caution with their login credentials.</p>

        <h4>4. Third-Party Sharing</h4>
        <p>We do not sell or share your personal information with third parties, except where required by law or with your explicit consent.</p>

        <p>By using BioRide, you consent to this privacy policy. We may update this policy periodically.</p>

        </div>
    </div>
    
    <script src="assets/javascript/privacy_policy.js"></script>
    <script src="assets/javascript/darkmode.js"></script>
</body>
</html>