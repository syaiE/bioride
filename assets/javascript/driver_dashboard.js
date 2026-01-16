// Initialize map variable
let map;
let directionsService;
let directionsRenderer;
let pickupMarker;
let dropoffMarker;

// Initialize the map
function initMap() {
    // Default center (will be updated based on user location or ride locations)
    const defaultCenter = { lat: 1.5435, lng: 103.6839 }; // Johor, Malaysia
    
    // Create the map
    map = new google.maps.Map(document.getElementById("map"), {
        zoom: 13,
        center: defaultCenter,
        mapTypeControl: false,
        streetViewControl: false,
        fullscreenControl: true,
        zoomControl: true,
        styles: [
            {
                featureType: "poi",
                elementType: "labels",
                stylers: [{ visibility: "off" }]
            }
        ]
    });

    // Initialize directions service and renderer
    directionsService = new google.maps.DirectionsService();
    directionsRenderer = new google.maps.DirectionsRenderer({
        map: map,
        suppressMarkers: false,
        polylineOptions: {
            strokeColor: '#2563eb',
            strokeWeight: 5,
            strokeOpacity: 0.8
        }
    });

    // Try to get user's current location
    if (navigator.geolocation) {
        navigator.geolocation.getCurrentPosition(
            (position) => {
                const userLocation = {
                    lat: position.coords.latitude,
                    lng: position.coords.longitude
                };
                map.setCenter(userLocation);
                
                // Add a marker for driver's current location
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
            },
            (error) => {
                console.log("Geolocation failed: " + error.message);
            }
        );
    }

    // If there's a current ride, show it on the map
    if (typeof currentRideData !== 'undefined' && currentRideData) {
        showRideOnMap(currentRideData);
    }
}

// Function to show ride locations on map
function showRideOnMap(rideData) {
    // Clear existing markers and directions
    clearMapElements();

    // Use the Geocoding API to convert addresses to coordinates
    const geocoder = new google.maps.Geocoder();
    
    // Geocode pickup location
    geocoder.geocode({ address: rideData.pickup }, (results, status) => {
        if (status === "OK" && results[0]) {
            const pickupLocation = results[0].geometry.location;
            
            // Create pickup marker
            pickupMarker = new google.maps.Marker({
                position: pickupLocation,
                map: map,
                title: "Pickup Location",
                label: {
                    text: "P",
                    color: "white",
                    fontWeight: "bold"
                },
                icon: {
                    path: google.maps.SymbolPath.BACKWARD_CLOSED_ARROW,
                    scale: 6,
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
            geocoder.geocode({ address: rideData.dropoff }, (results, status) => {
                if (status === "OK" && results[0]) {
                    const dropoffLocation = results[0].geometry.location;
                    
                    // Create dropoff marker
                    dropoffMarker = new google.maps.Marker({
                        position: dropoffLocation,
                        map: map,
                        title: "Dropoff Location",
                        label: {
                            text: "D",
                            color: "white",
                            fontWeight: "bold"
                        },
                        icon: {
                            path: google.maps.SymbolPath.FORWARD_CLOSED_ARROW,
                            scale: 6,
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

                    // Draw route between pickup and dropoff
                    calculateAndDisplayRoute(pickupLocation, dropoffLocation);
                    
                    // Adjust map bounds to show both markers
                    const bounds = new google.maps.LatLngBounds();
                    bounds.extend(pickupLocation);
                    bounds.extend(dropoffLocation);
                    map.fitBounds(bounds);
                    
                    // Add some padding to the bounds
                    const padding = { top: 50, right: 50, bottom: 50, left: 50 };
                    map.fitBounds(bounds, padding);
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
                
                // Update UI with route information if elements exist
                if (document.getElementById('route-duration')) {
                    document.getElementById('route-duration').textContent = duration;
                }
                if (document.getElementById('route-distance')) {
                    document.getElementById('route-distance').textContent = distance;
                }
            } else {
                console.error("Directions request failed due to " + status);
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

// Function to refresh map for new available rides
function showAvailableRides(rides) {
    clearMapElements();
    
    rides.forEach((ride, index) => {
        const geocoder = new google.maps.Geocoder();
        
        // Only show first 5 rides to avoid overcrowding
        if (index < 5) {
            geocoder.geocode({ address: ride.pickup }, (results, status) => {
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
                }
            });
        }
    });
}

// Auto-refresh map position if driver is moving
function updateDriverLocation() {
    if (navigator.geolocation) {
        navigator.geolocation.watchPosition(
            (position) => {
                const newLocation = {
                    lat: position.coords.latitude,
                    lng: position.coords.longitude
                };
                
                // Update driver location in database (optional)
                // You can make an AJAX call here to update driver's location
                
                // Only recenter if no active ride
                if (!currentRideData) {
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

// Call this when page loads
document.addEventListener('DOMContentLoaded', function() {
    // Start watching driver location
    updateDriverLocation();
});