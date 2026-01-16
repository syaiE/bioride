// Initialize variables
let map;
let directionsService;
let directionsRenderer;
let pickupAutocomplete;
let dropoffAutocomplete;
let pickupMarker;
let dropoffMarker;
let currentRoute;

// Johor state bounds
const JOHOR_BOUNDS = {
    north: 2.7500, // Northern boundary (near Segamat)
    south: 1.2500, // Southern boundary (near Johor Bahru)
    east: 104.5000, // Eastern boundary (near Mersing)
    west: 102.5000  // Western boundary (near Muar)
};

// Check if location is within Johor
function isWithinJohor(lat, lng) {
    return lat >= JOHOR_BOUNDS.south && 
           lat <= JOHOR_BOUNDS.north && 
           lng >= JOHOR_BOUNDS.west && 
           lng <= JOHOR_BOUNDS.east;
}

// Initialize the map
function initMap() {
    // Johor state bounds
    const johorBounds = new google.maps.LatLngBounds(
        { lat: JOHOR_BOUNDS.south, lng: JOHOR_BOUNDS.west },
        { lat: JOHOR_BOUNDS.north, lng: JOHOR_BOUNDS.east }
    );

    var map = new google.maps.Map(document.getElementById('map'), {
        center: {lat: 1.8500, lng: 103.9333},
        zoom: 9,
        restriction: {
            latLngBounds: johorBounds,
            strictBounds: true
        }
    });

    var directionsService = new google.maps.DirectionsService();
    var directionsRenderer = new google.maps.DirectionsRenderer({ suppressMarkers: false });
    directionsRenderer.setMap(map);

    // Autocomplete for pickup and dropoff with Johor restriction
    var pickupAutocomplete = new google.maps.places.Autocomplete(document.getElementById('pickupLocation'), {
        bounds: johorBounds,
        strictBounds: true,
        componentRestrictions: { country: 'my' }
    });
    var dropoffAutocomplete = new google.maps.places.Autocomplete(document.getElementById('dropoffLocation'), {
        bounds: johorBounds,
        strictBounds: true,
        componentRestrictions: { country: 'my' }
    });

    function drawRouteIfReady() {
        var pickup = document.getElementById('pickupLocation').value;
        var dropoff = document.getElementById('dropoffLocation').value;
        if (pickup && dropoff) {
            directionsService.route({
                origin: pickup,
                destination: dropoff,
                travelMode: google.maps.TravelMode.DRIVING
            }, function(response, status) {
                if (status === 'OK') {
                    directionsRenderer.setDirections(response);
                    var leg = response.routes[0].legs[0];
                    document.getElementById('distance').textContent = leg.distance.text;
                    document.getElementById('duration').textContent = leg.duration.text;
                    // Example fare calculation (customize as needed)
                    var baseFare = 3.0;
                    var perKm = 1.5;
                    var distanceKm = leg.distance.value / 1000;
                    var fare = (baseFare + perKm * distanceKm).toFixed(2);
                    document.getElementById('fare').textContent = 'RM' + fare;
                }
            });
        }
    }

    pickupAutocomplete.addListener('place_changed', function () {
        var place = pickupAutocomplete.getPlace();
        if (!place.geometry) return;
        var location = place.geometry.location;
        if (!isWithinJohor(location.lat(), location.lng())) {
            alert('Please select a location within Johor state');
            document.getElementById('pickupLocation').value = '';
            return;
        }
        document.getElementById('pickupLat').value = location.lat();
        document.getElementById('pickupLng').value = location.lng();
        drawRouteIfReady();
    });

    dropoffAutocomplete.addListener('place_changed', function () {
        var place = dropoffAutocomplete.getPlace();
        if (!place.geometry) return;
        var location = place.geometry.location;
        if (!isWithinJohor(location.lat(), location.lng())) {
            alert('Please select a location within Johor state');
            document.getElementById('dropoffLocation').value = '';
            return;
        }
        document.getElementById('dropoffLat').value = location.lat();
        document.getElementById('dropoffLng').value = location.lng();
        drawRouteIfReady();
    });

    // Allow user to click on map to set pickup/dropoff
    map.addListener('click', function (e) {
        if (!isWithinJohor(e.latLng.lat(), e.latLng.lng())) {
            alert('Please select a location within Johor state');
            return;
        }

        if (!pickupMarker) {
            setPickupMarker(e.latLng);
            document.getElementById('pickupLat').value = e.latLng.lat();
            document.getElementById('pickupLng').value = e.latLng.lng();
            geocodeLatLng(e.latLng, 'pickupLocation');
        } else if (!dropoffMarker) {
            setDropoffMarker(e.latLng);
            document.getElementById('dropoffLat').value = e.latLng.lat();
            document.getElementById('dropoffLng').value = e.latLng.lng();
            geocodeLatLng(e.latLng, 'dropoffLocation');
        }
        fitMapToMarkers();
        drawRouteIfReady();
    });

    // Try to get user's current location for pickup
    if (navigator.geolocation) {
        navigator.geolocation.getCurrentPosition(function (position) {
            const userLoc = {
                lat: position.coords.latitude,
                lng: position.coords.longitude
            };
            
            if (!isWithinJohor(userLoc.lat, userLoc.lng)) {
                alert('Your current location is outside Johor state. Please select a pickup location within Johor.');
                return;
            }

            map.setCenter(userLoc);
            setPickupMarker(userLoc);
            document.getElementById('pickupLat').value = userLoc.lat;
            document.getElementById('pickupLng').value = userLoc.lng;
            geocodeLatLng(userLoc, 'pickupLocation');
        });
    }
}

function setPickupMarker(location) {
    if (pickupMarker) pickupMarker.setMap(null);
    pickupMarker = new google.maps.Marker({
        position: location,
        map: map,
        icon: "http://maps.google.com/mapfiles/ms/icons/blue-dot.png"
    });
}

function setDropoffMarker(location) {
    if (dropoffMarker) dropoffMarker.setMap(null);
    dropoffMarker = new google.maps.Marker({
        position: location,
        map: map,
        icon: "http://maps.google.com/mapfiles/ms/icons/red-dot.png"
    });
}

function fitMapToMarkers() {
    const bounds = new google.maps.LatLngBounds();
    if (pickupMarker) bounds.extend(pickupMarker.getPosition());
    if (dropoffMarker) bounds.extend(dropoffMarker.getPosition());
    if (!bounds.isEmpty()) map.fitBounds(bounds);
}

function geocodeLatLng(latlng, inputId) {
    const geocoder = new google.maps.Geocoder();
    geocoder.geocode({ location: latlng }, function (results, status) {
        if (status === "OK" && results[0]) {
            document.getElementById(inputId).value = results[0].formatted_address;
        }
    });
}

// Handle vehicle type selection
document.querySelectorAll('.vehicle-option').forEach(option => {
    option.addEventListener('click', () => {
        document.querySelectorAll('.vehicle-option').forEach(opt => opt.classList.remove('active'));
        option.classList.add('active');
        document.getElementById('vehicleType').value = option.dataset.type;
        if (currentRoute) {
            updateRideDetails(currentRoute);
        }
    });
});

// Handle form submission
document.getElementById('bookingForm').addEventListener('submit', function(e) {
    e.preventDefault();

    const pickupLat = document.getElementById('pickupLat').value;
    const pickupLng = document.getElementById('pickupLng').value;
    const dropoffLat = document.getElementById('dropoffLat').value;
    const dropoffLng = document.getElementById('dropoffLng').value;
    const vehicleType = document.getElementById('vehicleType').value;
    const paymentMethod = document.getElementById('paymentMethod').value;
    const fare = document.getElementById('fare').textContent;

    if (!pickupLat || !pickupLng || !dropoffLat || !dropoffLng) {
        alert('Please select both pickup and dropoff locations');
        return;
    }

    // Submit booking request to request_ride.php
    $.ajax({
        url: 'request_ride.php',
        type: 'POST',
        data: {
            pickup_latitude: pickupLat,
            pickup_longitude: pickupLng,
            dropoff_latitude: dropoffLat,
            dropoff_longitude: dropoffLng,
            pickup_location: document.getElementById('pickupLocation').value,
            dropoff_location: document.getElementById('dropoffLocation').value,
            vehicle_type: vehicleType,
            payment_method: paymentMethod,
            fare: fare
        },
        success: function(response) {
            let res;
            try {
                res = typeof response === 'string' ? JSON.parse(response) : response;
            } catch (e) {
                alert('An unexpected error occurred. Please contact support or try again.');
                console.error('Server response was not valid JSON:', response);
                return;
            }
            if (res.success) {
                window.location.href = 'activity_activenow_page.php';
            } else {
                alert(res.message || 'Booking failed. Please try again.');
            }
        },
        error: function() {
            alert('Error booking ride. Please try again.');
        }
    });
});

// Initialize map when Google Maps script loads
window.initMap = initMap;
window.onload = initMap; 