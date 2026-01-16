// A single listener for the entire page. All code goes inside here.
document.addEventListener('DOMContentLoaded', function () {
    console.log("[OK] DOM fully loaded. activity_activenow_page.js is running.");

    // --- Dynamic Content Section ---

    const rideStatusContainer = document.getElementById('ride-status-container');

    if (!rideStatusContainer) {
        console.error("[FATAL] The '#ride-status-container' div was not found in your HTML. Automatic updates are disabled.");
        return;
    }

    // --- Ride Status Polling Engine ---
    
    function displayActiveRide(ride) {
        // ... (verificationContent logic remains the same)
        let verificationContent = '';
        if (ride.status === 'accepted') {
            verificationContent = `<p class="text-muted">Please wait for your driver to arrive. They will provide you with a code to enter here.</p>`;
        } else if (ride.status === 'in_progress') {
            verificationContent = `
                <p class="mb-3">Your driver has arrived! Please confirm their plate number and enter the 6-digit code they provide:</p>
                <form id="verification-form">
                    <input type="hidden" id="rideId" value="${ride.id}">
                    <div class="form-group mb-3">
                        <label for="plateNumberInput" class="form-label">Driver's Plate Number</label>
                        <input type="text" id="plateNumberInput" class="form-control form-control-lg" placeholder="e.g., JXX1234">
                    </div>
                    <div class="form-group mb-3">
                        <label for="rideVerificationCode" class="form-label">6-Digit OTP Code</label>
                        <input type="text" id="rideVerificationCode" maxlength="6" class="form-control form-control-lg" placeholder="Enter 6-digit code">
                    </div>
                    <div class="d-grid">
                        <button type="submit" id="verifyDriverBtn" class="btn btn-success btn-lg"><i class="fas fa-check-circle me-2"></i>Verify Driver</button>
                    </div>
                </form>
                <div id="verifyResult" class="mt-3 fw-bold"></div>
            `;
        }

        const rideHtml = `
            <div class="row">
                <div class="col-md-5">
                    <div class="card mb-4 shadow-sm border-info">
                        <div class="card-header bg-info text-white"><h3 class="h5 mb-0">Your Driver is On The Way!</h3></div>
                        <div class="card-body">
                            <ul class="list-unstyled mb-0">
                                <li><strong>Driver:</strong> ${ride.driver_firstname} ${ride.driver_lastname}</li>
                                <li><strong>Vehicle:</strong> ${ride.user_vehiclemodel}</li>
                                <li><strong>Plate Number:</strong> ${ride.user_vehiclenum}</li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="col-md-7">
                    <div class="card mb-4 shadow-sm">
                        <div class="card-header bg-primary text-white"><h2 class="h5 mb-0">Booking Details</h2></div>
                        <div class="card-body">
                            <ul class="list-unstyled mb-0">
                                <li class="mb-2"><strong>Pickup:</strong> ${ride.pickup_location}</li>
                                <li class="mb-2"><strong>Dropoff:</strong> ${ride.dropoff_location}</li>
                                <li class="mb-0"><strong>Fare:</strong> RM ${parseFloat(ride.fare).toFixed(2)}</li>
                            </ul>
                            <!-- NEW: Cancel Ride Button Container -->
                            <div class="cancel-ride-container">
                                <div class="d-grid">
                                    <button class="btn btn-danger" id="cancel-ride-btn" data-ride-id="${ride.id}">
                                        <i class="fas fa-times-circle me-2"></i>Cancel Ride
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card mb-4 shadow-sm">
                        <div class="card-header bg-primary text-white"><h3 class="h5 mb-0">Driver Verification</h3></div>
                        <div class="card-body">
                            ${verificationContent}
                        </div>
                    </div>
                </div>
            </div>`;
        rideStatusContainer.innerHTML = rideHtml;
    }
    
    // ... (displayLoadingOrNoRide function remains the same)
    function displayLoadingOrNoRide(isSearching) {
        const title = isSearching ? "Searching for a Ride..." : "No Active Rides";
        const message = isSearching ? "Please wait while we connect you with a nearby driver." : "You don't have any rides in progress. Book a new one from the home page!";
        const action = isSearching 
            ? `<div class="spinner-border text-primary mt-2" role="status"><span class="visually-hidden">Loading...</span></div>`
            : `<a href="main_page.php" class="btn btn-primary mt-2"><i class="fas fa-car me-2"></i>Book a Ride</a>`;

        const html = `
            <div class="card shadow-sm">
                <div class="card-body text-center p-4">
                    <h3 class="h5">${title}</h3>
                    <p class="text-muted mt-2">${message}</p>
                    ${action}
                </div>
            </div>`;
        rideStatusContainer.innerHTML = html;
    }

    // ... (checkRideStatus function remains the same)
    async function checkRideStatus() {
        try {
            const response = await fetch('get_ride_status.php');
            const rideData = await response.json();
            const currentData = rideStatusContainer.dataset.rideData || 'null';
            const newData = JSON.stringify(rideData);

            if (currentData !== newData) {
                console.log("[UPDATE] Ride status has changed. Redrawing view.");
                rideStatusContainer.dataset.rideData = newData; 
                if (rideData) {
                    displayActiveRide(rideData);
                } else {
                    const isCurrentlySearching = rideStatusContainer.querySelector('h3')?.textContent.includes('Searching');
                    if (!isCurrentlySearching) {
                       displayLoadingOrNoRide(false);
                    }
                }
            }
        } catch (error) {
            console.error('Error fetching ride status:', error);
        }
    }

    // --- Event Listeners (using Delegation) ---
    
    // Listen for clicks on the main container
    rideStatusContainer.addEventListener('click', function(e) {
        // NEW: Handle Cancel Ride Button Click
        if (e.target && e.target.id === 'cancel-ride-btn') {
            const rideId = e.target.dataset.rideId;
            // Ask for confirmation before cancelling
            if (confirm('Are you sure you want to cancel this ride? This cannot be undone.')) {
                console.log('Cancelling ride with ID:', rideId);
                const formData = new FormData();
                formData.append('ride_id', rideId);

                fetch('cancel_ride.php', {
                    method: 'POST',
                    body: formData
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert(data.message); // Show success message
                        // Force an immediate refresh of the ride status
                        checkRideStatus();
                    } else {
                        alert('Error: ' + data.message); // Show error message
                    }
                })
                .catch(error => {
                    console.error('Error cancelling ride:', error);
                    alert('A network error occurred. Please try again.');
                });
            }
        }
    });

    // Handle Verification Form Submission
    rideStatusContainer.addEventListener('submit', function(e) {
        if (e.target && e.target.id === 'verification-form') {
            e.preventDefault();
            console.log("Submit button clicked. Form submission started via event delegation.");
            // ... (rest of the verification form logic is unchanged)
            const rideIdInput = document.getElementById('rideId');
            const otpInput = document.getElementById('rideVerificationCode');
            const plateInput = document.getElementById('plateNumberInput');
            const verifyButton = document.getElementById('verifyDriverBtn');
            const resultDiv = document.getElementById('verifyResult');

            if (!rideIdInput || !otpInput || !plateInput || !verifyButton || !resultDiv) {
                console.error('One or more verification form elements are missing from the HTML!');
                return;
            }

            const rideId = rideIdInput.value;
            const otpCode = otpInput.value.trim();
            const plateNumber = plateInput.value.trim();

            if (plateNumber === '') {
                resultDiv.textContent = "Please enter the driver's plate number.";
                resultDiv.className = 'mt-3 fw-bold text-danger';
                return;
            }
            if (!/^\d{6}$/.test(otpCode)) {
                resultDiv.textContent = 'Please enter a valid 6-digit OTP code.';
                resultDiv.className = 'mt-3 fw-bold text-danger';
                return;
            }

            const formData = new FormData();
            formData.append('ride_id', rideId);
            formData.append('otp_code', otpCode);
            formData.append('plate_number', plateNumber);

            fetch('verify_ride_code.php', { method: 'POST', body: formData })
            .then(response => response.json())
            .then(data => {
                console.log("Received response from server:", data);
                resultDiv.textContent = data.message; 
                if (data.success) {
                    resultDiv.className = 'mt-3 fw-bold text-success';
                    otpInput.disabled = true;
                    plateInput.disabled = true;
                    verifyButton.disabled = true;
                } else {
                    resultDiv.className = 'mt-3 fw-bold text-danger';
                }
            })
            .catch(error => {
                console.error('Verification Fetch Error:', error);
                resultDiv.textContent = 'A network error occurred. Please try again.';
            });
        }
    });

    // --- Initialize and Preserve UI Functionality ---

    // Initialize the Dynamic Content
    if (!rideStatusContainer.innerHTML.trim()){
        displayLoadingOrNoRide(true);
    }
    checkRideStatus();
    setInterval(checkRideStatus, 5000);

    // ... (All your original code for hamburger menu, profile, logout, etc. remains here, unchanged)
    const hamburgerMenu = document.getElementById('hamburger-menu');
    const navLinks = document.getElementById('nav-links');
    if (hamburgerMenu && navLinks) {
        // ...hamburger logic...
    }
    const profilePic = document.getElementById('profile-pic');
    const profileDropdown = document.getElementById('profile-dropdown');
    if (profilePic && profileDropdown) {
        // ...profile dropdown logic...
    }
    const logout = document.querySelector('.logout-profile');
    if (logout) {
        // ...logout logic...
    }
});