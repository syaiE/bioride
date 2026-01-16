<?php
$page_title = 'Wallet';
require_once 'auth.php'; // Use our passenger authentication script
require_once 'user_data.php';

// --- FETCH PASSENGER'S WALLET BALANCE ---
// This correctly queries the user_payment_data table for the logged-in user's balance.
$wallet_balance = 0.00;
$stmt_wallet = $conn->prepare("SELECT user_payment_balance FROM user_payment_data WHERE id = ?");
$stmt_wallet->bind_param("i", $user_id);
$stmt_wallet->execute();
$result_wallet = $stmt_wallet->get_result();
if ($result_wallet->num_rows > 0) {
    $wallet_data = $result_wallet->fetch_assoc();
    $wallet_balance = $wallet_data['user_payment_balance'] ?? 0.00;
}
$stmt_wallet->close();

// --- FETCH ACTIVE DRIVER'S BANK DETAILS from the CORRECT TABLE ---
$active_ride_driver_info = null;
$stmt_driver = $conn->prepare(
    // This query now correctly joins ride_requests with user_account_data
    // to get the driver's bank details from the new columns.
    "SELECT d.user_firstname, d.user_bankname, d.user_bankaccnum
     FROM ride_requests r
     JOIN user_account_data d ON r.driver_id = d.id
     WHERE r.user_id = ? AND r.status IN ('accepted', 'in_progress')
     LIMIT 1"
);
$stmt_driver->bind_param("i", $user_id);
$stmt_driver->execute();
$result_driver = $stmt_driver->get_result();
if ($result_driver->num_rows > 0) {
    $active_ride_driver_info = $result_driver->fetch_assoc();
}
$stmt_driver->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BioRide Wallet</title>
    <link rel="stylesheet" href="assets/css/main_page.css">
    <link rel="stylesheet" href="assets/css/wallet.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<!-- Your Navbar (No changes needed) -->
<nav class="navbar navbar-expand-lg navbar-light bg-light">
    <div class="logo"> <img id="logo-image" src="assets/css/pic/bioride_logo_light.png" alt="BioRide Logo"> </div>
    <div class="flex-grow-1 d-flex justify-content-center">
        <div class="nav-links" id="nav-links"> <a href="main_page.php" id="home-button"><i class="fas fa-home"></i> Home</a> <a href="activity_activenow_page.php" id="active-button"><i class="fas fa-bell me-1"></i> Activity</a> <a href="wallet_page.php" id="wallet-button"><i class="fas fa-wallet"></i> Wallet</a> <a href="activity_history_page.php" id="history-button"><i class="fas fa-history me-1"></i> Ride History</a> <a href="settings_page.php" id="settings-button"><i class="fas fa-cog"></i> Settings</a> </div>
    </div>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar" aria-controls="mainNavbar" aria-expanded="false" aria-label="Toggle navigation"> <span class="navbar-toggler-icon"></span> </button>
    <div class="profile-section dropdown"> <a href="#" role="button" id="profileDropdownToggle" data-bs-toggle="dropdown" aria-expanded="false"> <img src="<?php echo getUserProfilePicture($user); ?>" alt="Profile" class="profile-pic-circle"> </a>
        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="profileDropdownToggle">
            <li class="dropdown-header">
                <h6 class="mb-0"><?php echo getUserDisplayName($user); ?></h6> <small class="text-muted"><?php echo htmlspecialchars($user['user_email'] ?? ''); ?></small>
            </li>
            <li><hr class="dropdown-divider"></li>
            <li><a class="dropdown-item" href="settings_page.php"><i class="fas fa-user-cog me-2"></i>Edit Profile</a></li>
            <li><a class="dropdown-item text-danger" href="user_logout.php"><i class="fas fa-sign-out-alt me-2"></i>Logout</a></li>
        </ul>
    </div>
</nav>

<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-lg-7 col-md-9">
            
            <h2 class="text-center mb-4 fw-light">My BioRide Wallet</h2>


            <!-- Driver Payment Details Card -->
            <div class="card payment-details-card shadow-sm mb-4">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="fas fa-money-bill-wave me-2"></i>Driver Payment Details</h5>
                </div>
                <div class="card-body p-4">
                    <?php if ($active_ride_driver_info): // If an active ride driver was found ?>
                        <p class="text-muted mb-3">Please transfer the fare to your driver, <strong><?php echo htmlspecialchars($active_ride_driver_info['user_firstname']); ?></strong>, using the details below.</p>
                        <ul class="list-group list-group-flush">
                            <li class="list-group-item">
                                <strong><i class="fas fa-university me-2 text-primary"></i>Bank Name</strong>
                                <span class="value"><?php echo htmlspecialchars($active_ride_driver_info['user_bankname']); ?></span>
                            </li>
                            <li class="list-group-item">
                                <strong><i class="fas fa-credit-card me-2 text-primary"></i>Account Number</strong>
                                <span class="value">
                                    <span id="account-number"><?php echo htmlspecialchars($active_ride_driver_info['user_bankaccnum']); ?></span>
                                    <button class="copy-btn" data-copy="<?php echo htmlspecialchars($active_ride_driver_info['user_bankaccnum']); ?>" title="Copy to clipboard">
                                        <i class="far fa-copy"></i>
                                    </button>
                                </span>
                            </li>
                        </ul>
                    <?php else: // If no active ride, show the friendly message ?>
                        <div class="no-driver-info">
                            <i class="fas fa-car"></i>
                            <p class="text-muted">Driver payment details will appear here once you have an active ride.</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>


        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/javascript/wallet.js"></script>
</body>
</html>