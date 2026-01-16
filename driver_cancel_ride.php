<?php
require_once 'driver_auth.php'; // Authenticate first

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['ride_id'])) {
    $ride_id = intval($_POST['ride_id']);
    $cancel_reason = isset($_POST['cancel_reason']) ? trim($_POST['cancel_reason']) : 'Driver cancelled';
    
    // Verify this ride belongs to the current driver and is cancellable
    $stmt = $conn->prepare("SELECT * FROM ride_requests WHERE id = ? AND driver_id = ? AND status IN ('accepted', 'in_progress')");
    $stmt->bind_param("ii", $ride_id, $driver_id);
    $stmt->execute();
    $ride = $stmt->get_result()->fetch_assoc();
    $stmt->close();
    
    if ($ride) {
        // Update ride status to cancelled
        $stmt = $conn->prepare("UPDATE ride_requests SET status = 'cancelled', driver_id = NULL, cancel_reason = ?, cancelled_by = 'driver', cancelled_at = NOW() WHERE id = ?");
        $stmt->bind_param("si", $cancel_reason, $ride_id);
        
        if ($stmt->execute()) {
            $stmt->close();
            
            // Optional: Send notification to passenger (you can implement this later)
            // notify_passenger_ride_cancelled($ride['user_id'], $ride_id);
            
            // Redirect back to dashboard with success message
            header("Location: driver_dashboard.php?cancelled=1");
            exit;
        } else {
            $stmt->close();
            header("Location: driver_dashboard.php?error=cancel_failed");
            exit;
        }
    } else {
        header("Location: driver_dashboard.php?error=invalid_ride");
        exit;
    }
} else {
    header("Location: driver_dashboard.php");
    exit;
}
?>