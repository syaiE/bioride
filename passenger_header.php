<?php

$passenger_details = null;
if (isset($_SESSION['user_id'])) {
    // You might want to create a central function for this in the future
    $stmt_header = $conn->prepare("SELECT user_username, user_email, user_profile_pic FROM user_account_data WHERE id = ?");
    $stmt_header->bind_param("i", $_SESSION['user_id']);
    $stmt_header->execute();
    $passenger_details = $stmt_header->get_result()->fetch_assoc();
    $stmt_header->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- The page title is set by the page that includes this header -->
    <title><?php echo isset($page_title) ? htmlspecialchars($page_title) . ' - BioRide' : 'BioRide'; ?></title>
    
    <!-- External Stylesheets -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">
    
    <!-- Your Custom Stylesheet(s) -->
    <!-- We can create a unified 'header.css' or use the driver.css if styles are identical -->
    <link rel="stylesheet" href="assets/css/driver.css"> 
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-light driver-navbar">
    <div class="container-fluid">
        <!-- Logo Section -->
        <div class="driver-logo">
            <a href="main_page.php" class="navbar-brand">
                <img id="passenger-logo-image" src="assets/css/pic/bioride_logo.png" alt="BioRide" class="bioride-logo">
            </a>
        </div>
        
        <!-- Navigation Links (Centered) for Passenger -->
        <div class="flex-grow-1 d-flex justify-content-center">
            <div class="driver-nav-links" id="driver-nav-links">
                <a href="main_page.php" class="driver-nav-link" id="home-button">
                    <i class="fas fa-home"></i> Home
                </a>
                <a href="activity_activenow_page.php" class="driver-nav-link" id="activity-button">
                    <i class="fas fa-bell"></i> Activity
                </a>
                <a href="wallet_page.php" class="driver-nav-link" id="wallet-button">
                    <i class="fas fa-wallet"></i> Wallet
                </a>
                 <a href="activity_history_page.php" class="driver-nav-link" id="history-button">
                    <i class="fas fa-history"></i> Ride History
                </a>
            </div>
        </div>

        <!-- Hamburger button for mobile -->
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#passengerNavbar" aria-controls="passengerNavbar" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- Profile Dropdown (Right Side) for Passenger -->
        <div class="driver-profile-section dropdown">
            <a href="#" role="button" id="passengerProfileDropdownToggle" data-bs-toggle="dropdown" aria-expanded="false">
                <?php
                // Use the fetched passenger details to determine the image path
                $pic_path = !empty($passenger_details['user_profile_pic']) ? 'uploads/' . htmlspecialchars($passenger_details['user_profile_pic']) : 'assets/css/pic/default_profile.png';
                ?>
                <img src="<?php echo $pic_path; ?>" alt="Passenger Profile" class="driver-profile-pic-circle">
            </a>
            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="passengerProfileDropdownToggle">
                <li class="dropdown-header">
                    <h6 class="mb-0"><?php echo htmlspecialchars($passenger_details['user_username'] ?? 'Passenger'); ?></h6>
                    <small class="text-muted"><?php echo htmlspecialchars($passenger_details['user_email'] ?? ''); ?></small>
                </li>
                <li><hr class="dropdown-divider"></li>
                <li>
                    <a class="dropdown-item" href="settings_page.php">
                        <i class="fas fa-user-cog me-2"></i>Settings
                    </a>
                </li>
                <li><hr class="dropdown-divider"></li>
                <li>
                    <a class="dropdown-item text-danger" href="user_logout.php">
                        <i class="fas fa-sign-out-alt me-2"></i>Logout
                    </a>
                </li>
            </ul>
        </div>

        <!-- Mobile Collapse Menu for Passenger -->
        <div class="collapse navbar-collapse" id="passengerNavbar">
            <ul class="navbar-nav ms-auto mb-2 mb-lg-0 d-lg-none">
                <li class="nav-item"><a class="nav-link" href="main_page.php"><i class="fas fa-home me-1"></i>Home</a></li>
                <li class="nav-item"><a class="nav-link" href="activity_activenow_page.php"><i class="fas fa-bell me-1"></i>Activity</a></li>
                <li class="nav-item"><a class="nav-link" href="wallet_page.php"><i class="fas fa-wallet me-1"></i>Wallet</a></li>
                <li class="nav-item"><a class="nav-link" href="activity_history_page.php"><i class="fas fa-history me-1"></i>Ride History</a></li>
                <li class="nav-item"><a class="nav-link" href="settings_page.php"><i class="fas fa-user-cog me-1"></i>Settings</a></li>
                <li class="nav-item"><a class="nav-link text-danger" href="user_logout.php"><i class="fas fa-sign-out-alt me-1"></i>Logout</a></li>
            </ul>
        </div>
    </div>
</nav>

<!-- The main content of your page will start after this header -->
<main class="container my-4">