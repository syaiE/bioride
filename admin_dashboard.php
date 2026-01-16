<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - BioRide</title>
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
            <li class="active"><a href="admin_dashboard.php"><i class="fas fa-tachometer-alt me-2"></i>Dashboard</a></li>
            <li><a href="admin_drivers.php"><i class="fas fa-user-shield me-2"></i>Manage Drivers</a></li>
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
             <h2 class="mb-0">Dashboard Overview</h2>
             <i id="sidebar-toggle" class="fas fa-bars"></i>
        </div>

        <!-- Statistics Cards -->
        <div class="row">
            <div class="col-lg-3 col-md-6"><div class="stat-card" style="background: linear-gradient(45deg, #0d6efd, #0dcaf0);"><div class="icon"><i class="fas fa-users"></i></div><div class="info"><h5>Total Customers</h5><h2 id="total-customers">-</h2></div></div></div>
            <div class="col-lg-3 col-md-6"><div class="stat-card" style="background: linear-gradient(45deg, #6610f2, #6f42c1);"><div class="icon"><i class="fas fa-user-shield"></i></div><div class="info"><h5>Total Drivers</h5><h2 id="total-drivers">-</h2></div></div></div>
            <div class="col-lg-3 col-md-6"><div class="stat-card" style="background: linear-gradient(45deg, #198754, #20c997);"><div class="icon"><i class="fas fa-route"></i></div><div class="info"><h5>Completed Rides</h5><h2 id="completed-rides">-</h2></div></div></div>
            <div class="col-lg-3 col-md-6"><div class="stat-card" style="background: linear-gradient(45deg, #ffc107, #fd7e14);"><div class="icon"><i class="fas fa-dollar-sign"></i></div><div class="info"><h5>Total Revenue</h5><h2 id="total-revenue">-</h2></div></div></div>
        </div>

        <div class="row mt-4">
            <!-- Driver Statistics -->
            <div class="col-lg-5 mb-4 mb-lg-0">
                <div class="card card-main">
                    <div class="card-header"><i class="fas fa-chart-pie me-2"></i>Driver Statistics</div>
                    <div class="card-body d-flex align-items-center justify-content-center">
                        <canvas id="driverDoughnutChart"></canvas>
                    </div>
                </div>
            </div>
            
            <!-- Pending Drivers -->
            <div class="col-lg-7">
                 <div class="card card-main">
                    <div class="card-header d-flex justify-content-between">
                       <span><i class="fas fa-user-clock me-2"></i>Pending Driver Approvals</span>
                       <span id="pending-drivers-count" class="badge bg-light text-dark">-</span>
                    </div>
                    <div class="card-body p-0">
                        <ul class="list-group list-group-flush" id="pending-drivers-list">
                            <li class="list-group-item text-center p-5">Loading...</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="assets/javascript/admin_dashboard.js"></script>
</body>
</html>