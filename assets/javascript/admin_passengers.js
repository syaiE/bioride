document.addEventListener('DOMContentLoaded', function() {
    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
    const API_URL = 'admin_api_passengers.php';
    const passengersTableBody = document.getElementById('passengers-table-body');
    const searchInput = document.getElementById('search-input');
    let searchTimeout = null;

    async function fetchPassengers(searchTerm = '') {
        passengersTableBody.innerHTML = '<tr><td colspan="6" class="text-center p-5"><div class="spinner-border"></div></td></tr>';
        
        const params = new URLSearchParams({ action: 'get_passengers', search: searchTerm });

        try {
            const response = await fetch(`${API_URL}?${params.toString()}`);
            const result = await response.json();
            if (result.status === 'success') {
                renderPassengers(result.data);
            } else {
                passengersTableBody.innerHTML = `<tr><td colspan="6" class="text-danger text-center p-5">${result.message}</td></tr>`;
            }
        } catch (error) {
            console.error('Fetch error:', error);
            passengersTableBody.innerHTML = `<tr><td colspan="6" class="text-danger text-center p-5">Failed to load data.</td></tr>`;
        }
    }

    function renderPassengers(passengers) {
        passengersTableBody.innerHTML = '';
        if (passengers.length === 0) {
            passengersTableBody.innerHTML = '<tr><td colspan="6" class="text-center text-muted p-5">No customers found.</td></tr>';
            return;
        }

        passengers.forEach(p => {
            const row = document.createElement('tr');
            row.id = `passenger-row-${p.id}`;
            const registeredDate = new Date(p.user_registration_date).toLocaleDateString('en-GB');
            
            const isSuspended = p.user_status === 'suspended';
            const statusBadge = isSuspended ? 'bg-danger' : 'bg-success';
            const statusText = isSuspended ? 'Suspended' : 'Active';
            
            const suspendButton = `<button class="btn btn-sm btn-warning text-dark" onclick="updateStatus(${p.id}, 'suspended')"><i class="fas fa-ban"></i> Suspend</button>`;
            const activateButton = `<button class="btn btn-sm btn-success" onclick="updateStatus(${p.id}, 'active')"><i class="fas fa-check-circle"></i> Activate</button>`;

            row.innerHTML = `
                <td>${p.user_firstname} ${p.user_lastname}</td>
                <td>${p.user_phone || 'N/A'}<br><small class="text-muted">${p.user_email}</small></td>
                <td><span class="badge bg-primary rounded-pill">${p.total_rides}</span></td>
                <td><span class="badge ${statusBadge}">${statusText}</span></td>
                <td>${registeredDate}</td>
                <td class="text-end">
                    <div class="btn-group">
                        ${isSuspended ? activateButton : suspendButton}
                        <button class="btn btn-sm btn-danger ms-2" onclick="deletePassenger(${p.id})"><i class="fas fa-trash"></i> Delete</button>
                    </div>
                </td>
            `;
            passengersTableBody.appendChild(row);
        });
    }

    // --- Event Listeners ---
    searchInput.addEventListener('keyup', () => {
        clearTimeout(searchTimeout);
        searchTimeout = setTimeout(() => fetchPassengers(searchInput.value), 300);
    });

    // --- Action Functions ---
    window.updateStatus = async function(passengerId, newStatus) {
        if (!confirm(`Are you sure you want to ${newStatus} this customer's account?`)) return;
        await performAction('update_passenger_status', { passenger_id: passengerId, new_status: newStatus });
    };

    window.deletePassenger = async function(passengerId) {
        if (!confirm('WARNING: This will permanently delete this customer and all their associated data. Are you sure?')) return;
        await performAction('delete_passenger', { passenger_id: passengerId });
    };

    async function performAction(action, body) {
        try {
            const response = await fetch(`${API_URL}?action=${action}`, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken },
                body: JSON.stringify(body)
            });
            const result = await response.json();
            if (result.status === 'success') {
                fetchPassengers(searchInput.value); // Refresh the list
            } else {
                alert(`Error: ${result.message}`);
            }
        } catch (error) {
            console.error('Action failed:', error);
            alert('An unexpected error occurred.');
        }
    }

    // --- Initial Load ---
    fetchPassengers();
});