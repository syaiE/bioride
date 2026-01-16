<?php
$page_title = 'Ride History';
require_once 'auth.php'; // Use our passenger authentication script
require_once 'user_data.php';
// --- FETCH ALL HISTORICAL RIDES (COMPLETED & CANCELLED) ---
$stmt = $conn->prepare(
    "SELECT r.*, d.user_firstname AS driver_firstname, d.user_lastname AS driver_lastname
     FROM ride_requests r
     LEFT JOIN user_account_data d ON r.driver_id = d.id
     WHERE r.user_id = ? AND r.status IN ('completed', 'cancelled')
     ORDER BY r.created_at DESC"
);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$history_rides = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();

// --- SEPARATE RIDES INTO TWO ARRAYS ---
$completed_rides = [];
$cancelled_rides = [];
foreach ($history_rides as $ride) {
    if ($ride['status'] == 'completed') {
        $completed_rides[] = $ride;
    } else {
        $cancelled_rides[] = $ride;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BioRide</title>
    <link rel="stylesheet" href="assets/css/main_page.css">
    <link rel="stylesheet" href="assets/css/activity_history.css"> <!-- New CSS file -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<!-- START: CORRECTED NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-light bg-light">
        <div class="logo">
            <img id="logo-image" src="assets/css/pic/bioride_logo_light.png" alt="BioRide Logo">
        </div>
        <div class="flex-grow-1 d-flex justify-content-center">
            <div class="nav-links" id="nav-links">
                <a href="main_page.php" id="home-button"><i class="fas fa-home"></i> Home</a>
                <a href="activity_activenow_page.php" id="active-button"><i class="fas fa-bell me-1"></i> Activity</a>
                <a href="wallet_page.php" id="wallet-button"><i class="fas fa-wallet"></i> Wallet</a>
                <a href="activity_history_page.php" id="history-button"><i class="fas fa-history me-1"></i> Ride History</a><li>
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
                        <li><a class="dropdown-item" href="settings_page.php"><i class="fas fa-user-cog me-2"></i>Edit Profile</a>
                        <li><a class="dropdown-item text-danger" href="user_logout.php"><i class="fas fa-sign-out-alt me-2"></i>Logout</a>
                    </ul>
                </div>
            </div>
        </div>
    </nav>

    <main>
        <div class="container-fluid py-3">
            <div class="row">
            
                
                <!-- Main Content -->
                <div class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
                    <h2 class="mt-3 mb-4">Ride History</h2>

                    <div class="card shadow-sm">
                        <div class="card-header">
                            <!-- Tab Navigation -->
                            <ul class="nav nav-tabs card-header-tabs" id="historyTabs" role="tablist">
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link active" id="completed-tab" data-bs-toggle="tab" data-bs-target="#completed" type="button" role="tab">
                                        <i class="fas fa-check-circle me-1 text-success"></i> Completed
                                    </button>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link" id="cancelled-tab" data-bs-toggle="tab" data-bs-target="#cancelled" type="button" role="tab">
                                        <i class="fas fa-times-circle me-1 text-danger"></i> Cancelled
                                    </button>
                                </li>
                            </ul>
                        </div>
                        <div class="card-body">
                            <!-- Tab Content -->
                            <div class="tab-content" id="historyTabsContent">
                                <!-- Completed Rides Pane -->
                                <div class="tab-pane fade show active" id="completed" role="tabpanel">
                                    <?php if (empty($completed_rides)): ?>
                                        <div class="text-center p-5 text-muted">You have no completed rides.</div>
                                    <?php else: ?>
                                        <!-- START: DATE FILTER INPUT -->
                                        <div class="row mb-3">
                                            <div class="col-md-4">
                                                <label for="dateFilter" class="form-label">Filter by Date:</label>
                                                <input type="date" id="dateFilter" class="form-control">
                                            </div>
                                        </div>
                                        <!-- END: DATE FILTER INPUT -->
                                        <div class="list-group list-group-flush history-scroll-container">
                                            <?php foreach ($completed_rides as $ride): ?>
                                                <div class="list-group-item history-item" data-date="<?php echo date("Y-m-d", strtotime($ride['completed_at'])); ?>">
                                                    <div class="row align-items-center">
                                                        <div class="col-2 col-md-1 text-center">
                                                            <i class="fas fa-car-side fa-2x text-primary"></i>
                                                        </div>
                                                        <div class="col-10 col-md-7">
                                                            <h6 class="mb-0"><strong><?php echo htmlspecialchars($ride['dropoff_location']); ?></strong></h6>
                                                            <small class="text-muted">with <?php echo htmlspecialchars($ride['driver_firstname']); ?></small>
                                                        </div>
                                                        <div class="col-6 col-md-2 mt-2 mt-md-0 text-md-center">
                                                            <small class="text-muted d-block">Date</small>
                                                            <strong><?php echo date("d M, Y", strtotime($ride['completed_at'])); ?></strong>
                                                        </div>
                                                        <div class="col-6 col-md-2 mt-2 mt-md-0 text-md-end">
                                                            <small class="text-muted d-block">Amount Paid</small>
                                                            <strong class="text-success">RM <?php echo number_format($ride['fare'], 2); ?></strong>
                                                        </div>
                                                    </div>
                                                </div>
                                            <?php endforeach; ?>
                                        </div>
                                        <div id="no-results-message" class="text-center p-5 text-muted" style="display: none;">
                                            No rides found for the selected date.
                                        </div> 
                                    <?php endif; ?>
                                </div>

                                <!-- Cancelled Rides Pane -->
                                <div class="tab-pane fade" id="cancelled" role="tabpanel">
                                    <?php if (empty($cancelled_rides)): ?>
                                        <div class="text-center p-5 text-muted">You have no cancelled rides.</div>
                                    <?php else: ?>
                                        <div class="list-group list-group-flush">
                                            <?php foreach ($cancelled_rides as $ride): ?>
                                                <div class="list-group-item history-item">
                                                    <div class="row align-items-center">
                                                        <div class="col-1 text-center">
                                                            <i class="fas fa-ban text-danger"></i>
                                                        </div>
                                                        <div class="col-8">
                                                            <h6 class="mb-0 text-muted"><s><?php echo htmlspecialchars($ride['dropoff_location']); ?></s></h6>
                                                        </div>
                                                        <div class="col-3 text-end">
                                                            <small class="text-muted"><?php echo date("d M, Y", strtotime($ride['created_at'])); ?></small>
                                                        </div>
                                                    </div>
                                                </div>
                                            <?php endforeach; ?>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="assets/javascript/activity_history_page.js"></script>
</body>
</html>