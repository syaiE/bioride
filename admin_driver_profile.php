<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}
// This page requires a driver ID from the URL (e.g., ?id=70)
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: admin_drivers.php");
    exit();
}
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo $_SESSION['csrf_token']; ?>">
    <title>Driver Profile - BioRide</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/admin.css">
</head>
<body>
<div id="wrapper">
    <!-- Sidebar -->
    <nav id="sidebar">
        <!-- Your existing sidebar HTML goes here. Make sure 'Manage Drivers' is the active link if coming from there. -->
        <div class="sidebar-header"><img src="assets/css/pic/bioride_logo.png" alt="BioRide Logo" class="bioride-logo"><h3>BioRide Admin</h3></div>
        <ul class="list-unstyled components">
            <li><a href="admin_dashboard.php"><i class="fas fa-tachometer-alt me-2"></i>Dashboard</a></li>
            <li class="active"><a href="admin_drivers.php"><i class="fas fa-user-shield me-2"></i>Manage Drivers</a></li>
            <li><a href="admin_documents.php"><i class="fas fa-file-alt me-2"></i>Manage Documents</a></li>
            <li><a href="admin_rides.php"><i class="fas fa-route me-2"></i>Ride History</a></li>
            <li><a href="admin_passengers.php"><i class="fas fa-users me-2"></i>Manage Passengers</a></li>
            <li><a href="logout.php"><i class="fas fa-sign-out-alt me-2"></i>Logout</a></li>
        </ul>
    </nav>

    <!-- Page Content -->
    <div id="content">
        <div class="content-header">
             <h2 class="mb-0">Driver Profile & Documents</h2>
             <a href="admin_drivers.php" class="btn btn-outline-primary"><i class="fas fa-arrow-left me-2"></i>Back to Driver List</a>
        </div>
        
        <div class="row">
            <!-- Left Column: Driver Info & Checklist -->
            <div class="col-lg-5">
                <div class="card card-main mb-4">
                    <div class="card-header"><i class="fas fa-user-circle me-2"></i>Driver Information</div>
                    <div class="card-body" id="driver-info-card"> <!-- Loading state here --> </div>
                </div>
                <div class="card card-main">
                    <div class="card-header"><i class="fas fa-tasks me-2"></i>Required Documents Checklist</div>
                    <div class="card-body"><ul class="list-group list-group-flush" id="document-checklist"></ul></div>
                </div>
            </div>

            <!-- Right Column: All Uploaded Documents -->
            <div class="col-lg-7">
                <div class="card card-main">
                    <div class="card-header"><i class="fas fa-folder-open me-2"></i>Uploaded Documents needing Review</div>
                    <div class="card-body"><div class="table-responsive"><table class="table table-hover align-middle">
                        <tbody id="uploaded-documents-list"></tbody>
                    </table></div></div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Add your Image Viewer Modal HTML here from previous steps -->
<div class="modal fade" id="imageModal" ... > ... </div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/javascript/admin_driver_profile.js"></script>
</body>
</html>