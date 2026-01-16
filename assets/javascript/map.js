// Initialize map
let map;
let startMarker;
let endMarker;
let startLocation;
let endLocation;

// Initialize the map when the page loads
document.addEventListener('DOMContentLoaded', function() {
    console.log('DOM Content Loaded');
    
    // Check if map container exists
    const mapContainer = document.getElementById('map');
    if (!mapContainer) {
        console.error('Map container not found!');
        return;
    }
    console.log('Map container found');

    try {
        // Create map instance
        var map = L.map('map').setView([1.8548, 102.9325], 13); // Default to Batu Pahat, Johor coordinates
        console.log('Map initialized');

        // Add OpenStreetMap tiles
        L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            attribution: '&copy; <a href="http://www.openstreetmap.org/copyright">OpenStreetMap</a>'
        }).addTo(map);
        console.log('Map tiles added');

        // Add locate control
        L.control.locate({
            position: 'topleft',
            strings: {
                title: "Show my location"
            }
        }).addTo(map);
        console.log('Locate control added');

        // Initialize geocoder
        const geocoder = L.Control.geocoder({
            defaultMarkGeocode: false,
            placeholder: 'Search for a location...',
            errorMessage: 'Nothing found.'
        }).on('markgeocode', function(e) {
            const bbox = e.geocode.bbox;
            const poly = L.polygon([
                bbox.getSouthEast(),
                bbox.getNorthEast(),
                bbox.getNorthWest(),
                bbox.getSouthWest()
            ]);
            map.fitBounds(poly.getBounds());
        }).addTo(map);
        console.log('Geocoder initialized');

        // Add click event to map
        map.on('click', function(e) {
            const latlng = e.latlng;
            
            // If no start location is set, set it
            if (!startLocation) {
                startLocation = latlng;
                if (startMarker) {
                    map.removeLayer(startMarker);
                }
                startMarker = L.marker(latlng, {
                    icon: L.divIcon({
                        className: 'start-marker',
                        html: '<i class="fas fa-map-marker-alt" style="color: #74C0FC; font-size: 24px;"></i>'
                    })
                }).addTo(map);
                document.getElementById('from').value = `${latlng.lat.toFixed(6)}, ${latlng.lng.toFixed(6)}`;
            }
            // If start location is set but no end location, set end location
            else if (!endLocation) {
                endLocation = latlng;
                if (endMarker) {
                    map.removeLayer(endMarker);
                }
                endMarker = L.marker(latlng, {
                    icon: L.divIcon({
                        className: 'end-marker',
                        html: '<i class="fas fa-map-marker-alt" style="color: #fe3939; font-size: 24px;"></i>'
                    })
                }).addTo(map);
                document.getElementById('to').value = `${latlng.lat.toFixed(6)}, ${latlng.lng.toFixed(6)}`;
            }
        });

        // Add event listeners for location input fields
        document.getElementById('from').addEventListener('focus', function() {
            startLocation = null;
            if (startMarker) {
                map.removeLayer(startMarker);
                startMarker = null;
            }
        });

        document.getElementById('to').addEventListener('focus', function() {
            endLocation = null;
            if (endMarker) {
                map.removeLayer(endMarker);
                endMarker = null;
            }
        });

        // Add event listener for exchange icon
        document.querySelector('.exchange-icon').addEventListener('click', function() {
            if (startLocation && endLocation) {
                const tempLocation = startLocation;
                const tempMarker = startMarker;
                
                startLocation = endLocation;
                endLocation = tempLocation;
                
                startMarker = endMarker;
                endMarker = tempMarker;
                
                document.getElementById('from').value = `${startLocation.lat.toFixed(6)}, ${startLocation.lng.toFixed(6)}`;
                document.getElementById('to').value = `${endLocation.lat.toFixed(6)}, ${endLocation.lng.toFixed(6)}`;
            }
        });
    } catch (error) {
        console.error('Error initializing map:', error);
    }
}); 