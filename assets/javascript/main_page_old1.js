// --- GLOBAL GOOGLE MAPS VARIABLES ---
let map;
let pickupMarker, dropoffMarker;
let autocompletePickup, autocompleteDropoff;
let directionsService, directionsRenderer;

// --- INITIALIZE GOOGLE MAPS (Called by API script) ---
function initMap() {
    
    // --- START: THE FIX FOR BATU PAHAT AREA ---

    // 1. Define the coordinates for the center of Batu Pahat.
    const batuPahatCenter = { lat: 1.8548, lng: 102.9324 };

    // 2. Define the 'bounding box' to restrict the map view.
    // These coordinates define the South-West and North-East corners of the box.
    const batuPahatBounds = {
        north: 1.95,
        south: 1.75,
        west: 102.83,
        east: 103.03,
    };

    // 3. Initialize the map with the new settings.
    map = new google.maps.Map(document.getElementById("map"), {
        center: batuPahatCenter, // Center the map on Batu Pahat
        zoom: 13,                // A closer zoom level
        disableDefaultUI: true,
        restriction: {           // Restrict panning to within the defined bounds
            latLngBounds: batuPahatBounds,
            strictBounds: false, // Allows slight panning outside, but snaps back
        },
    });

    // --- END: THE FIX FOR BATU PAHAT AREA ---

    directionsService = new google.maps.DirectionsService();
    directionsRenderer = new google.maps.DirectionsRenderer({ map: map, suppressMarkers: true, polylineOptions: { strokeColor: '#007bff', strokeWeight: 5 } });

    const pickupInput = document.getElementById('pickupLocation');
    const dropoffInput = document.getElementById('dropoffLocation');
    
    // We also restrict the autocomplete suggestions to the same bounds.
    const autocompleteOptions = {
        bounds: batuPahatBounds,
        strictBounds: true,
    };
    
    autocompletePickup = new google.maps.places.Autocomplete(pickupInput, autocompleteOptions);
    autocompleteDropoff = new google.maps.places.Autocomplete(dropoffInput, autocompleteOptions);

    autocompletePickup.addListener('place_changed', () => setMarker('pickup'));
    autocompleteDropoff.addListener('place_changed', () => setMarker('dropoff'));
}

// --- MAP HELPER FUNCTIONS (No changes needed here) ---
function setMarker(type) {
    const autocomplete = (type === 'pickup') ? autocompletePickup : autocompleteDropoff;
    const place = autocomplete.getPlace();
    if (!place.geometry || !place.geometry.location) return;

    const location = place.geometry.location;
    const markerConfig = { map, position: location };
    
    if (type === 'pickup') {
        if (pickupMarker) pickupMarker.setMap(null);
        pickupMarker = new google.maps.Marker(markerConfig);
        document.getElementById('pickupLat').value = location.lat();
        document.getElementById('pickupLng').value = location.lng();
    } else {
        if (dropoffMarker) dropoffMarker.setMap(null);
        dropoffMarker = new google.maps.Marker(markerConfig);
        document.getElementById('dropoffLat').value = location.lat();
        document.getElementById('dropoffLng').value = location.lng();
    }

    if (pickupMarker && dropoffMarker) {
        calculateAndDisplayRoute();
    } else {
        map.setCenter(location);
        map.setZoom(16);
    }
}

function calculateAndDisplayRoute() {
    if (!pickupMarker || !dropoffMarker) return;

    directionsService.route({
        origin: pickupMarker.getPosition(),
        destination: dropoffMarker.getPosition(),
        travelMode: google.maps.TravelMode.DRIVING
    }, (response, status) => {
        if (status === 'OK') {
            directionsRenderer.setDirections(response);
            const route = response.routes[0].legs[0];
            const distanceInKm = route.distance.value / 1000;
            const vehicleType = document.getElementById('vehicleType').value;
            const baseRate = (vehicleType === 'suv') ? 2.20 : 1.50;
            const calculatedFare = distanceInKm * baseRate;
            const finalFare = Math.max(calculatedFare, 4.00).toFixed(2);

            document.getElementById('distance').textContent = route.distance.text;
            document.getElementById('duration').textContent = route.duration.text;
            document.getElementById('fare').textContent = 'RM ' + finalFare;
            document.getElementById('fareValue').value = finalFare;
        } else {
            // Silently fail instead of showing an alert for a better UX
            console.warn('Directions request failed: ' + status);
        }
    });
}

// --- UI AND FORM LOGIC (No changes needed here) ---
document.addEventListener('DOMContentLoaded', function () {
    const bookingForm = document.getElementById('bookingForm');
    if (bookingForm) {
        bookingForm.addEventListener('submit', function(e) {
            e.preventDefault();
            const bookButton = document.getElementById('bookButton');
            bookButton.disabled = true;
            bookButton.innerHTML = '<span class="spinner-border spinner-border-sm"></span> Booking...';

            const formData = new FormData(bookingForm);
            fetch('request_ride.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    window.location.href = 'activity_activenow_page.php';
                } else {
                    alert('Booking failed: ' + (data.message || 'Unknown error'));
                    bookButton.disabled = false;
                    bookButton.textContent = 'Book Now';
                }
            })
            .catch(error => {
                console.error('Booking Error:', error);
                alert('An error occurred while booking.');
                bookButton.disabled = false;
                bookButton.textContent = 'Book Now';
            });
        });
    }

    const vehicleOptions = document.querySelectorAll('.vehicle-option');
    if (vehicleOptions.length > 0) {
        vehicleOptions.forEach(option => {
            option.addEventListener('click', function() {
                document.querySelectorAll('.vehicle-option').forEach(opt => opt.classList.remove('active'));
                this.classList.add('active');
                document.getElementById('vehicleType').value = this.dataset.type;
                calculateAndDisplayRoute();
            });
        });
    }
});