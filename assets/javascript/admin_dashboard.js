document.addEventListener('DOMContentLoaded', function() {
    const API_URL = 'admin_api.php';
    let driverDoughnutChart = null;

    // --- Sidebar Toggle for Mobile ---
    const sidebarToggle = document.getElementById('sidebar-toggle');
    const sidebar = document.getElementById('sidebar');
    if (sidebarToggle) {
        sidebarToggle.addEventListener('click', () => {
            sidebar.classList.toggle('active');
        });
    }

    // --- Main Data Fetching Function ---
    async function fetchDashboardData() {
        try {
            const [statsRes, pendingRes, driverChartRes] = await Promise.all([
                fetch(`${API_URL}?action=get_stats`),
                fetch(`${API_URL}?action=get_pending_drivers`),
                fetch(`${API_URL}?action=get_driver_chart_data`)
            ]);

            const statsData = await statsRes.json();
            if (statsData.status === 'success') updateStats(statsData.data);

            const pendingData = await pendingRes.json();
            if (pendingData.status === 'success') renderPendingDrivers(pendingData.data);
            
            const driverChartData = await driverChartRes.json();
            if (driverChartData.status === 'success') renderDriverChart(driverChartData.data);

        } catch (error) {
            console.error("Fatal error fetching dashboard data:", error);
        }
    }

    // --- UI Update Functions ---
    function updateStats(stats) {
        document.getElementById('total-customers').textContent = stats.total_customers || 0;
        document.getElementById('total-drivers').textContent = stats.total_drivers || 0;
        document.getElementById('completed-rides').textContent = stats.completed_rides || 0;
        document.getElementById('total-revenue').textContent = `RM ${parseFloat(stats.total_revenue || 0).toFixed(2)}`;
    }

    function renderPendingDrivers(drivers) {
        const list = document.getElementById('pending-drivers-list');
        const countBadge = document.getElementById('pending-drivers-count');
        list.innerHTML = '';
        countBadge.textContent = drivers.length;

        if (drivers.length === 0) {
            list.innerHTML = '<li class="list-group-item text-center text-muted p-4">No pending approvals. Great job!</li>';
            return;
        }

        drivers.forEach(driver => {
            const li = document.createElement('li');
            li.className = 'list-group-item d-flex justify-content-between align-items-center';
            li.id = `driver-row-${driver.id}`; // Add ID for easy removal
            li.innerHTML = `
                <div>
                    <strong>${driver.user_firstname} ${driver.user_lastname}</strong><br>
                    <small class="text-muted">${driver.user_vehiclemodel || 'N/A'} - ${driver.user_vehiclenum || 'N/A'}</small>
                </div>
                <div>
                    <button class="btn btn-sm btn-success me-1" onclick="approveDriver(${driver.id}, this)"><i class="fas fa-check"></i> Approve</button>
                </div>`;
            list.appendChild(li);
        });
    }
    
    function renderDriverChart(data) {
        const ctx = document.getElementById('driverDoughnutChart').getContext('2d');
        const labels = data.map(d => d.driver_status.charAt(0).toUpperCase() + d.driver_status.slice(1));
        const values = data.map(d => d.count);
        const backgroundColors = data.map(d => {
            if (d.driver_status === 'approved') return '#198754';
            if (d.driver_status === 'pending') return '#ffc107';
            if (d.driver_status === 'rejected') return '#dc3545';
            return '#6c757d';
        });

        if (driverDoughnutChart) driverDoughnutChart.destroy();
        
        driverDoughnutChart = new Chart(ctx, {
            type: 'doughnut', data: { labels, datasets: [{ data: values, backgroundColor: backgroundColors, borderColor: '#fff' }] },
            options: { responsive: true, plugins: { legend: { position: 'top' }, title: { display: true, text: 'Driver Status Breakdown' } } }
        });
    }

    // --- Actionable Function ---
    window.approveDriver = async function(driverId, element) {
        element.disabled = true;
        element.innerHTML = '<span class="spinner-border spinner-border-sm"></span>';

        try {
            const response = await fetch(`${API_URL}?action=approve_driver`, {
                method: 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify({ driver_id: driverId })
            });
            const result = await response.json();
            if(result.status === 'success') {
                // Instant visual feedback: remove the approved driver from the list
                document.getElementById(`driver-row-${driverId}`).remove();
                // Refresh all data to update charts and counts
                fetchDashboardData();
            }
        } catch (error) {
            console.error('Error approving driver:', error);
            element.disabled = false;
        }
    }

    // --- Initial Load & Polling ---
    fetchDashboardData();
    setInterval(fetchDashboardData, 30000); // Refresh every 30 seconds
});