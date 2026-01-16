<?php
require_once __DIR__ . '/driver_auth.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['ride_id'])) {
    $ride_id = $_POST['ride_id'];

    // Update the ride status to 'completed' and record the completion time
    $stmt = $conn->prepare("UPDATE ride_requests SET status = 'completed', completed_at = NOW() WHERE id = ? AND driver_id = ?");
    $stmt->bind_param("ii", $ride_id, $driver_id);
    $stmt->execute();
    $stmt->close();
}

header("Location: driver_dashboard.php");
exit();
?>