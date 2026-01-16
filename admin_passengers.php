<?php
session_start();
if (!isset($_SESSION['admin_id'])) { header("Location: admin_login.php"); exit(); }
if (empty($_SESSION['csrf_token'])) { $_SESSION['csrf_token'] = bin2hex(random_bytes(32)); }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo $_SESSION['csrf_token']; ?>">
    <title>Manage Customers - BioRide</title>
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
            <li><a href="admin_rides.php"><i class="fas fa-route me-2"></i>Ride History</a></li>
            <li class="active"><a href="admin_passengers.php"><i class="fas fa-users me-2"></i>Manage Customers</a></li>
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
    <!-- Page Content -->
    <div id="content">
        <div class="content-header">
             <h2 class="mb-0">Manage Customers</h2>
             <i id="sidebar-toggle" class="fas fa-bars"></i>
        </div>
        <div class="card card-main">
            <div class="card-header table-header d-flex justify-content-end">
                <div class="w-50">
                    <input type="text" id="search-input" class="form-control" placeholder="Search by name...">
                </div>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Customer Name</th>
                                <th>Contact</th>
                                <th>Total Rides</th>
                                <th>Status</th>
                                <th>Registered On</th>
                                <th class="text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody id="passengers-table-body"></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/javascript/admin_passengers.js"></script>
</body>
</html>