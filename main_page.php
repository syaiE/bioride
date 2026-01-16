<?php
require_once 'auth.php';
require_once 'user_data.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BioRide</title>
    <link rel="stylesheet" href="assets/css/main_page.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet">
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

    <!-- This wrapper controls the layout -->
    <div class="main-content-wrapper">
        <div class="row g-0">
            <!-- Map Section -->
            <div class="col-lg-7 map-container-column">
                <div id="map"></div>
            </div>
            <!-- Booking Form Section -->
            <div class="col-lg-5 booking-form-column">
                <div class="booking-form">
                    <h2 class="mb-4">Book a Ride</h2>
                    <form id="bookingForm">
                        <div class="form-group mb-3">
                            <label class="form-label">Pickup Location</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-map-marker-alt"></i></span>
                                <input type="text" id="pickupLocation" name="pickup_location" class="form-control" placeholder="Enter a location" required>
                                <input type="hidden" id="pickupLat" name="pickup_latitude">
                                <input type="hidden" id="pickupLng" name="pickup_longitude">
                            </div>
                        </div>
                        <div class="form-group mb-3">
                            <label class="form-label">Dropoff Location</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-map-marker-alt"></i></span>
                                <input type="text" id="dropoffLocation" name="dropoff_location" class="form-control" placeholder="Enter a location" required>
                                <input type="hidden" id="dropoffLat" name="dropoff_latitude">
                                <input type="hidden" id="dropoffLng" name="dropoff_longitude">
                            </div>
                        </div>
                        <div class="form-group mb-3">
                            <label class="form-label">Vehicle Type</label>
                            <div class="vehicle-options">
                                <div class="vehicle-option active" data-type="standard"><i class="fas fa-car"></i><span>Standard</span></div>
                                <div class="vehicle-option" data-type="suv"><i class="fas fa-truck"></i><span>SUV</span></div>
                            </div>
                            <input type="hidden" id="vehicleType" name="vehicle_type" value="standard">
                        </div>
                        <div class="form-group mb-3">
                            <label class="form-label">Payment Method</label>
                            <select class="form-select" id="paymentMethod" name="payment_method">
                                <option value="cash">Cash</option>
                                <option value="qrcode">QR Code</option>
                            </select>
                        </div>
                        <div class="ride-details mb-3">
                            <div class="detail-item"><span>Distance:</span><span id="distance">-- km</span></div>
                            <div class="detail-item"><span>Duration:</span><span id="duration">-- min</span></div>
                            <div class="detail-item"><span>Estimated Fare:</span><span id="fare">RM --</span></div>
                        </div>
                        <input type="hidden" id="fareValue" name="fare">
                        <button type="submit" class="btn btn-primary btn-lg w-100" id="bookButton">Book Now</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyC-zP6O8n1euv7OxhQEERRRyV0HaHej8uw&libraries=places&callback=initMap" async defer></script>
    <script src="assets/javascript/main_page.js"></script> 
</body>
</html>
