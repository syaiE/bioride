document.addEventListener('DOMContentLoaded', function() {
    console.log("Activity history page JS loaded.");

    const dateFilter = document.getElementById('dateFilter');
    const noResultsMessage = document.getElementById('no-results-message');
    
    // Find all the ride history items
    const rideItems = document.querySelectorAll('.history-scroll-container .history-item');

    // This function runs every time the date is changed
    function filterRides() {
        const selectedDate = dateFilter.value; // Get the selected date, e.g., "2024-07-28"
        let visibleCount = 0;

        // Loop through each ride item
        rideItems.forEach(item => {
            const rideDate = item.getAttribute('data-date');

            if (!selectedDate || rideDate === selectedDate) {
                item.classList.remove('d-none'); // Show the item by removing the 'd-none' class
                visibleCount++;
            } else {
                item.classList.add('d-none'); 
            }
            // --- END: THE FIX ---
        });

        // Show or hide the "No results" message
        if (visibleCount === 0 && selectedDate) {
            noResultsMessage.style.display = 'block';
        } else {
            noResultsMessage.style.display = 'none';
        }
    }

    // Attach the event listener to the date input
    if (dateFilter) {
        dateFilter.addEventListener('change', filterRides);
    } else {
        console.warn("Date filter input not found on the page.");
    }
});