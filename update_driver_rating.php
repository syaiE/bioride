<?php
include 'conn.php';

function updateDriverRating($driver_id, $new_rating, $conn) {
    // Get current driver rating data
    $sql = "SELECT rating, total_ratings FROM drivers WHERE id = $driver_id";
    $result = mysqli_query($conn, $sql);
    $driver = mysqli_fetch_assoc($result);
    
    if ($driver) {
        $current_rating = $driver['rating'];
        $total_ratings = $driver['total_ratings'];
        
        // Calculate new average rating
        $new_total = ($current_rating * $total_ratings) + $new_rating;
        $new_total_ratings = $total_ratings + 1;
        $new_average = $new_total / $new_total_ratings;
        
        // Update driver's rating
        $update_sql = "UPDATE drivers SET 
                      rating = $new_average, 
                      total_ratings = $new_total_ratings 
                      WHERE id = $driver_id";
        
        return mysqli_query($conn, $update_sql);
    }
    
    return false;
}

// Handle rating submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $response = ['success' => false, 'message' => ''];
    
    if (isset($_POST['ride_id']) && isset($_POST['rating'])) {
        $ride_id = $_POST['ride_id'];
        $rating = floatval($_POST['rating']);
        $comment = isset($_POST['comment']) ? mysqli_real_escape_string($conn, $_POST['comment']) : '';
        
        // Validate rating
        if ($rating >= 1 && $rating <= 5) {
            // Get driver ID for this ride
            $sql = "SELECT driver_id FROM ride_requests WHERE id = $ride_id";
            $result = mysqli_query($conn, $sql);
            $ride = mysqli_fetch_assoc($result);
            
            if ($ride && $ride['driver_id']) {
                // Start transaction
                mysqli_begin_transaction($conn);
                
                try {
                    // Update ride rating
                    $update_ride_sql = "UPDATE ride_requests SET 
                                      rating = $rating, 
                                      rating_comment = '$comment' 
                                      WHERE id = $ride_id";
                    
                    if (mysqli_query($conn, $update_ride_sql)) {
                        // Update driver's average rating
                        if (updateDriverRating($ride['driver_id'], $rating, $conn)) {
                            mysqli_commit($conn);
                            $response['success'] = true;
                            $response['message'] = 'Rating submitted successfully!';
                        } else {
                            throw new Exception("Error updating driver rating");
                        }
                    } else {
                        throw new Exception("Error updating ride rating");
                    }
                } catch (Exception $e) {
                    mysqli_rollback($conn);
                    $response['message'] = $e->getMessage();
                }
            } else {
                $response['message'] = 'Invalid ride or driver not found';
            }
        } else {
            $response['message'] = 'Rating must be between 1 and 5';
        }
    } else {
        $response['message'] = 'Missing required parameters';
    }
    
    echo json_encode($response);
    exit();
}
?> 