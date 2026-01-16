<?php
session_start();

// Security Check: Ensure admin is logged in
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}

// Security Feature: Generate CSRF token for this session if it doesn't exist
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <!-- Security Feature: CSRF Token for JavaScript to use in secure requests -->
    <meta name="csrf-token" content="<?php echo $_SESSION['csrf_token']; ?>">
    
    <title>Manage Drivers - BioRide Admin</title>
    
    <!-- External CSS Libraries -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Your Custom CSS (path corrected to go up one level from /admin/) -->
    <link rel="stylesheet" href="assets/css/admin.css">
</head>
<body>

<!-- This wrapper is essential for the sidebar layout to work correctly -->
<div id="wrapper">

    <!-- Sidebar Navigation -->
    <nav id="sidebar">
        <div class="sidebar-header">
            <img src="assets/css/pic/bioride_logo.png" alt="BioRide Logo" class="bioride-logo">
            <h3>BioRide Admin</h3>
        </div>
        <ul class="list-unstyled components">
            <li><a href="admin_dashboard.php"><i class="fas fa-tachometer-alt me-2"></i>Dashboard</a></li>
            <li class="active"><a href="admin_drivers.php"><i class="fas fa-user-shield me-2"></i>Manage Drivers</a></li>
            <li><a href="admin_documents.php"><i class="fas fa-file-alt me-2"></i>Manage Documents</a></li>
            <li><a href="admin_rides.php"><i class="fas fa-route me-2"></i>Ride History</a></li>
            <li><a href="admin_passengers.php"><i class="fas fa-users me-2"></i>Manage Customers</a></li>
            <li>
                <form method="POST" action="logout.php" class="logout-form">
                    <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
                    <button type="submit" class="btn-link-style">
                        <i class="fas fa-sign-out-alt me-2"></i>Logout
                    </button>
                </form>
            </li>
        </ul>
    </nav>

    <!-- Main Page Content -->
    <div id="content">
        <div class="content-header">
             <h2 class="mb-0">Manage Drivers</h2>
             <i id="sidebar-toggle" class="fas fa-bars"></i>
        </div>

        <div class="card card-main">
            <div class="card-header d-flex justify-content-between align-items-center">
                <!-- Tab Navigation to filter drivers -->
                <ul class="nav nav-tabs card-header-tabs" id="driver-tabs">
                    <li class="nav-item">
                        <a class="nav-link active" data-status="pending" href="#">Pending</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" data-status="approved" href="#">Approved</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" data-status="rejected" href="#">Rejected</a>
                    </li>
                </ul>
                <!-- Live Search Bar -->
                <div class="w-50">
                    <input type="text" id="search-input" class="form-control" placeholder="Search by name...">
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead>
                            <tr>
                                <th>Driver Name</th>
                                <th>Contact</th>
                                <th>Vehicle</th>
                                <th>Registered On</th>
                                <th class="text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody id="drivers-table-body">
                            <!-- This table body will be populated dynamically by admin_drivers.js -->
                            <tr>
                                <td colspan="5" class="text-center p-5">
                                    <div class="spinner-border text-primary" role="status">
                                        <span class="visually-hidden">Loading...</span>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div> <!-- End of #content -->

</div> <!-- End of #wrapper -->


<!-- MODALS SECTION for Secure Actions -->

<!-- Generic Confirmation Modal (Approve/Reject/Suspend) -->
<div class="modal fade" id="confirmationModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="confirmationModalTitle">Confirm Action</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p id="confirmationModalBody"></p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" id="confirmActionButton">Confirm</button>
            </div>
        </div>
    </div>
</div>

<!-- High-Security Delete Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title">Confirm Permanent Deletion</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>This action is irreversible. To confirm, please type the driver's full name, "<strong id="driverNameToDelete"></strong>", in the box below.</p>
                <input type="text" class="form-control" id="deleteConfirmationInput" placeholder="Type name to confirm">
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-danger" id="confirmDeleteButton" disabled>Permanently Delete</button>
            </div>
        </div>
    </div>
</div>


<!-- External JavaScript Libraries -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<!-- Your Custom JavaScript (path corrected) -->
<script src="assets/javascript/admin_drivers.js"></script>

</body>
</html>