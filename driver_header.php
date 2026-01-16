<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- The page title is set by the page that includes this header -->
    <title><?php echo isset($page_title) ? htmlspecialchars($page_title) : 'BioRide Driver'; ?></title>
    
    <!-- External Stylesheets -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">
    
    <!-- Your Custom Stylesheet -->
    <link rel="stylesheet" href="assets/css/driver.css">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-light driver-navbar">
    <div class="container-fluid">
        <!-- Logo Section -->
        <div class="driver-logo">
            <a href="driver_dashboard.php" class="navbar-brand">
                <img id="driver-logo-image" src="assets/css/pic/bioride_logo.png" alt="BioRide Driver" class="bioride-logo">
                <span class="driver-panel-text">Driver Panel</span>
            </a>
        </div>
        
        <!-- Navigation Links (Centered) -->
        <div class="flex-grow-1 d-flex justify-content-center">
            <div class="driver-nav-links" id="driver-nav-links">
                <a href="driver_dashboard.php" class="driver-nav-link" id="dashboard-button">
                    <i class="fas fa-tachometer-alt"></i> Dashboard
                </a>
                <a href="driver_profile.php" class="driver-nav-link" id="profile-button">
                    <i class="fas fa-user-circle"></i> Profile
                </a>
                <a href="driver_ride_history.php" class="driver-nav-link" id="history-button">
                    <i class="fas fa-history"></i> Ride History
                </a>
            </div>
        </div>

        <!-- Hamburger button for mobile -->
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#driverNavbar" aria-controls="driverNavbar" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- Profile Dropdown (Right Side) -->
        <div class="driver-profile-section dropdown">
            <a href="#" role="button" id="driverProfileDropdownToggle" data-bs-toggle="dropdown" aria-expanded="false">
                <?php
                // Use the global variable from driver_auth.php to determine the image path
                $pic_path = !empty($driver_profile_pic) ? 'uploads/' . $driver_profile_pic : 'assets/css/pic/default_profile.png';
                ?>
                <img src="<?php echo htmlspecialchars($pic_path); ?>" alt="Driver Profile" class="driver-profile-pic-circle">
            </a>
            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="driverProfileDropdownToggle">
                <li class="dropdown-header">
                    <h6 class="mb-0"><?php echo htmlspecialchars($driver_name ?? 'Driver'); ?></h6>
                    <small class="text-muted"><?php echo htmlspecialchars($driver_details['user_email'] ?? ''); ?></small>
                </li>
                <li><hr class="dropdown-divider"></li>
                <li>
                    <a class="dropdown-item" href="driver_profile.php">
                        <i class="fas fa-user-edit me-2"></i>Edit Profile
                    </a>
                </li>
                <li>
                    <a class="dropdown-item" href="toggle_availability.php">
                        <i class="fas fa-toggle-<?php echo ($driver_online_status == 'online') ? 'on text-success' : 'off text-muted'; ?> me-2"></i>
                        <?php echo ($driver_online_status == 'online') ? 'Go Offline' : 'Go Online'; ?>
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

        <!-- Mobile Collapse Menu -->
        <div class="collapse navbar-collapse" id="driverNavbar">
            <ul class="navbar-nav ms-auto mb-2 mb-lg-0 d-lg-none">
                <li class="nav-item">
                    <a class="nav-link" href="driver_dashboard.php">
                        <i class="fas fa-tachometer-alt me-1"></i>Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="driver_profile.php">
                        <i class="fas fa-user-circle me-1"></i>Profile
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="driver_ride_history.php">
                        <i class="fas fa-history me-1"></i>Ride History
                    </a>
                </li>
                <li class="nav-item">
                </li>
                <li class="nav-item">
                    <a class="nav-link text-danger" href="user_logout.php">
                        <i class="fas fa-sign-out-alt me-1"></i>Logout
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<main class="container my-4">