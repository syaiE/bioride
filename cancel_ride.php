<?php
session_start();
// STEP 1: Connect to the database. This line is essential.
// It uses your existing 'conn.php' file to establish the connection.
require_once 'conn.php'; 

// Set header to return a structured JSON response to the JavaScript
header('Content-Type: application/json');

// Check for required data
if (!isset($_SESSION['user_id']) || !isset($_POST['ride_id'])) {
    echo json_encode(['success' => false, 'message' => 'Invalid request.']);
    exit();
}

$user_id = $_SESSION['user_id'];
$ride_id = $_POST['ride_id'];

// STEP 2: Prepare the SQL Command to update the database.
// This command will find the correct ride and change its status.
$stmt = $conn->prepare(
    "UPDATE ride_requests -- Target the 'ride_requests' table.
     SET status = 'cancelled' -- Change the 'status' column to 'cancelled'.
     WHERE id = ? AND user_id = ? -- IMPORTANT: Only for the specific ride (id=?) that belongs to the logged-in user (user_id=?)."
);

// STEP 3: Securely provide the data for the SQL command.
// This binds the variables $ride_id and $user_id to the '?' placeholders.
// This prevents SQL injection attacks.
$stmt->bind_param("ii", $ride_id, $user_id);

// STEP 4: Execute the command against the database.
if ($stmt->execute()) {
    
    // STEP 5: Check if the command actually changed anything.
    // If a row was updated, 'affected_rows' will be 1.
    if ($stmt->affected_rows > 0) {
        // If successful, send a success message back to the JavaScript.
        echo json_encode(['success' => true, 'message' => 'Ride has been successfully cancelled.']);
    } else {
        // If no rows were changed (e.g., ride already completed), send an error.
        echo json_encode(['success' => false, 'message' => 'Could not find the ride or it was already completed.']);
    }
} else {
    // If the execute command itself fails, send a database error.
    echo json_encode(['success' => false, 'message' => 'Database error. Please try again.']);
}

// Close the connection to save resources.
$stmt->close();
$conn->close();
?>