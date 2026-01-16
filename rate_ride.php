<?php
session_start();
include 'conn.php';

if (!isset($_SESSION['user_id']) || !isset($_GET['ride_id'])) {
    header('Location: index.php');
    exit();
}

$ride_id = $_GET['ride_id'];
$user_id = $_SESSION['user_id'];

// Get ride details
$sql = "SELECT r.*, d.fullname as driver_name, d.vehicle_type, d.vehicle_number 
        FROM ride_requests r 
        JOIN drivers d ON r.driver_id = d.id 
        WHERE r.id = $ride_id AND r.user_id = $user_id AND r.status = 'completed'";
$result = mysqli_query($conn, $sql);
$ride = mysqli_fetch_assoc($result);

if (!$ride) {
    header('Location: index.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rate Your Ride - BioRide</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        .rating {
            display: flex;
            flex-direction: row-reverse;
            justify-content: flex-end;
        }
        .rating input {
            display: none;
        }
        .rating label {
            cursor: pointer;
            font-size: 2rem;
            color: #ddd;
            padding: 0 0.1em;
        }
        .rating input:checked ~ label,
        .rating label:hover,
        .rating label:hover ~ label {
            color: #ffd700;
        }
        .ride-details {
            background: #f8f9fa;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
    <?php include 'navbar.php'; ?>

    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <h2 class="card-title text-center mb-4">Rate Your Ride</h2>
                        
                        <div class="ride-details">
                            <h5>Ride Details</h5>
                            <p><strong>Driver:</strong> <?php echo htmlspecialchars($ride['driver_name']); ?></p>
                            <p><strong>Vehicle:</strong> <?php echo htmlspecialchars($ride['vehicle_type'] . ' - ' . $ride['vehicle_number']); ?></p>
                            <p><strong>From:</strong> <?php echo htmlspecialchars($ride['pickup_location']); ?></p>
                            <p><strong>To:</strong> <?php echo htmlspecialchars($ride['dropoff_location']); ?></p>
                            <p><strong>Fare:</strong> $<?php echo number_format($ride['fare'], 2); ?></p>
                        </div>

                        <form id="ratingForm">
                            <input type="hidden" name="ride_id" value="<?php echo $ride_id; ?>">
                            
                            <div class="mb-4">
                                <label class="form-label">How was your ride?</label>
                                <div class="rating">
                                    <input type="radio" name="rating" value="5" id="star5">
                                    <label for="star5"><i class="fas fa-star"></i></label>
                                    <input type="radio" name="rating" value="4" id="star4">
                                    <label for="star4"><i class="fas fa-star"></i></label>
                                    <input type="radio" name="rating" value="3" id="star3">
                                    <label for="star3"><i class="fas fa-star"></i></label>
                                    <input type="radio" name="rating" value="2" id="star2">
                                    <label for="star2"><i class="fas fa-star"></i></label>
                                    <input type="radio" name="rating" value="1" id="star1">
                                    <label for="star1"><i class="fas fa-star"></i></label>
                                </div>
                            </div>

                            <div class="mb-4">
                                <label for="comment" class="form-label">Additional Comments (Optional)</label>
                                <textarea class="form-control" id="comment" name="comment" rows="3" 
                                          placeholder="Share your experience..."></textarea>
                            </div>

                            <div class="text-center">
                                <button type="submit" class="btn btn-primary btn-lg px-5">Submit Rating</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#ratingForm').on('submit', function(e) {
                e.preventDefault();
                
                const formData = {
                    ride_id: $('input[name="ride_id"]').val(),
                    rating: $('input[name="rating"]:checked').val(),
                    comment: $('#comment').val()
                };

                if (!formData.rating) {
                    alert('Please select a rating');
                    return;
                }

                $.ajax({
                    url: 'update_driver_rating.php',
                    type: 'POST',
                    data: formData,
                    success: function(response) {
                        const result = JSON.parse(response);
                        if (result.success) {
                            alert(result.message);
                            window.location.href = 'index.php';
                        } else {
                            alert(result.message || 'Error submitting rating');
                        }
                    },
                    error: function() {
                        alert('Error submitting rating. Please try again.');
                    }
                });
            });
        });
    </script>
</body>
</html> 