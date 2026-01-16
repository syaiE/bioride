document.addEventListener('DOMContentLoaded', function() {
    // --- SETUP & SECURITY ---
    // Read the CSRF token from the meta tag in the HTML file. This is crucial for security.
    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
    const API_URL = 'admin_api_rides.php';

    // --- ELEMENT SELECTORS ---
    const ridesTableBody = document.getElementById('rides-table-body');
    const tabs = document.querySelectorAll('#ride-tabs .nav-link');
    const searchInput = document.getElementById('search-input');
    const startDateInput = document.getElementById('start-date');
    const endDateInput = document.getElementById('end-date');
    const filterBtn = document.getElementById('filter-btn');
    
    // --- MODAL SETUP ---
    // Initialize the Bootstrap Modal object for the "Edit Ride" form
    const editRideModal = new bootstrap.Modal(document.getElementById('editRideModal'));
    const editRideForm = document.getElementById('editRideForm');
    
    // --- STATE MANAGEMENT ---
    let currentStatus = 'all'; // Default tab to show when the page loads

    // --- MAIN DATA FETCHING FUNCTION ---
    async function fetchRides() {
        // Provide immediate visual feedback that data is being loaded
        ridesTableBody.innerHTML = '<tr><td colspan="7" class="text-center p-5"><div class="spinner-border text-primary" role="status"><span class="visually-hidden">Loading...</span></div></td></tr>';
        
        // Gather all filter values
        const searchTerm = searchInput.value;
        const startDate = startDateInput.value;
        const endDate = endDateInput.value;

        // Build the URL with all filter parameters
        const params = new URLSearchParams({
            action: 'get_rides',
            status: currentStatus,
            search: searchTerm,
            start_date: startDate,
            end_date: endDate
        });

        try {
            const response = await fetch(`${API_URL}?${params.toString()}`);
            if (!response.ok) {
                throw new Error(`Server responded with status: ${response.status}`);
            }
            const result = await response.json();
            
            if (result.status === 'success') {
                renderRides(result.data);
            } else {
                ridesTableBody.innerHTML = `<tr><td colspan="7" class="text-center text-danger p-5">${result.message}</td></tr>`;
            }
        } catch (error) {
            console.error('Fetch error:', error);
            ridesTableBody.innerHTML = `<tr><td colspan="7" class="text-center text-danger p-5">Failed to load ride data. Please check the console.</td></tr>`;
        }
    }

    // --- UI RENDERING FUNCTION ---
    function renderRides(rides) {
        ridesTableBody.innerHTML = '';
        if (rides.length === 0) {
            ridesTableBody.innerHTML = '<tr><td colspan="7" class="text-center text-muted p-5">No rides found matching your criteria.</td></tr>';
            return;
        }

        rides.forEach(ride => {
            const row = document.createElement('tr');
            row.id = `ride-row-${ride.ride_id}`;
            const rideDate = new Date(ride.created_at).toLocaleDateString('en-GB');
            
            // Determine the color of the status badge based on ride status
            let statusBadgeClass = '';
            switch(ride.status) {
                case 'completed': statusBadgeClass = 'bg-success'; break;
                case 'in_progress':
                case 'accepted': statusBadgeClass = 'bg-warning text-dark'; break;
                case 'cancelled': statusBadgeClass = 'bg-danger'; break;
                default: statusBadgeClass = 'bg-secondary';
            }
            
            const customerName = `${ride.customer_firstname || ''} ${ride.customer_lastname || ''}`;
            const driverName = ride.driver_firstname ? `${ride.driver_firstname} ${ride.driver_lastname}` : 'N/A';

            row.innerHTML = `
                <td>
                    <strong>${customerName}</strong><br>
                    <small class="text-muted">to ${driverName}</small>
                </td>
                <td>
                    <small>
                        <strong>From:</strong> ${ride.pickup_location}<br>
                        <strong>To:</strong> ${ride.dropoff_location}
                    </small>
                </td>
                <td>RM ${parseFloat(ride.fare || 0).toFixed(2)}</td>
                <td><span class="badge ${statusBadgeClass}">${ride.status.replace(/_/g, ' ')}</span></td>
                <td>${rideDate}</td>
                <td class="text-end">
                    <div class="btn-group">
                        <button class="btn btn-sm btn-outline-primary" title="Edit Ride" onclick="window.showEditModal(${ride.ride_id}, '${ride.fare}', '${ride.status}')">
                            <i class="fas fa-edit"></i>
                        </button>
                        <button class="btn btn-sm btn-outline-danger" title="Delete Ride" onclick="window.deleteRide(${ride.ride_id})">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                </td>
            `;
            ridesTableBody.appendChild(row);
        });
    }

    // --- EVENT LISTENERS ---
    // Handle clicks on the status tabs (All, Ongoing, Completed, etc.)
    tabs.forEach(tab => {
        tab.addEventListener('click', function(e) {
            e.preventDefault();
            tabs.forEach(t => t.classList.remove('active'));
            this.classList.add('active');
            currentStatus = this.getAttribute('data-status');
            fetchRides();
        });
    });

    // Handle clicks on the main "Filter" button
    filterBtn.addEventListener('click', fetchRides);
    
    // Allow searching by pressing "Enter" in the search box
    searchInput.addEventListener('keyup', (event) => {
        if (event.key === 'Enter') {
            fetchRides();
        }
    });

    // Handle the submission of the "Edit Ride" form
    editRideForm.addEventListener('submit', async function(e) {
        e.preventDefault();
        const rideId = document.getElementById('edit-ride-id').value;
        const fare = document.getElementById('edit-fare').value;
        const status = document.getElementById('edit-status').value;

        await performAction('update_ride', { ride_id: rideId, fare: fare, status: status });
        editRideModal.hide();
    });

    // --- ACTION FUNCTIONS (attached to window to be accessible from onclick attributes) ---
    
    // Populates and shows the "Edit Ride" modal
    window.showEditModal = function(rideId, fare, status) {
        document.getElementById('edit-ride-id').value = rideId;
        document.getElementById('edit-fare').value = parseFloat(fare || 0).toFixed(2);
        document.getElementById('edit-status').value = status;
        editRideModal.show();
    };

    // Shows a confirmation and triggers the delete action
    window.deleteRide = async function(rideId) {
        if (!confirm('Are you sure you want to permanently delete this ride record? This cannot be undone.')) return;
        await performAction('delete_ride', { ride_id: rideId });
    };

    // --- CENTRALIZED API CALL FUNCTION (with security) ---
    async function performAction(action, body) {
        try {
            const response = await fetch(`${API_URL}?action=${action}`, {
                method: 'POST',
                headers: { 
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken // Sending the security token
                },
                body: JSON.stringify(body)
            });
            const result = await response.json();
            if (result.status === 'success') {
                fetchRides(); // Refresh the entire table to show the latest data
            } else {
                alert(`Error: ${result.message}`);
            }
        } catch (error) {
            console.error('Action failed:', error);
            alert('An unexpected error occurred. Please try again.');
        }
    }

    // --- INITIAL LOAD ---
    // Fetch the initial list of all rides when the page first loads
    fetchRides();
});