// Initialize the map
var map = L.map('map').setView([1.8500, 102.9333], 13); // Center at Batu Pahat

// Add OpenStreetMap layer
L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    attribution: '© OpenStreetMap contributors'
}).addTo(map);

// Variables to store markers and route
var pickupMarker = null;
var destinationMarker = null;
var routeLine = null;

// Initialize geocoding control
var geocoder = L.Control.Geocoder.nominatim();

// Add geocoding control to map
L.Control.geocoder({
    geocoder: geocoder,
    position: 'topleft',
    placeholder: 'Search location...',
    errorMessage: 'Nothing found.',
    showResultIcons: true,
    collapsed: true
}).addTo(map);

// Get user's current location
function getCurrentLocation() {
    if (navigator.geolocation) {
        navigator.geolocation.getCurrentPosition(function(position) {
            var userLocation = L.latLng(position.coords.latitude, position.coords.longitude);
            map.setView(userLocation, 15);
            
            // Add marker for current location
            L.marker(userLocation, {
                icon: L.divIcon({
                    className: 'current-location-marker',
                    html: '<div class="current-location-pulse"></div>'
                })
            }).addTo(map);
            
            // Set pickup location to current location
            document.getElementById('from').value = position.coords.latitude + ", " + position.coords.longitude;
        });
    }
}

// Handle map click for setting pickup and destination
map.on('click', function(e) {
    var latlng = e.latlng;
    
    // If pickup location is not set, set it
    if (!pickupMarker) {
        pickupMarker = L.marker(latlng, {
            icon: L.divIcon({
                className: 'pickup-marker',
                html: '<div class="marker-pulse"></div>'
            })
        }).addTo(map);
        document.getElementById('from').value = latlng.lat + ", " + latlng.lng;
    }
    // If destination is not set, set it
    else if (!destinationMarker) {
        destinationMarker = L.marker(latlng, {
            icon: L.divIcon({
                className: 'destination-marker',
                html: '<div class="marker-pulse"></div>'
            })
        }).addTo(map);
        document.getElementById('to').value = latlng.lat + ", " + latlng.lng;
        
        // Draw route between points
        drawRoute();
    }
});

// Function to draw route between pickup and destination
function drawRoute() {
    if (pickupMarker && destinationMarker) {
        // Remove existing route if any
        if (routeLine) {
            map.removeLayer(routeLine);
        }
        
        // Get coordinates
        var pickupLatLng = pickupMarker.getLatLng();
        var destLatLng = destinationMarker.getLatLng();
        
        // Use OSRM API to get route
        fetch(`https://router.project-osrm.org/route/v1/driving/${pickupLatLng.lng},${pickupLatLng.lat};${destLatLng.lng},${destLatLng.lat}?overview=full&geometries=geojson`)
            .then(response => response.json())
            .then(data => {
                if (data.routes && data.routes[0]) {
                    var route = data.routes[0];
                    routeLine = L.geoJSON(route.geometry, {
                        style: {
                            color: '#4CAF50',
                            weight: 5,
                            opacity: 0.7
                        }
                    }).addTo(map);
                    
                    // Fit map to show the entire route
                    map.fitBounds(routeLine.getBounds());
                }
            })
            .catch(error => console.error('Error fetching route:', error));
    }
}

// Handle location input changes
document.getElementById('from').addEventListener('change', function() {
    updateMarkerFromInput('from', 'pickup-marker');
});

document.getElementById('to').addEventListener('change', function() {
    updateMarkerFromInput('to', 'destination-marker');
});

// Function to update marker based on input
function updateMarkerFromInput(inputId, markerType) {
    var input = document.getElementById(inputId);
    var coords = input.value.split(',').map(coord => parseFloat(coord.trim()));
    
    if (coords.length === 2 && !isNaN(coords[0]) && !isNaN(coords[1])) {
        var latlng = L.latLng(coords[0], coords[1]);
        
        // Remove existing marker
        if (markerType === 'pickup-marker' && pickupMarker) {
            map.removeLayer(pickupMarker);
        } else if (markerType === 'destination-marker' && destinationMarker) {
            map.removeLayer(destinationMarker);
        }
        
        // Add new marker
        var marker = L.marker(latlng, {
            icon: L.divIcon({
                className: markerType,
                html: '<div class="marker-pulse"></div>'
            })
        }).addTo(map);
        
        if (markerType === 'pickup-marker') {
            pickupMarker = marker;
        } else {
            destinationMarker = marker;
        }
        
        // Update map view
        map.setView(latlng, 15);
        
        // Redraw route if both points are set
        if (pickupMarker && destinationMarker) {
            drawRoute();
        }
    }
}

// Handle form submission
document.getElementById('bookingForm').addEventListener('submit', function(e) {
    e.preventDefault();

    const formData = new FormData(this);

    fetch('booking_process.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.status === 'success') {
            document.getElementById('successPopup').classList.remove('hidden');
            setTimeout(() => {
                window.location.reload();
            }, 2500);
        } else {
            alert('Booking failed: ' + data.message);
        }
    })
    .catch(error => {
        console.error('Error:', error);
    });
});

// Get current location when page loads
document.addEventListener('DOMContentLoaded', function() {
    getCurrentLocation();
});
