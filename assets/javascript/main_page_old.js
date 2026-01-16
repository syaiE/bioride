// Initialize the map
document.addEventListener('DOMContentLoaded', function() {
    // Map will be initialized by Google Maps callback
    // All map functionality is now handled in booking.js
});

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

// Main page functionality
document.addEventListener('DOMContentLoaded', function() {
    // Profile dropdown functionality
    const profilePic = document.getElementById('profile-pic');
    const profileDropdown = document.getElementById('profile-dropdown');
    const hamburgerMenu = document.getElementById('hamburger-menu');
    const navLinks = document.getElementById('nav-links');

    // Toggle profile dropdown
    profilePic.addEventListener('click', function(e) {
        e.stopPropagation();
        profileDropdown.classList.toggle('show');
    });

    // Close dropdown when clicking outside
    document.addEventListener('click', function(e) {
        if (!profileDropdown.contains(e.target) && !profilePic.contains(e.target)) {
            profileDropdown.classList.remove('show');
        }
    });

    // Toggle mobile menu
    hamburgerMenu.addEventListener('click', function() {
        navLinks.classList.toggle('show');
    });

    // Handle logout
    document.getElementById('logout-profile').addEventListener('click', function() {
        window.location.href = 'logout.php';
    });

    // Handle dark mode toggle
    const darkModeToggle = document.getElementById('dark-mode-toggle');
    const html = document.documentElement;

    // Check for saved dark mode preference
    if (localStorage.getItem('darkMode') === 'enabled') {
        html.classList.add('dark-mode');
        darkModeToggle.checked = true;
    }

    darkModeToggle.addEventListener('change', function() {
        if (this.checked) {
            html.classList.add('dark-mode');
            localStorage.setItem('darkMode', 'enabled');
        } else {
            html.classList.remove('dark-mode');
            localStorage.setItem('darkMode', 'disabled');
        }
    });

    // Handle notes modal
    const notesButton = document.getElementById('notesButton');
    const notesModal = new bootstrap.Modal(document.getElementById('notesModal'));
    const saveNotes = document.getElementById('saveNotes');
    const driverNotesTextarea = document.getElementById('driverNotes');
    const driverNotesInput = document.getElementById('driverNotesInput');

    notesButton.addEventListener('click', function() {
        notesModal.show();
    });

    saveNotes.addEventListener('click', function() {
        const notes = driverNotesTextarea.value;
        if (notes.trim()) {
            notesButton.innerHTML = `Notes added <i class="fas fa-check"></i>`;
            notesButton.classList.add('notes-added');
        }else {
            notesButton.innerHTML = `Add notes for driver <i class="fas fa-chevron-right"></i>`;
            notesButton.classList.remove('notes-added');
        }
        notesModal.hide();
    });

    // Handle vehicle type selection
    const vehicleOptions = document.querySelectorAll('.vehicle-option');
    const vehicleTypeInput = document.getElementById('vehicleType');

    vehicleOptions.forEach(option => {
        option.addEventListener('click', function() {
            // Remove active class from all options
            vehicleOptions.forEach(opt => opt.classList.remove('active'));
            // Add active class to clicked option
            this.classList.add('active');
            // Update hidden input value
            vehicleTypeInput.value = this.dataset.type;
        });
    });

    // Initialize first vehicle option as active
    if (vehicleOptions.length > 0) {
        vehicleOptions[0].classList.add('active');
    }
}); 