// --- GLOBAL GOOGLE MAPS VARIABLES ---
let map;
let directionsService;
let directionsRenderer;
let pickupAutocomplete;
let dropoffAutocomplete;
let pickupMarker;
let dropoffMarker;

// --- INITIALIZE GOOGLE MAPS (This is the function Google's script will call) ---
function initMap() {
    console.log("initMap called");

    const batuPahatCenter = { lat: 1.8548, lng: 102.9324 };
    const batuPahatBounds = { north: 1.95, south: 1.75, west: 102.83, east: 103.03 };

    map = new google.maps.Map(document.getElementById("map"), {
        center: batuPahatCenter,
        zoom: 13,
        disableDefaultUI: true,
        restriction: { latLngBounds: batuPahatBounds, strictBounds: false },
    });

    directionsService = new google.maps.DirectionsService();
    directionsRenderer = new google.maps.DirectionsRenderer({ map: map, suppressMarkers: true, polylineOptions: { strokeColor: '#007bff', strokeWeight: 5 } });

    const pickupInput = document.getElementById('pickupLocation');
    const dropoffInput = document.getElementById('dropoffLocation');
    const autocompleteOptions = { bounds: batuPahatBounds, strictBounds: true };
    
    autocompletePickup = new google.maps.places.Autocomplete(pickupInput, autocompleteOptions);
    autocompleteDropoff = new google.maps.places.Autocomplete(dropoffInput, autocompleteOptions);

    autocompletePickup.addListener('place_changed', () => setMarker('pickup'));
    autocompleteDropoff.addListener('place_changed', () => setMarker('dropoff'));
}

// --- MAP HELPER FUNCTIONS ---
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
            console.warn('Directions request failed: ' + status);
        }
    });
}

// --- UI AND FORM LOGIC (Wrapped in DOMContentLoaded) ---
document.addEventListener('DOMContentLoaded', function () {
    console.log("DOM fully loaded. Attaching UI event listeners.");

    // Booking form submission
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

    // Vehicle type selection
    const vehicleOptions = document.querySelectorAll('.vehicle-option');
    if (vehicleOptions.length > 0) {
        vehicleOptions.forEach(option => {
            option.addEventListener('click', function() {
                document.querySelectorAll('.vehicle-option').forEach(opt => opt.classList.remove('active'));
                this.classList.add('active');
                document.getElementById('vehicleType').value = this.dataset.type;
                calculateAndDisplayRoute(); // Recalculate fare on vehicle change
            });
        });
    }

    // Profile dropdown functionality
    const profilePic = document.getElementById('profile-pic');
    const profileDropdown = document.getElementById('profile-dropdown-miniprofile');
    if (profilePic && profileDropdown) {
        profilePic.addEventListener('click', (e) => {
            e.stopPropagation();
            profileDropdown.classList.toggle('show');
        });
        document.addEventListener('click', (e) => {
            if (!profileDropdown.contains(e.target) && !profilePic.contains(e.target)) {
                profileDropdown.classList.remove('show');
            }
        });
    }
});