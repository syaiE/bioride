<?php
session_start();
require_once 'conn.php';

// Set the response header to JSON
header('Content-Type: application/json');

// Function to safely output JSON and exit
function outputJSON($data) {
    echo json_encode($data);
    exit();
}

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    outputJSON(['success' => false, 'message' => 'Please login to book a ride']);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // --- Get all data from the POST request ---
    $user_id = $_SESSION['user_id'];
    $pickup_latitude = $_POST['pickup_latitude'] ?? null;
    $pickup_longitude = $_POST['pickup_longitude'] ?? null;
    $dropoff_latitude = $_POST['dropoff_latitude'] ?? null;
    $dropoff_longitude = $_POST['dropoff_longitude'] ?? null;
    $pickup_location = $_POST['pickup_location'] ?? 'N/A';
    $dropoff_location = $_POST['dropoff_location'] ?? 'N/A';
    $vehicle_type = $_POST['vehicle_type'] ?? 'standard';
    // The fare comes as a string like "RM 5.40", we need to extract the number.
    $fare_string = $_POST['fare'] ?? '0';
    preg_match('/[\d\.]+/', $fare_string, $matches);
    $fare = isset($matches[0]) ? (float)$matches[0] : 0.0;


    // --- Validate input ---
    if (!$pickup_latitude || !$pickup_longitude || !$dropoff_latitude || !$dropoff_longitude) {
        outputJSON(['success' => false, 'message' => 'Invalid location data. Please select both pickup and dropoff points.']);
    }

    // --- Prepare data for insertion ---
    $driver_id = NULL; 
    $status = 'pending';

    // --- THE CORRECTED SQL QUERY ---
    // This query now matches the columns that are actually being sent from the form.
    // It does NOT try to insert columns like distance or verification_code, which are not needed at this stage.
    $insert_sql = "INSERT INTO ride_requests 
                    (user_id, driver_id, pickup_location, dropoff_location, pickup_latitude, pickup_longitude, dropoff_latitude, dropoff_longitude, status, fare) 
                   VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
    
    $stmt = mysqli_prepare($conn, $insert_sql);

    if (!$stmt) {
        // This will catch the syntax error if it happens again
        error_log("SQL Prepare Failed: " . mysqli_error($conn));
        outputJSON(['success' => false, 'message' => 'Database error. Please contact support.']);
    }
    
    // Bind the parameters
    mysqli_stmt_bind_param($stmt, "iissddddsd", 
        $user_id, 
        $driver_id, 
        $pickup_location, 
        $dropoff_location, 
        $pickup_latitude, 
        $pickup_longitude, 
        $dropoff_latitude, 
        $dropoff_longitude, 
        $status, 
        $fare
    );
    
    // Execute the query
    if (mysqli_stmt_execute($stmt)) {
        // On success, send back a success message. The JS will handle the redirect.
        outputJSON(['success' => true, 'message' => 'Booking successful! Finding a driver...']);
    } else {
        // Handle database insertion errors
        error_log("SQL Execute Failed: " . mysqli_stmt_error($stmt));
        outputJSON(['success' => false, 'message' => 'Error creating ride request.']);
    }

} else {
    outputJSON(['success' => false, 'message' => 'Invalid request method']);
}
?>