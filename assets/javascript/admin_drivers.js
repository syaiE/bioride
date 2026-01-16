document.addEventListener('DOMContentLoaded', function() {
    // --- SECURITY: Read CSRF token from meta tag ---
    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
    
    // --- Configuration and Element Selectors ---
    const API_URL = 'admin_api_drivers.php';
    const driversTableBody = document.getElementById('drivers-table-body');
    const tabs = document.querySelectorAll('#driver-tabs .nav-link');
    const searchInput = document.getElementById('search-input');
    
    // --- Bootstrap Modals Initialization ---
    const confirmationModal = new bootstrap.Modal(document.getElementById('confirmationModal'));
    const deleteModal = new bootstrap.Modal(document.getElementById('deleteModal'));

    let currentStatus = 'pending';
    let searchTimeout = null;

    // --- Main Fetch Function ---
    async function fetchDrivers(status, searchTerm = '') {
        driversTableBody.innerHTML = '<tr><td colspan="5" class="text-center p-5"><div class="spinner-border text-primary"></div></td></tr>';
        
        try {
            const response = await fetch(`${API_URL}?action=get_drivers&status=${status}&search=${encodeURIComponent(searchTerm)}`);
            const result = await response.json();
            if (result.status === 'success') {
                renderDrivers(result.data);
            } else {
                driversTableBody.innerHTML = `<tr><td colspan="5" class="text-danger text-center p-5">${result.message}</td></tr>`;
            }
        } catch (error) {
            console.error('Fetch error:', error);
            driversTableBody.innerHTML = `<tr><td colspan="5" class="text-danger text-center p-5">Could not load data.</td></tr>`;
        }
    }

    // --- Function to build the HTML table ---
    function renderDrivers(drivers) {
        driversTableBody.innerHTML = '';
        if (drivers.length === 0) {
            driversTableBody.innerHTML = '<tr><td colspan="5" class="text-center text-muted p-5">No drivers found.</td></tr>';
            return;
        }

        drivers.forEach(driver => {
            const row = document.createElement('tr');
            row.id = `driver-row-${driver.id}`;
            const registeredDate = new Date(driver.user_registration_date).toLocaleDateString('en-GB');
            const driverFullName = `${driver.user_firstname} ${driver.user_lastname}`;
            
            let actionButtons = '';
            if (currentStatus === 'pending') {
                actionButtons = `<button class="btn btn-sm btn-action-approve" onclick="window.showConfirmationModal(${driver.id}, 'approved')"><i class="fas fa-check"></i> Approve</button>`;
            } else if (currentStatus === 'approved') {
                actionButtons = `<button class="btn btn-sm btn-action-reject" onclick="window.showConfirmationModal(${driver.id}, 'rejected')"><i class="fas fa-ban"></i> Suspend</button>`;
            }
            actionButtons += `<button class="btn btn-sm btn-action-delete ms-2" onclick="window.showDeleteModal(${driver.id}, '${driverFullName}')"><i class="fas fa-trash"></i> Delete</button>`;

            row.innerHTML = `
            <td><a href="admin_driver_profile.php?id=${driver.id}" class="fw-bold text-decoration-none">${driver.user_firstname} ${driver.user_lastname}</a></td>
            <td>${driver.user_phone || 'N/A'}<br><small class="text-muted">${driver.user_email}</small></td>
            <td>${driver.user_vehiclemodel || 'N/A'} - ${driver.user_vehiclenum || 'N/A'}</td>
            <td>${new Date(driver.user_registration_date).toLocaleDateString('en-GB')}</td>
            <td class="text-end"><div class="btn-group">${actionButtons}</div></td>
        `;
        driversTableBody.appendChild(row)
        });
    }

    tabs.forEach(tab => {
        tab.addEventListener('click', function(e) {
            e.preventDefault();
            tabs.forEach(t => t.classList.remove('active'));
            this.classList.add('active');
            currentStatus = this.getAttribute('data-status');
            fetchDrivers(currentStatus, searchInput.value);
        });
    });

    searchInput.addEventListener('keyup', () => {
        clearTimeout(searchTimeout);
        searchTimeout = setTimeout(() => fetchDrivers(currentStatus, searchInput.value), 300);
    });

    // --- MODAL ACTION FUNCTIONS (attached to window) ---
    window.showConfirmationModal = function(driverId, newStatus) {
        document.getElementById('confirmationModalTitle').textContent = `Confirm Driver ${newStatus}`;
        document.getElementById('confirmationModalBody').textContent = `Are you sure you want to ${newStatus} this driver?`;
        confirmationModal.show();
        document.getElementById('confirmActionButton').onclick = () => {
            confirmationModal.hide();
            performAction('update_driver_status', { driver_id: driverId, new_status: newStatus }, driverId);
        };
    };
    
    window.showDeleteModal = function(driverId, driverName) {
        document.getElementById('driverNameToDelete').textContent = driverName;
        const confirmBtn = document.getElementById('confirmDeleteButton');
        const input = document.getElementById('deleteConfirmationInput');
        input.value = '';
        confirmBtn.disabled = true;
        input.onkeyup = () => { confirmBtn.disabled = input.value !== driverName; };
        deleteModal.show();
        confirmBtn.onclick = () => {
            deleteModal.hide();
            performAction('delete_driver', { driver_id: driverId }, driverId);
        };
    };

    // --- Centralized API Call Function ---
    async function performAction(action, body, driverId) {
        try {
            const response = await fetch(`${API_URL}?action=${action}`, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken },
                body: JSON.stringify(body)
            });
            const result = await response.json();
            if (result.status === 'success') {
                const row = document.getElementById(`driver-row-${driverId}`);
                if (row) row.remove();
            } else {
                alert(`Error: ${result.message}`);
            }
        } catch (error) {
            alert('An unexpected error occurred.');
            console.error(error);
        }
    }

    // --- Initial Load ---
    fetchDrivers('pending');
});