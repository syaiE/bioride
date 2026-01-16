<?php
require_once __DIR__ . '/driver_auth.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['ride_id'])) {
    $ride_id = $_POST['ride_id'];

    // Update the ride status to 'accepted' and assign the driver_id
    $stmt = $conn->prepare("UPDATE ride_requests SET status = 'accepted', driver_id = ? WHERE id = ? AND status = 'pending'");
    $stmt->bind_param("ii", $driver_id, $ride_id);
    $stmt->execute();
    $stmt->close();
}

header("Location: driver_dashboard.php");
exit();
?>