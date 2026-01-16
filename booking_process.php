<?php
include 'conn.php';

header('Content-Type: application/json');

try {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $pickup_location = $_POST['pickup_location'] ?? '';
        $destination = $_POST['destination'] ?? '';
        $pickup_time = $_POST['pickup_time'] ?? '';

        if (empty($pickup_location) || empty($destination) || empty($pickup_time)) {
            throw new Exception('All fields are required.');
        }

        $sql = "INSERT INTO bookings (pickup_location, destination, pickup_time) VALUES (?, ?, ?)";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "sss", $pickup_location, $destination, $pickup_time);

        if (mysqli_stmt_execute($stmt)) {
            echo json_encode(['status' => 'success']);
        } else {
            throw new Exception('Database insert failed: ' . mysqli_stmt_error($stmt));
        }

        mysqli_stmt_close($stmt);
        mysqli_close($conn);
    } else {
        throw new Exception('Invalid Request');
    }
} catch (Exception $e) {
    echo json_encode([
        'status' => 'error',
        'message' => $e->getMessage()
    ]);
}

