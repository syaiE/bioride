<?php
// navbar.php - Universal navbar component
// Include this after auth.php and user_data.php

// Make sure user data is loaded
if (!isset($user)) {
    require_once 'user_data.php';
}
?>

<nav class="navbar navbar-expand-lg navbar-light bg-light">
    <div class="logo">
        <img id="logo-image" src="assets/css/pic/bioride_logo_light.png" alt="BioRide Logo">
    </div>
    <div class="flex-grow-1 d-flex justify-content-center">
        <div class="nav-links" id="nav-links">
            <a href="main_page.php" id="home-button" class="<?php echo (basename($_SERVER['PHP_SELF']) == 'main_page.php') ? 'active' : ''; ?>">
                <i class="fas fa-home"></i> Home
            </a>
            <a href="activity_activenow_page.php" id="active-button" class="<?php echo (basename($_SERVER['PHP_SELF']) == 'activity_activenow_page.php') ? 'active' : ''; ?>">
                <i class="fas fa-bell me-1"></i> Activity
            </a>
            <a href="wallet_page.php" id="wallet-button" class="<?php echo (basename($_SERVER['PHP_SELF']) == 'wallet_page.php') ? 'active' : ''; ?>">
                <i class="fas fa-wallet"></i> Wallet
            </a>
            <a href="activity_history_page.php" id="history-button" class="<?php echo (basename($_SERVER['PHP_SELF']) == 'activity_history_page.php') ? 'active' : ''; ?>">
                <i class="fas fa-history me-1"></i> Ride History
            </a>
            <a href="settings_page.php" id="settings-button" class="<?php echo (basename($_SERVER['PHP_SELF']) == 'settings_page.php') ? 'active' : ''; ?>">
                <i class="fas fa-cog"></i> Settings
            </a>
        </div>
    </div>

    <!-- Hamburger button for mobile -->
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar" aria-controls="mainNavbar" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
    </button>

    <!-- Profile Dropdown (moves to the right) -->
    <div class="profile-section dropdown">
        <a href="#" role="button" id="profileDropdownToggle" data-bs-toggle="dropdown" aria-expanded="false">
            <img src="<?php echo getUserProfilePicture($user); ?>" alt="Profile" class="profile-pic-circle large">
        </a>
        
        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="profileDropdownToggle">
            <li class="dropdown-header">
                <h6 class="mb-0"><?php echo getUserDisplayName($user); ?></h6>
                <small class="text-muted"><?php echo htmlspecialchars($user['user_email'] ?? ''); ?></small>
            </li>
            <li><hr class="dropdown-divider"></li>
            <li><a class="dropdown-item" href="settings_page.php"><i class="fas fa-user-cog me-2"></i>Edit Profile</a></li>
            <li><a class="dropdown-item text-danger" href="user_logout.php"><i class="fas fa-sign-out-alt me-2"></i>Logout</a></li>
        </ul>
    </div>
</nav>