<?php
$page_title = 'Bioride-Driver';
require_once 'driver_auth.php'; // Authenticate the driver

// --- 1. FETCH EARNINGS SUMMARY DATA ---

// Today's Earnings
$stmt_today = $conn->prepare("SELECT SUM(fare) AS total FROM ride_requests WHERE driver_id = ? AND status = 'completed' AND DATE(completed_at) = CURDATE()");
$stmt_today->bind_param("i", $driver_id);
$stmt_today->execute();
$today_earnings = $stmt_today->get_result()->fetch_assoc()['total'] ?? 0;
$stmt_today->close();

// This Week's Earnings (Assuming week starts on Monday)
$stmt_week = $conn->prepare("SELECT SUM(fare) AS total FROM ride_requests WHERE driver_id = ? AND status = 'completed' AND YEARWEEK(completed_at, 1) = YEARWEEK(CURDATE(), 1)");
$stmt_week->bind_param("i", $driver_id);
$stmt_week->execute();
$week_earnings = $stmt_week->get_result()->fetch_assoc()['total'] ?? 0;
$stmt_week->close();

// Total Earnings
$stmt_total = $conn->prepare("SELECT SUM(fare) AS total FROM ride_requests WHERE driver_id = ? AND status = 'completed'");
$stmt_total->bind_param("i", $driver_id);
$stmt_total->execute();
$total_earnings = $stmt_total->get_result()->fetch_assoc()['total'] ?? 0;
$stmt_total->close();


// --- 2. FETCH RIDE HISTORY LIST ---
// First, let's check what statuses exist in the database for this driver
$status_check = $conn->prepare("SELECT DISTINCT status FROM ride_requests WHERE driver_id = ?");
$status_check->bind_param("i", $driver_id);
$status_check->execute();
$status_result = $status_check->get_result();
$existing_statuses = [];
while ($row = $status_result->fetch_assoc()) {
    $existing_statuses[] = $row['status'];
}
$status_check->close();

// Debug: Print existing statuses (remove this in production)
//echo "<pre>Existing statuses: " . print_r($existing_statuses, true) . "</pre>";

$history_rides = [];
$stmt_history = $conn->prepare(
    "SELECT r.*, u.user_firstname, u.user_lastname
     FROM ride_requests r
     JOIN user_account_data u ON r.user_id = u.id
     WHERE r.driver_id = ? AND (r.status IN ('completed', 'cancelled') OR r.cancelled_at IS NOT NULL)
     ORDER BY COALESCE(r.completed_at, r.cancelled_at, r.created_at) DESC"
);
$stmt_history->bind_param("i", $driver_id);
$stmt_history->execute();
$result = $stmt_history->get_result();
if ($result->num_rows > 0) {
    $history_rides = $result->fetch_all(MYSQLI_ASSOC);
}
$stmt_history->close();

$completed_rides = [];
$cancelled_rides = [];
foreach ($history_rides as $ride) {
    // Check if ride is cancelled either by status or by having a cancelled_at timestamp
    if ($ride['status'] == 'cancelled' || !empty($ride['cancelled_at'])) {
        $cancelled_rides[] = $ride;
    } elseif ($ride['status'] == 'completed') {
        $completed_rides[] = $ride;
    }
}

require_once 'driver_header.php'; // Include the header
?>

<!-- Start of Ride History Page Content -->
<div class="container-fluid">
    <h2 class="mb-4">Your Earnings & History</h2>

    <!-- Earnings Summary Cards -->
    <div class="row">
        <div class="col-md-4 mb-4">
            <div class="card summary-card shadow-sm text-center h-100">
                <div class="card-body">
                    <div class="icon-circle bg-primary text-white mb-3"><i class="fas fa-calendar-day"></i></div>
                    <h6 class="card-subtitle mb-2 text-muted">Today's Earnings</h6>
                    <h3 class="card-title">RM <?php echo number_format($today_earnings, 2); ?></h3>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-4">
            <div class="card summary-card shadow-sm text-center h-100">
                <div class="card-body">
                    <div class="icon-circle bg-success text-white mb-3"><i class="fas fa-calendar-week"></i></div>
                    <h6 class="card-subtitle mb-2 text-muted">This Week's Earnings</h6>
                    <h3 class="card-title">RM <?php echo number_format($week_earnings, 2); ?></h3>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-4">
            <div class="card summary-card shadow-sm text-center h-100">
                <div class="card-body">
                    <div class="icon-circle bg-info text-white mb-3"><i class="fas fa-wallet"></i></div>
                    <h6 class="card-subtitle mb-2 text-muted">Total Earnings</h6>
                    <h3 class="card-title">RM <?php echo number_format($total_earnings, 2); ?></h3>
                </div>
            </div>
        </div>
    </div>

    <!-- START: RIDE HISTORY WITH TABS -->
    <div class="card shadow-sm mt-4">
        <div class="card-header">
            <!-- Tab Navigation -->
            <ul class="nav nav-tabs card-header-tabs" id="historyTabs" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="completed-tab" data-bs-toggle="tab" data-bs-target="#completed" type="button" role="tab">
                        <i class="fas fa-check-circle me-2 text-success"></i>Completed (<?php echo count($completed_rides); ?>)
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="cancelled-tab" data-bs-toggle="tab" data-bs-target="#cancelled" type="button" role="tab">
                        <i class="fas fa-times-circle me-2 text-danger"></i>Cancelled (<?php echo count($cancelled_rides); ?>)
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
                        <div class="alert alert-light text-center">You have no completed rides yet.</div>
                    <?php else: ?>
                        <div class="list-group">
                            <?php foreach ($completed_rides as $ride): ?>
                                <div class="list-group-item history-ride-item completed">
                                    <div class="row align-items-center">
                                        <div class="col-md-6">
                                            <h5 class="mb-1">To: <?php echo htmlspecialchars($ride['dropoff_location']); ?></h5>
                                            <p class="mb-1 text-muted small">From: <?php echo htmlspecialchars($ride['pickup_location']); ?></p>
                                        </div>
                                        <div class="col-md-3 text-md-center">
                                            <p class="mb-0"><strong>Date:</strong> <?php echo date("M d, Y", strtotime($ride['completed_at'])); ?></p>
                                        </div>
                                        <div class="col-md-3 text-md-end">
                                            <p class="mb-0 fs-5"><strong>RM <?php echo number_format($ride['fare'], 2); ?></strong></p>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Cancelled Rides Pane -->
                <div class="tab-pane fade" id="cancelled" role="tabpanel">
                    <?php if (empty($cancelled_rides)): ?>
                        <div class="alert alert-light text-center">You have no cancelled rides.</div>
                    <?php else: ?>
                        <div class="list-group">
                            <?php foreach ($cancelled_rides as $ride): ?>
                                <div class="list-group-item history-ride-item cancelled">
                                    <div class="row align-items-center">
                                        <div class="col-md-6">
                                            <h5 class="mb-1 text-muted">To: <?php echo htmlspecialchars($ride['dropoff_location']); ?></h5>
                                            <p class="mb-1 text-muted small">From: <?php echo htmlspecialchars($ride['pickup_location']); ?></p>
                                            <?php if (!empty($ride['cancel_reason'])): ?>
                                                <p class="mb-0 small">
                                                    <span class="badge bg-secondary">Reason: <?php echo htmlspecialchars($ride['cancel_reason']); ?></span>
                                                </p>
                                            <?php endif; ?>
                                            <?php if (!empty($ride['cancelled_by'])): ?>
                                                <p class="mb-0 small text-muted">
                                                    Cancelled by: <?php echo htmlspecialchars($ride['cancelled_by']); ?>
                                                </p>
                                            <?php endif; ?>
                                        </div>
                                        <div class="col-md-3 text-md-center">
                                            <p class="mb-0"><strong>Cancelled:</strong> 
                                                <?php 
                                                    if (!empty($ride['cancelled_at'])) {
                                                        echo date("M d, Y", strtotime($ride['cancelled_at']));
                                                    } else {
                                                        echo date("M d, Y", strtotime($ride['created_at']));
                                                    }
                                                ?>
                                            </p>
                                        </div>
                                        <div class="col-md-3 text-md-end">
                                            <span class="badge bg-danger">Cancelled</span>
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
    <!-- END: RIDE HISTORY WITH TABS -->

</div>
<!-- End of Ride History Page Content -->

<?php
require_once 'driver_footer.php'; // Include the footer
?>