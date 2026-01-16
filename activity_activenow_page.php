<?php
require_once 'conn.php';
require_once 'auth.php'; // Include the database connection
require_once 'user_data.php';

// Use a consistent session variable for user ID
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// This initial check is for the very first page load.
// The JavaScript will take over for all subsequent updates.
$active_ride = null;
$stmt = $conn->prepare(
    "SELECT r.id FROM ride_requests r
     WHERE r.user_id = ? AND r.status IN ('accepted', 'in_progress')"
);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
if ($result->num_rows > 0) {
    // We only need to know IF a ride exists, not its details here.
    $active_ride = $result->fetch_assoc();
}
$stmt->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BioRide - Activity</title>
    <link rel="stylesheet" href="assets/css/main_page.css">
    <link rel="stylesheet" href="assets/css/activity_page.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        /* Override any problematic background styles */
        body {
            background: #f8f9fa !important;
            background-image: none !important;
        }
        
        .container {
            background: transparent !important;
        }
        
        /* Ensure content is visible */
        main {
            position: relative;
            z-index: 10;
            background: #f8f9fa;
            min-height: calc(100vh - 80px);
        }
        
        .card {
            background: white !important;
            border: 1px solid #dee2e6 !important;
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-light bg-light">
        <div class="logo">
            <img id="logo-image" src="assets/css/pic/bioride_logo_light.png" alt="BioRide Logo">
        </div>
        <div class="flex-grow-1 d-flex justify-content-center">
            <div class="nav-links" id="nav-links">
                <a href="main_page.php" id="home-button"><i class="fas fa-home"></i> Home</a>
                <a href="activity_activenow_page.php" id="active-button" class="active"><i class="fas fa-bell me-1"></i> Activity</a>
                <a href="wallet_page.php" id="wallet-button"><i class="fas fa-wallet"></i> Wallet</a>
                <a href="activity_history_page.php" id="history-button"><i class="fas fa-history me-1"></i> Ride History</a>
                <a href="settings_page.php" id="settings-button"><i class="fas fa-cog"></i> Settings</a>
            </div>
        </div>

        <!-- Hamburger button for mobile -->
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar" aria-controls="mainNavbar" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- Profile Dropdown (moves to the right) -->
        <div class="profile-section dropdown">
            <a href="#" role="button" id="profileDropdownToggle" data-bs-toggle="dropdown" aria-expanded="false">
                <img src="<?php echo getUserProfilePicture($user); ?>" alt="Profile" class="profile-pic-circle">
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

    <!-- Main content area -->
    <main class="container my-4">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                
                <!-- This is the target container for our JavaScript -->
                <div id="ride-status-container">
                    <?php if ($active_ride): ?>
                        <!-- If a ride is already active on load, this block is empty. -->
                        <!-- The JS will immediately fetch details and populate this area. -->
                        <div class="card shadow-sm">
                            <div class="card-body text-center p-4">
                                <h3 class="h5">Loading ride details...</h3>
                                <div class="spinner-border text-primary mt-2" role="status">
                                    <span class="visually-hidden">Loading...</span>
                                </div>
                            </div>
                        </div>
                    <?php else: ?>
                        <!-- If no ride is active on load, show the no active ride message -->
                        <div class="card shadow-sm">
                            <div class="card-body text-center p-5">
                                <div class="mb-4">
                                    <i class="fas fa-car text-muted" style="font-size: 3rem;"></i>
                                </div>
                                <h3 class="h4 mb-3">No Active Rides</h3>
                                <p class="text-muted mb-4">You don't have any ongoing rides at the moment.</p>
                                <a href="main_page.php" class="btn btn-primary">
                                    <i class="fas fa-plus me-2"></i>Book a New Ride
                                </a>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </main>

    <!-- JavaScript files -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="./assets/javascript/activtiy_activenow_page.js?v=1.2"></script>
</body>
</html>