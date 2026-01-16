// Driver Dashboard Functionality
document.addEventListener('DOMContentLoaded', function() {
    // Initialize tooltips
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });

    // Auto-hide alerts after 5 seconds
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(alert => {
        setTimeout(() => {
            alert.classList.add('fade');
            setTimeout(() => alert.remove(), 500);
        }, 5000);
    });

    // Form validation
    const forms = document.querySelectorAll('form');
    forms.forEach(form => {
        form.addEventListener('submit', function(event) {
            if (!form.checkValidity()) {
                event.preventDefault();
                event.stopPropagation();
            }
            form.classList.add('was-validated');
        });
    });

    // Phone number formatting
    const phoneInputs = document.querySelectorAll('input[type="tel"]');
    phoneInputs.forEach(input => {
        input.addEventListener('input', function(e) {
            let x = e.target.value.replace(/\D/g, '').match(/(\d{0,3})(\d{0,3})(\d{0,4})/);
            e.target.value = !x[2] ? x[1] : '(' + x[1] + ') ' + x[2] + (x[3] ? '-' + x[3] : '');
        });
    });

    // Real-time ride request updates
    if (document.querySelector('.list-group')) {
        updateRideRequests();
        setInterval(updateRideRequests, 30000); // Update every 30 seconds
    }

    // Status toggle animation
    const statusToggle = document.querySelector('button[name="toggle_status"]');
    if (statusToggle) {
        statusToggle.addEventListener('click', function() {
            this.classList.add('fade-in');
            setTimeout(() => this.classList.remove('fade-in'), 500);
        });
    }

    // Profile image preview
    const profileImageInput = document.querySelector('input[type="file"]');
    if (profileImageInput) {
        profileImageInput.addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    const preview = document.querySelector('.profile-image');
                    if (preview) {
                        preview.src = e.target.result;
                    }
                }
                reader.readAsDataURL(file);
            }
        });
    }
});

// Function to update ride requests
function updateRideRequests() {
    const rideList = document.querySelector('.list-group');
    if (!rideList) return;

    fetch('get_ride_requests.php')
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                updateRideList(data.rides);
            }
        })
        .catch(error => console.error('Error fetching ride requests:', error));
}

// Function to update ride list
function updateRideList(rides) {
    const rideList = document.querySelector('.list-group');
    if (!rideList) return;

    rideList.innerHTML = '';
    rides.forEach(ride => {
        const rideElement = createRideElement(ride);
        rideList.appendChild(rideElement);
    });
}

// Function to create ride element
function createRideElement(ride) {
    const div = document.createElement('div');
    div.className = 'list-group-item fade-in';
    div.innerHTML = `
        <div class="d-flex w-100 justify-content-between">
            <h6 class="mb-1">${ride.customer_name}</h6>
            <small>${formatDate(ride.created_at)}</small>
        </div>
        <p class="mb-1">
            <strong>From:</strong> ${ride.pickup_location}<br>
            <strong>To:</strong> ${ride.destination}<br>
            <strong>Phone:</strong> ${ride.customer_phone}
        </p>
        ${createAcceptButton(ride)}
    `;
    return div;
}

// Function to create accept button
function createAcceptButton(ride) {
    const driverStatus = document.querySelector('button[name="toggle_status"]');
    const isOnline = driverStatus && driverStatus.classList.contains('btn-success');

    if (isOnline) {
        return `
            <form method="POST" action="accept_ride.php">
                <input type="hidden" name="ride_id" value="${ride.id}">
                <button type="submit" class="btn btn-primary btn-sm">Accept Ride</button>
            </form>
        `;
    } else {
        return `
            <button class="btn btn-secondary btn-sm" disabled>Go Online to Accept Rides</button>
        `;
    }
}

// Function to format date
function formatDate(dateString) {
    const options = { month: 'short', day: 'numeric', year: 'numeric', hour: '2-digit', minute: '2-digit' };
    return new Date(dateString).toLocaleDateString('en-US', options);
}

// Function to show loading spinner
function showSpinner() {
    const spinner = document.createElement('div');
    spinner.className = 'spinner';
    document.body.appendChild(spinner);
}

// Function to hide loading spinner
function hideSpinner() {
    const spinner = document.querySelector('.spinner');
    if (spinner) {
        spinner.remove();
    }
}

// Function to handle AJAX form submissions
function handleFormSubmit(form, successCallback) {
    form.addEventListener('submit', function(e) {
        e.preventDefault();
        showSpinner();

        const formData = new FormData(form);
        fetch(form.action, {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            hideSpinner();
            if (data.success) {
                if (successCallback) successCallback(data);
            } else {
                showAlert('error', data.message || 'An error occurred');
            }
        })
        .catch(error => {
            hideSpinner();
            showAlert('error', 'Network error occurred');
            console.error('Error:', error);
        });
    });
}

// Function to show alerts
function showAlert(type, message) {
    const alertDiv = document.createElement('div');
    alertDiv.className = `alert alert-${type} fade-in`;
    alertDiv.textContent = message;

    const container = document.querySelector('.container');
    container.insertBefore(alertDiv, container.firstChild);

    setTimeout(() => {
        alertDiv.classList.add('fade');
        setTimeout(() => alertDiv.remove(), 500);
    }, 5000);
} 