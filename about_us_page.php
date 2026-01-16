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
    <link rel="stylesheet" href="assets/css/about_us_page.css" />
    <script src="https://cdnjs.cloudflare.com/ajax/libs/countup.js/2.0.7/countUp.umd.min.js"></script>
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
                <h1><b>About Us</b></h1>
        </center>
        <br>
        <div class="about-content">
            <center>
            <h2>BioRide</h2>
            </center>
            <p style="text-align: justify;">BioRide: Ride-Hailing Web Application for Kereta Sewa & Teksi Batu Pahat, Johor is a privacy-focused ride-hailing web application designed specifically for the local taxi in Batu Pahat, Johor. We offer a secure and user-friendly platform where customers can book rides with local drivers and authenticate the ride using a unique verification key. BioRide empowers both passengers and drivers by reducing misunderstandings and streamlining the entire booking process.</p>
        </div>

        <div class="vision-mission">
            <div class="vision">
                <center>
                <h3>VISION</h3>
                </center>
                <p style="text-align: justify;">Our mission is to digitize and modernize traditional transportation services while preserving privacy and trust between drivers and customers.</p>
            </div>
            <div class="mission">
                <center>
                <h3>MISSION</h3>
                </center>
                <p style="text-align: justify;">Our mission is to support the local economy, ensure safety and reliability for both parties, and provide a simple yet effective ride-hailing solution tailored to the needs of Batu Pahat residents and visitors.</p>
            </div>
        </div>
    </div>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/countup.js/2.0.7/countUp.umd.min.js"></script>
    <script src="assets/javascript/darkmode.js"></script>
    <script src="assets/javascript/about_us_page.js"></script>
</body>
</html>