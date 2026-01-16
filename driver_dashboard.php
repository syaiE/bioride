<?php
$page_title = 'Bioride-Driver';
require_once 'driver_auth.php'; 

// Fetch the driver's full details from user_account_data
$stmt = $conn->prepare("SELECT * FROM user_account_data WHERE id = ?");
$stmt->bind_param("i", $driver_id);
$stmt->execute();
$driver_details = $stmt->get_result()->fetch_assoc();
$stmt->close();
$driver_online_status = $driver_details['driver_availability']; // From your table structure

// Check for the driver's CURRENT active ride
$current_ride = null;
$stmt_current = $conn->prepare(
    "SELECT r.*, u.user_firstname, u.user_lastname, u.user_email, u.phone 
     FROM ride_requests r 
     JOIN user_account_data u ON r.user_id = u.id 
     WHERE r.driver_id = ? AND r.status IN ('accepted', 'in_progress')"
);
$stmt_current->bind_param("i", $driver_id);
$stmt_current->execute();
$result = $stmt_current->get_result();
if ($result->num_rows > 0) {
    $current_ride = $result->fetch_assoc();
}
$stmt_current->close();

// If no current ride, get available ride requests
$available_requests = [];
if (!$current_ride && $driver_online_status == 'online') {
    $requests_sql = "SELECT r.*, u.user_firstname 
                     FROM ride_requests r 
                     JOIN user_account_data u ON r.user_id = u.id 
                     WHERE r.status = 'pending' AND r.driver_id IS NULL 
                     ORDER BY r.created_at DESC";
    $result = $conn->query($requests_sql);
    if ($result) {
        $available_requests = $result->fetch_all(MYSQLI_ASSOC);
    }
}

// Handle success/error messages
$notification = '';
if (isset($_GET['cancelled']) && $_GET['cancelled'] == '1') {
    $notification = '<div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="fas fa-check-circle me-2"></i>
        <strong>Ride cancelled successfully!</strong> The passenger has been notified.
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>';
} elseif (isset($_GET['error'])) {
    $error_message = '';
    switch ($_GET['error']) {
        case 'cancel_failed':
            $error_message = 'Failed to cancel the ride. Please try again.';
            break;
        case 'invalid_ride':
            $error_message = 'Invalid ride or you do not have permission to cancel this ride.';
            break;
        default:
            $error_message = 'An error occurred. Please try again.';
    }
    $notification = '<div class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="fas fa-exclamation-triangle me-2"></i>
        <strong>Error:</strong> ' . htmlspecialchars($error_message) . '
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>';
}

require_once 'driver_header.php'; // Include the header
?>

<!-- Add custom styles for the map -->
<style>
    #map {
        height: 500px;
        width: 100%;
        border-radius: 10px;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
    }
    
    .map-card {
        margin-bottom: 2rem;
    }
    
    .route-info {
        background-color: #f8f9fa;
        padding: 1rem;
        border-radius: 8px;
        margin-top: 1rem;
    }
    
    .route-info-item {
        display: inline-block;
        margin-right: 2rem;
    }
    
    .route-info-item i {
        color: #0d6efd;
        margin-right: 0.5rem;
    }
    
    @media (max-width: 768px) {
        #map {
            height: 300px;
        }
    }
</style>

<div class="container-fluid">
    <div class="row">
        <!-- Notification Messages -->
        <?php if ($notification): ?>
            <div class="col-12 mb-3">
                <?php echo $notification; ?>
            </div>
        <?php endif; ?>

        <!-- Left Column: Status & Current Ride -->
        <div class="col-lg-4">
            <!-- Status Card -->
            <div class="card shadow-sm mb-4">
                <div class="card-body text-center">
                    <h4 class="card-title">Welcome, <?php echo htmlspecialchars($driver_name); ?>!</h4>
                    <hr>
                    <h5 class="card-title">Your Availability</h5>
                    
                    <form method="POST" action="toggle_availability.php">
                        <input type="hidden" name="current_status" value="<?php echo htmlspecialchars($driver_online_status); ?>">
                        <div class="d-grid">
                            <button type="submit" class="btn btn-lg <?php echo ($driver_online_status == 'online') ? 'btn-danger' : 'btn-success'; ?>">
                                <?php if ($driver_online_status == 'online'): ?>
                                    <i class="fas fa-power-off me-2"></i> Go Offline
                                <?php else: ?>
                                    <i class="fas fa-power-off me-2"></i> Go Online
                                <?php endif; ?>
                            </button>
                        </div>
                    </form>
            
                    <small class="form-text text-muted mt-2 d-block">
                        <?php echo ($driver_online_status == 'online') ? 'You will receive ride requests.' : 'Go online to start receiving requests.'; ?>
                    </small>
                </div>
            </div>

            <!-- Current Ride Card -->
            <?php if ($current_ride): ?>
                <div class="card shadow-sm mb-4 border-primary">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0"><i class="fas fa-car-side me-2"></i>Current Ride Details</h5>
                    </div>
                    <div class="card-body">
                        <p>
                            <strong>Customer:</strong> 
                            <?php echo htmlspecialchars($current_ride['user_firstname'] . ' ' . $current_ride['user_lastname']); ?>
                        </p>
                        <p>
                            <strong>Phone:</strong> 
                            <a href="tel:<?php echo htmlspecialchars($current_ride['phone']); ?>">
                                <?php echo htmlspecialchars($current_ride['phone']); ?>
                            </a>
                        </p>
                        <p>
                            <strong>Pickup:</strong> 
                            <?php echo htmlspecialchars($current_ride['pickup_location']); ?>
                        </p>
                        <p>
                            <strong>Drop:</strong> 
                            <?php echo htmlspecialchars($current_ride['dropoff_location']); ?>
                        </p>
                        
                        <!-- Route Information -->
                        <div class="route-info">
                            <div class="route-info-item">
                                <i class="fas fa-clock"></i>
                                <strong>Duration:</strong> <span id="route-duration">Calculating...</span>
                            </div>
                            <div class="route-info-item">
                                <i class="fas fa-route"></i>
                                <strong>Distance:</strong> <span id="route-distance">Calculating...</span>
                            </div>
                        </div>
                    
                        <hr>
                    
                        <!-- STATE 1: Ride is 'accepted', waiting for driver to arrive -->
                        <?php if ($current_ride['status'] == 'accepted'): ?>
                            <p class="text-muted small">You have accepted this ride. Please proceed to the pickup location and click the button below upon arrival.</p>
                            <form method="POST" action="start_ride_otp.php">
                                <input type="hidden" name="ride_id" value="<?php echo $current_ride['id']; ?>">
                                <div class="d-grid mb-2">
                                    <button type="submit" class="btn btn-success">
                                        <i class="fas fa-paper-plane me-2"></i>Arrived & Send OTP to Passenger
                                    </button>
                                </div>
                            </form>
                            
                            <!-- Cancel Ride Button -->
                            <button type="button" class="btn btn-cancel-ride w-100" data-bs-toggle="modal" data-bs-target="#cancelRideModal">
                                <i class="fas fa-times-circle me-2"></i>Cancel Ride
                            </button>
                    
                        <!-- STATE 2: Ride is 'in_progress', waiting for passenger to verify OTP -->
                        <?php elseif ($current_ride['status'] == 'in_progress'): ?>
                            <div class="alert alert-info text-center">
                                <h5 class="alert-heading">Ride In Progress</h5>
                                <p class="mb-1">Awaiting passenger verification. Please ask them for the OTP sent to their email.</p>
                                <p class="lead mb-0">
                                    <strong>Your OTP for this ride is: <?php echo htmlspecialchars($current_ride['otp_code']); ?></strong>
                                </p>
                            </div>
                        
                            <!-- This form is for when the ride is physically over -->
                            <form method="POST" action="complete_ride.php">
                                <input type="hidden" name="ride_id" value="<?php echo $current_ride['id']; ?>">
                                <div class="d-grid mb-2">
                                    <button type="submit" class="btn btn-primary">Mark Ride as Completed</button>
                                </div>
                            </form>
                            
                            <!-- Cancel Ride Button -->
                            <button type="button" class="btn btn-cancel-ride w-100" data-bs-toggle="modal" data-bs-target="#cancelRideModal">
                                <i class="fas fa-times-circle me-2"></i>Cancel Ride
                            </button>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Cancel Ride Modal -->
                <div class="modal fade" id="cancelRideModal" tabindex="-1" aria-labelledby="cancelRideModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content border-0 shadow-lg">
                            <div class="modal-header bg-danger text-white">
                                <h5 class="modal-title" id="cancelRideModalLabel">
                                    <i class="fas fa-exclamation-triangle me-2"></i>Cancel Ride
                                </h5>
                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <div class="text-center mb-3">
                                    <i class="fas fa-question-circle text-warning" style="font-size: 3rem;"></i>
                                </div>
                                <h6 class="text-center mb-3">Are you sure you want to cancel this ride?</h6>
                                <p class="text-muted text-center small">This action cannot be undone. The passenger will be notified.</p>
                                
                                <form method="POST" action="driver_cancel_ride.php" id="cancelRideForm">
                                    <input type="hidden" name="ride_id" value="<?php echo $current_ride['id']; ?>">
                                    
                                    <div class="mb-3">
                                        <label for="cancel_reason" class="form-label">Reason for cancellation:</label>
                                        <select class="form-select" name="cancel_reason" id="cancel_reason" required>
                                            <option value="">Select a reason...</option>
                                            <option value="Emergency">Emergency</option>
                                            <option value="Vehicle breakdown">Vehicle breakdown</option>
                                            <option value="Unable to locate passenger">Unable to locate passenger</option>
                                            <option value="Passenger not responding">Passenger not responding</option>
                                            <option value="Traffic/Road conditions">Traffic/Road conditions</option>
                                            <option value="Personal reasons">Personal reasons</option>
                                            <option value="Other">Other</option>
                                        </select>
                                    </div>
                                </form>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                                    <i class="fas fa-arrow-left me-2"></i>Keep Ride
                                </button>
                                <button type="submit" form="cancelRideForm" class="btn btn-danger">
                                    <i class="fas fa-times-circle me-2"></i>Cancel Ride
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        </div>

        <!-- Right Column: Map & Available Requests -->
        <div class="col-lg-8">
            <!-- Map Card -->
            <div class="card shadow-sm map-card">
                <div class="card-header bg-white">
                    <h5 class="mb-0">
                        <i class="fas fa-map-marked-alt me-2"></i>
                        <?php echo $current_ride ? 'Current Ride Route' : 'Your Location'; ?>
                    </h5>
                </div>
                <div class="card-body p-0">
                    <div id="map"></div>
                </div>
            </div>

            <!-- Available Requests Card -->
            <div class="card shadow-sm">
                <div class="card-header bg-white">
                    <h5 class="mb-0">Available Ride Requests</h5>
                </div>
                <div class="card-body">
                    <?php if ($current_ride): ?>
                        <div class="alert alert-light text-center">Focus on your current ride. New requests will appear here once you are finished.</div>
                    <?php elseif (empty($available_requests)): ?>
                        <div class="text-center p-5 text-muted">No ride requests available at the moment.</div>
                    <?php else: ?>
                        <div class="list-group">
                            <?php foreach ($available_requests as $request): ?>
                                <div class="list-group-item ride-request-card">
                                    <div class="d-flex w-100 justify-content-between mb-2">
                                        <h6 class="mb-1 text-primary"><?php echo htmlspecialchars($request['user_firstname']); ?></h6>
                                        <small class="text-muted"><?php echo date('g:i A', strtotime($request['created_at'])); ?></small>
                                    </div>
                                    <p class="mb-1"><strong>From:</strong> <?php echo htmlspecialchars($request['pickup_location']); ?></p>
                                    <p class="mb-1"><strong>To:</strong> <?php echo htmlspecialchars($request['dropoff_location']); ?></p>
                                    <div class="mt-3">
                                        <form method="POST" action="accept_ride.php">
                                            <input type="hidden" name="ride_id" value="<?php echo $request['id']; ?>">
                                            <button type="submit" class="btn btn-primary">Accept Ride</button>
                                        </form>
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

<!-- Inline JavaScript for Google Maps -->
<script>
// Initialize map variables
let map;
let directionsService;
let directionsRenderer;
let pickupMarker;
let dropoffMarker;

// Pass PHP data to JavaScript
<?php if ($current_ride): ?>
    const currentRideData = {
        pickup: <?php echo json_encode($current_ride['pickup_location']); ?>,
        dropoff: <?php echo json_encode($current_ride['dropoff_location']); ?>,
        customerName: <?php echo json_encode($current_ride['user_firstname'] . ' ' . $current_ride['user_lastname']); ?>,
        status: <?php echo json_encode($current_ride['status']); ?>
    };
<?php else: ?>
    const currentRideData = null;
<?php endif; ?>

<?php if (!empty($available_requests)): ?>
    const availableRidesData = <?php echo json_encode(array_map(function($ride) {
        return [
            'pickup' => $ride['pickup_location'],
            'dropoff' => $ride['dropoff_location']
        ];
    }, $available_requests)); ?>;
<?php else: ?>
    const availableRidesData = [];
<?php endif; ?>

// Initialize the map (called by Google Maps API)
function initMap() {
    console.log("Driver map initializing...");
    
    // Batu Pahat center and bounds
    const batuPahatCenter = { lat: 1.8548, lng: 102.9324 };
    const batuPahatBounds = { 
        north: 1.95, 
        south: 1.75, 
        west: 102.83, 
        east: 103.03 
    };
    
    // Create the map
    map = new google.maps.Map(document.getElementById("map"), {
        center: batuPahatCenter,
        zoom: 13,
        disableDefaultUI: false,
        restriction: {
            latLngBounds: batuPahatBounds,
            strictBounds: false
        },
        mapTypeControl: false,
        streetViewControl: false,
        fullscreenControl: true,
        zoomControl: true
    });

    // Initialize directions service and renderer
    directionsService = new google.maps.DirectionsService();
    directionsRenderer = new google.maps.DirectionsRenderer({
        map: map,
        suppressMarkers: true,
        polylineOptions: {
            strokeColor: '#2563eb',
            strokeWeight: 5,
            strokeOpacity: 0.8
        }
    });

    // Try to get driver's current location
    if (navigator.geolocation) {
        navigator.geolocation.getCurrentPosition(
            (position) => {
                const userLocation = {
                    lat: position.coords.latitude,
                    lng: position.coords.longitude
                };
                
                // Only use location if within Batu Pahat bounds
                if (userLocation.lat >= batuPahatBounds.south && 
                    userLocation.lat <= batuPahatBounds.north &&
                    userLocation.lng >= batuPahatBounds.west && 
                    userLocation.lng <= batuPahatBounds.east) {
                    
                    map.setCenter(userLocation);
                    
                    // Add driver location marker
                    new google.maps.Marker({
                        position: userLocation,
                        map: map,
                        title: "Your Location",
                        icon: {
                            path: google.maps.SymbolPath.CIRCLE,
                            scale: 10,
                            fillColor: "#4285F4",
                            fillOpacity: 1,
                            strokeColor: "#ffffff",
                            strokeWeight: 2
                        }
                    });
                }
            },
            (error) => {
                console.log("Geolocation failed: " + error.message);
            }
        );
    }

    // If there's a current ride, show it on the map
    if (currentRideData) {
        showRideOnMap(currentRideData);
    } else if (availableRidesData.length > 0) {
        showAvailableRides(availableRidesData);
    }
}

// Function to show ride locations on map
function showRideOnMap(rideData) {
    clearMapElements();

    const geocoder = new google.maps.Geocoder();
    
    // Geocode pickup location
    geocoder.geocode({ address: rideData.pickup + ", Batu Pahat, Johor, Malaysia" }, (results, status) => {
        if (status === "OK" && results[0]) {
            const pickupLocation = results[0].geometry.location;
            
            // Create pickup marker
            pickupMarker = new google.maps.Marker({
                position: pickupLocation,
                map: map,
                title: "Pickup Location",
                icon: {
                    path: google.maps.SymbolPath.BACKWARD_CLOSED_ARROW,
                    scale: 8,
                    fillColor: "#28a745",
                    fillOpacity: 1,
                    strokeColor: "#ffffff",
                    strokeWeight: 2
                }
            });

            // Add info window for pickup
            const pickupInfoWindow = new google.maps.InfoWindow({
                content: `
                    <div style="padding: 10px;">
                        <h6 style="margin: 0 0 5px 0; color: #28a745;">Pickup Location</h6>
                        <p style="margin: 0; font-size: 14px;">${rideData.pickup}</p>
                        ${rideData.customerName ? `<p style="margin: 5px 0 0 0; font-size: 13px;"><strong>Customer:</strong> ${rideData.customerName}</p>` : ''}
                    </div>
                `
            });

            pickupMarker.addListener("click", () => {
                pickupInfoWindow.open(map, pickupMarker);
            });

            // Geocode dropoff location
            geocoder.geocode({ address: rideData.dropoff + ", Batu Pahat, Johor, Malaysia" }, (results, status) => {
                if (status === "OK" && results[0]) {
                    const dropoffLocation = results[0].geometry.location;
                    
                    // Create dropoff marker
                    dropoffMarker = new google.maps.Marker({
                        position: dropoffLocation,
                        map: map,
                        title: "Dropoff Location",
                        icon: {
                            path: google.maps.SymbolPath.FORWARD_CLOSED_ARROW,
                            scale: 8,
                            fillColor: "#dc3545",
                            fillOpacity: 1,
                            strokeColor: "#ffffff",
                            strokeWeight: 2
                        }
                    });

                    // Add info window for dropoff
                    const dropoffInfoWindow = new google.maps.InfoWindow({
                        content: `
                            <div style="padding: 10px;">
                                <h6 style="margin: 0 0 5px 0; color: #dc3545;">Dropoff Location</h6>
                                <p style="margin: 0; font-size: 14px;">${rideData.dropoff}</p>
                            </div>
                        `
                    });

                    dropoffMarker.addListener("click", () => {
                        dropoffInfoWindow.open(map, dropoffMarker);
                    });

                    // Calculate and display route
                    calculateAndDisplayRoute(pickupLocation, dropoffLocation);
                }
            });
        }
    });
}

// Function to calculate and display route
function calculateAndDisplayRoute(origin, destination) {
    directionsService.route(
        {
            origin: origin,
            destination: destination,
            travelMode: google.maps.TravelMode.DRIVING,
            avoidHighways: false,
            avoidTolls: false
        },
        (response, status) => {
            if (status === "OK") {
                directionsRenderer.setDirections(response);
                
                // Get route information
                const route = response.routes[0];
                const duration = route.legs[0].duration.text;
                const distance = route.legs[0].distance.text;
                
                // Update UI with route information
                if (document.getElementById('route-duration')) {
                    document.getElementById('route-duration').textContent = duration;
                }
                if (document.getElementById('route-distance')) {
                    document.getElementById('route-distance').textContent = distance;
                }
                
                // Fit bounds to show entire route
                const bounds = new google.maps.LatLngBounds();
                bounds.extend(origin);
                bounds.extend(destination);
                map.fitBounds(bounds);
                
                // Add padding
                const padding = { top: 50, right: 50, bottom: 50, left: 50 };
                map.fitBounds(bounds, padding);
            } else {
                console.error("Directions request failed: " + status);
            }
        }
    );
}

// Function to clear map elements
function clearMapElements() {
    if (pickupMarker) {
        pickupMarker.setMap(null);
        pickupMarker = null;
    }
    if (dropoffMarker) {
        dropoffMarker.setMap(null);
        dropoffMarker = null;
    }
    if (directionsRenderer) {
        directionsRenderer.setDirections({ routes: [] });
    }
}

// Function to show available rides
function showAvailableRides(rides) {
    clearMapElements();
    const bounds = new google.maps.LatLngBounds();
    const geocoder = new google.maps.Geocoder();
    
    rides.forEach((ride, index) => {
        if (index < 5) { // Limit to 5 rides
            geocoder.geocode({ address: ride.pickup + ", Batu Pahat, Johor, Malaysia" }, (results, status) => {
                if (status === "OK" && results[0]) {
                    const marker = new google.maps.Marker({
                        position: results[0].geometry.location,
                        map: map,
                        title: `Ride Request ${index + 1}`,
                        icon: {
                            url: "https://maps.google.com/mapfiles/ms/icons/yellow-dot.png",
                            scaledSize: new google.maps.Size(40, 40)
                        }
                    });
                    
                    const infoWindow = new google.maps.InfoWindow({
                        content: `
                            <div style="padding: 10px;">
                                <h6 style="margin: 0 0 5px 0;">Ride Request</h6>
                                <p style="margin: 0; font-size: 13px;"><strong>From:</strong> ${ride.pickup}</p>
                                <p style="margin: 0; font-size: 13px;"><strong>To:</strong> ${ride.dropoff}</p>
                            </div>
                        `
                    });
                    
                    marker.addListener("click", () => {
                        infoWindow.open(map, marker);
                    });
                    
                    bounds.extend(results[0].geometry.location);
                    
                    // Fit map to show all markers
                    if (index === Math.min(rides.length - 1, 4)) {
                        map.fitBounds(bounds);
                    }
                }
            });
        }
    });
}

// Auto-refresh driver location
function updateDriverLocation() {
    if (navigator.geolocation) {
        navigator.geolocation.watchPosition(
            (position) => {
                const newLocation = {
                    lat: position.coords.latitude,
                    lng: position.coords.longitude
                };
                
                // Only update if within Batu Pahat bounds and no active ride
                const batuPahatBounds = { north: 1.95, south: 1.75, west: 102.83, east: 103.03 };
                if (newLocation.lat >= batuPahatBounds.south && 
                    newLocation.lat <= batuPahatBounds.north &&
                    newLocation.lng >= batuPahatBounds.west && 
                    newLocation.lng <= batuPahatBounds.east &&
                    !currentRideData) {
                    map.panTo(newLocation);
                }
            },
            (error) => {
                console.log("Location update failed: " + error.message);
            },
            {
                enableHighAccuracy: true,
                maximumAge: 30000,
                timeout: 27000
            }
        );
    }
}

// Start watching driver location when page loads
document.addEventListener('DOMContentLoaded', function() {
    updateDriverLocation();
});
</script>

<!-- Load Google Maps API with Places library - Replace YOUR_API_KEY with your actual API key -->
<script async defer src="https://maps.googleapis.com/maps/api/js?key=AIzaSyC-zP6O8n1euv7OxhQEERRRyV0HaHej8uw&libraries=places&callback=initMap"></script>

<?php
require_once 'driver_footer.php'; // Include the footer
?>