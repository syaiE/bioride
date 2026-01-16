<?php
// Use the correct path to your authentication script
require_once __DIR__ . '/driver_auth.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $current_status = $_POST['current_status'] ?? 'offline';
    
    // Determine the new status
    $new_status = ($current_status == 'online') ? 'offline' : 'online';

    // Prepare and execute the update query on the user_account_data table
    $stmt = $conn->prepare("UPDATE user_account_data SET driver_availability = ? WHERE id = ?");
    $stmt->bind_param("si", $new_status, $driver_id);
    $stmt->execute();
    $stmt->close();
}

// Redirect back to the dashboard to show the change
header("Location: driver_dashboard.php");
exit();
?>