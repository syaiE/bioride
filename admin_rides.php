<?php
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo $_SESSION['csrf_token']; ?>">
    <title>Manage Rides - BioRide Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/admin.css">
</head>
<body>
<div id="wrapper">

    <!-- Sidebar Navigation -->
    <nav id="sidebar">
        <div class="sidebar-header">
            <img src="assets/css/pic/bioride_logo.png" alt="BioRide Logo" class="bioride-logo">
            <h3>BioRide Admin</h3>
        </div>
        <ul class="list-unstyled components">
            <li><a href="admin_dashboard.php"><i class="fas fa-tachometer-alt me-2"></i>Dashboard</a></li>
            <li><a href="admin_drivers.php"><i class="fas fa-user-shield me-2"></i>Manage Drivers</a></li>
            <li><a href="admin_documents.php"><i class="fas fa-file-alt me-2"></i>Manage Documents</a></li>
            <li class="active"><a href="admin_rides.php"><i class="fas fa-route me-2"></i>Ride History</a></li>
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

    <div id="content">
        <div class="content-header"><h2 class="mb-0">Ride History & Management</h2><i id="sidebar-toggle" class="fas fa-bars"></i></div>
        
        <!-- NEW Filter Bar -->
        <div class="filter-bar">
            <div class="input-group">
                <span class="input-group-text"><i class="fas fa-search"></i></span>
                <input type="text" id="search-input" class="form-control" placeholder="Search customer or driver...">
            </div>
            <div class="input-group">
                <span class="input-group-text">From:</span>
                <input type="date" id="start-date" class="form-control">
            </div>
            <div class="input-group">
                <span class="input-group-text">To:</span>
                <input type="date" id="end-date" class="form-control">
            </div>
            <button class="btn btn-primary" id="filter-btn">Filter</button>
        </div>

        <div class="card card-main">
            <div class="card-header table-header">
                <ul class="nav nav-tabs card-header-tabs" id="ride-tabs">
                    <li class="nav-item"><a class="nav-link active" data-status="all" href="#">All Rides</a></li>
                    <li class="nav-item"><a class="nav-link" data-status="pending" href="#">Pending</a></li>
                    <li class="nav-item"><a class="nav-link" data-status="in_progress" href="#">Ongoing</a></li>
                    <li class="nav-item"><a class="nav-link" data-status="completed" href="#">Completed</a></li>
                    <li class="nav-item"><a class="nav-link" data-status="cancelled" href="#">Cancelled</a></li>
                </ul>
            </div>
            <div class="card-body p-0"><div class="table-responsive"><table class="table table-hover align-middle mb-0">
                <thead><tr>
                    <th>Customer & Driver</th><th>Route</th><th>Fare</th><th>Status</th><th>Date</th><th class="text-end">Actions</th>
                </tr></thead>
                <tbody id="rides-table-body"></tbody>
            </table></div></div>
        </div>
    </div>
</div>

<!-- Edit Ride Modal -->
<div class="modal fade" id="editRideModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="editRideForm">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Ride Details</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" id="edit-ride-id">
                    <div class="mb-3">
                        <label for="edit-fare" class="form-label">Fare (RM)</label>
                        <input type="number" step="0.01" class="form-control" id="edit-fare" required>
                    </div>
                    <div class="mb-3">
                        <label for="edit-status" class="form-label">Status</label>
                        <select class="form-select" id="edit-status" required>
                            <option value="pending">Pending</option>
                            <option value="accepted">Accepted</option>
                            <option value="in_progress">In Progress</option>
                            <option value="completed">Completed</option>
                            <option value="cancelled">Cancelled</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Save Changes</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/javascript/admin_rides.js"></script>
</body>
</html>