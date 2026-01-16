<?php
session_start();
include 'conn.php';

if (!isset($_SESSION['user_email'])) {
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book a Ride - BioRide</title>
    <link rel="stylesheet" href="assets/css/main_page.css">
    <link rel="stylesheet" href="assets/css/map.css">
    <link rel="stylesheet" href="assets/css/booking.css">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY==" crossorigin=""/>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/leaflet.locatecontrol/dist/L.Control.Locate.min.css" />
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar">
        <div class="logo">
            <img id="logo-image" src="assets/css/pic/bioride_logo.png" alt="BioRide Logo">
        </div>
        <div class="nav-links" id="nav-links">
            <a href="main_page.php" id="home-button"><i class="fas fa-home"></i> Home</a>
            <a href="message_page.php" id="messages-button"><i class="fas fa-comment"></i> Messages</a>
            <a href="activity_activenow_page.php" id="activity-button"><i class="fas fa-bell"></i> Activity</a>
            <a href="wallet_page.php" id="wallet-button"><i class="fas fa-wallet"></i> Wallet</a>
            <a href="settings_page.php" id="settings-button"><i class="fas fa-cog"></i> Settings</a>
        </div>
        <div class="profile">
            <img src="<?php echo $_SESSION['user_profile_pic']; ?>" alt="Profile" id="profile-pic">
            <div class="header-right">
                <button id="hamburger-menu" aria-label="Menu">
                    <span></span>
                    <span></span>
                    <span></span>
                </button>
            </div>
            <div class="profile-dropdown" id="profile-dropdown">
                <div class="profile-info">
                    <img src="<?php echo $_SESSION['user_profile_pic']; ?>" alt="<?php echo $_SESSION['user_username']; ?>">
                    <div>
                        <h3><?php echo $_SESSION['user_username']; ?></h3>
                        <p><?php echo $_SESSION['user_email']; ?></p>
                    </div>
                </div>
                <ul>
                    <li><a href="settings_page.php" class="settings-profile"><i class="fas fa-cog"></i>Settings</a></li>
                    <li>
                    <i class="fas fa-moon"></i> Dark Mode
                    <label class="switch">
                        <input type="checkbox" name="dark-mode-toggle" id="dark-mode-toggle">
                        <span class="slider round"></span>
                    </label>
                    </li>
                    <li><a href="faq_page.php" class="help-center-profile"><i class="fas fa-question-circle"></i>Help </a></li>
                    <li class="logout-profile" id="logout-profile"><i class="fas fa-sign-out-alt"></i> Logout</li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container-fluid p-0">
        <div class="row g-0">
            <!-- Map Section -->
            <div class="col-lg-8 map-container">
                <div id="map"></div>
                <div class="map-overlay">
                    <div class="location-search">
                        <div class="input-group">
                            <span class="input-group-text"><i class="fas fa-search"></i></span>
                            <input type="text" id="searchInput" class="form-control" placeholder="Search location...">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Booking Form Section -->
            <div class="col-lg-4 booking-form-container">
                <div class="booking-form">
                    <h2 class="mb-4">Book a Ride</h2>
                    
                    <form id="bookingForm">
                        <!-- Pickup Location -->
                        <div class="form-group mb-3">
                            <label class="form-label">Pickup Location</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-map-marker-alt"></i></span>
                                <input type="text" id="pickupLocation" class="form-control" required>
                                <input type="hidden" id="pickupLat" name="pickup_latitude">
                                <input type="hidden" id="pickupLng" name="pickup_longitude">
                            </div>
                        </div>

                        <!-- Dropoff Location -->
                        <div class="form-group mb-3">
                            <label class="form-label">Dropoff Location</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-map-marker-alt"></i></span>
                                <input type="text" id="dropoffLocation" class="form-control" required>
                                <input type="hidden" id="dropoffLat" name="dropoff_latitude">
                                <input type="hidden" id="dropoffLng" name="dropoff_longitude">
                            </div>
                        </div>

                        <!-- Vehicle Type -->
                        <div class="form-group mb-3">
                            <label class="form-label">Vehicle Type</label>
                            <div class="vehicle-options">
                                <div class="vehicle-option" data-type="standard">
                                    <i class="fas fa-car"></i>
                                    <span>Standard</span>
                                </div>
                                <div class="vehicle-option" data-type="premium">
                                    <i class="fas fa-car-side"></i>
                                    <span>Premium</span>
                                </div>
                                <div class="vehicle-option" data-type="suv">
                                    <i class="fas fa-truck"></i>
                                    <span>SUV</span>
                                </div>
                            </div>
                            <input type="hidden" id="vehicleType" name="vehicle_type" value="standard">
                        </div>

                        <!-- Payment Method -->
                        <div class="form-group mb-3">
                            <label class="form-label">Payment Method</label>
                            <select class="form-select" id="paymentMethod" name="payment_method">
                                <option value="cash">Cash</option>
                                <option value="credit-debit-card">Credit/Debit Card</option>
                                <option value="e-wallet">E-wallet</option>
                                <option value="bioride-wallet">BioRide Wallet</option>
                            </select>
                        </div>

                        <!-- Ride Details -->
                        <div class="ride-details mb-3">
                            <div class="detail-item">
                                <span>Distance:</span>
                                <span id="distance">-- km</span>
                            </div>
                            <div class="detail-item">
                                <span>Duration:</span>
                                <span id="duration">-- min</span>
                            </div>
                            <div class="detail-item">
                                <span>Estimated Fare:</span>
                                <span id="fare">$--</span>
                            </div>
                        </div>

                        <!-- Notes Button -->
                        <button type="button" class="btn btn-outline-primary mb-3 w-100" id="notesButton">
                            Add notes for driver <i class="fas fa-chevron-right"></i>
                        </button>

                        <!-- Book Button -->
                        <button type="submit" class="btn btn-primary btn-lg w-100" id="bookButton">
                            Book Now
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Notes Modal -->
    <div class="modal fade" id="notesModal">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Add Notes for Driver</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p>Got any special requests for the driver? Let 'em know!</p>
                    <textarea class="form-control" id="driverNotes" rows="4" placeholder="Write down your request here... •ᴗ•"></textarea>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-primary" id="saveNotes">Save Notes</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Loading Modal -->
    <div class="modal fade" id="loadingModal" data-bs-backdrop="static">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-body text-center p-4">
                    <div class="spinner-border text-primary mb-3" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                    <h5 id="loadingMessage">Finding nearby drivers...</h5>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://maps.googleapis.com/maps/api/js?key=YOUR_GOOGLE_MAPS_API_KEY&libraries=places"></script>
    <script src="assets/js/booking.js"></script>
    <script src="assets/js/darkmode.js"></script>
</body>
</html> 