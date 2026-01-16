<?php
session_start();

// Enable error reporting to help us debug if the problem persists.
// This will print the PHP error directly in the network response.
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once  'conn.php';

// --- AJAX REQUEST HANDLING ---
if (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest') {
    
    // Function to safely output JSON and stop script execution
    function outputJSON($data) {
        header('Content-Type: application/json');
        echo json_encode($data);
        exit();
    }

    if ($_SERVER["REQUEST_METHOD"] !== "POST") {
        outputJSON(['status' => 'error', 'message' => 'Invalid request method.']);
    }

    try {
        $action = $_POST['action'] ?? '';
        $userInput = $_POST['userInput'] ?? '';

        if ($action == 'checkUser') {
            if ($userInput === 'admin') { outputJSON(['status' => 'success']); }
            
            // Check both tables to see if any user exists with the input
            $user_exists = false;
            
            $stmt_user = $conn->prepare("SELECT id FROM user_account_data WHERE user_email = ? OR user_username = ?");
            $stmt_user->bind_param("ss", $userInput, $userInput);
            $stmt_user->execute();
            if ($stmt_user->get_result()->num_rows > 0) { $user_exists = true; }
            $stmt_user->close();
            
            if (!$user_exists) {
                $stmt_driver = $conn->prepare("SELECT id FROM drivers WHERE email = ?");
                $stmt_driver->bind_param("s", $userInput);
                $stmt_driver->execute();
                if ($stmt_driver->get_result()->num_rows > 0) { $user_exists = true; }
                $stmt_driver->close();
            }

            if ($user_exists) {
                outputJSON(['status' => 'success']);
            } else {
                outputJSON(['status' => 'error', 'message' => 'No account found with that email or username.']);
            }
        } 
        elseif ($action == 'login') {
            // Your login logic from the previous response is correct.
            // ... (The secure login logic with error logging) ...
            $password = $_POST['password'] ?? '';
            $role = $_POST['user_role'] ?? '';

            if ($role === 'driver') {
                $sql = "SELECT id, user_firstname, user_password, user_status 
                        FROM user_account_data 
                        WHERE user_email = ? AND user_role = 'driver'";
                
                $stmt = $conn->prepare($sql);
                $stmt->bind_param("s", $userInput);
                $stmt->execute();
                $result = $stmt->get_result();

                if ($driver = $result->fetch_assoc()) {
                    // Check if the user_status is 'active' and verify the password
                    if ($driver['user_status'] === 'active' && password_verify($password, $driver['user_password'])) {
                        // Use the ID and name from the user_account_data table
                        $_SESSION['driver_id'] = $driver['id'];
                        $_SESSION['driver_name'] = $driver['user_firstname']; // Using firstname for the session
                        $_SESSION['user_role'] = 'driver';
                        outputJSON(['status' => 'success', 'redirect' => 'driver_dashboard.php']);
                    }
                }
            }
            elseif ($role === 'passenger') {
                $sql = "SELECT id, user_password, user_email, user_username, user_profile_pic 
                    FROM user_account_data 
                    WHERE (user_email = ? OR user_username = ?) AND user_role = 'passenger'";
        
            $stmt = $conn->prepare($sql);
            // We bind the userInput twice, once for email and once for username
            $stmt->bind_param("ss", $userInput, $userInput);
            $stmt->execute();
            $result = $stmt->get_result();

                if ($user = $result->fetch_assoc()) {
                    if (password_verify($password, $user['user_password'])) {
                        $_SESSION['user_id'] = $user['id'];
                        $_SESSION['user_email'] = $user['user_email'];
                        $_SESSION['user_username'] = $user['user_username'];
                        $_SESSION['user_profile_pic'] = $user['user_profile_pic'];
                        $_SESSION['user_role'] = 'passenger';
                        outputJSON(['status' => 'success', 'redirect' => 'main_page.php']);
                    }
                }
            }
            
            outputJSON(['status' => 'error', 'message' => 'Invalid credentials for the selected role.']);
        }
        
    } catch (Exception $e) {
        error_log("AJAX Error: " . $e->getMessage());
        outputJSON(['status' => 'error', 'message' => 'An internal server error occurred.']);
    }
}

// --- HTML RENDERING ---
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8"/>
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
        <title>BioRide</title>
         <link rel="stylesheet" href="assets/css/index.css" />
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    </head>
    <body>
        <div class="login-container">
            <div class="login-left">
                <div class="overlay">
                    <img src="assets/css/pic/bioride_logo_light.png" alt="BioRide Logo" class="bioride-logo-image">
                    <p>"Your Ride, Your Privacy"</p>
                </div>
            </div>
            <div class="login-right">
                <img src="assets/css/pic/Unknown_acc-removebg.png" alt="Anonymous Account" class="login-account-image">
                <h2>Login your account</h2>
                <p>Enter your username or email to sign in for this app</p>
                <form class="sign-in-forms" id="login-form" method="post">
                    <div class="role-selection">
                        <div class="role-options">
                            <div class="role-option">
                                <input type="radio" name="user_role" value="passenger" id="passenger" class="btn-check" required>
                                <label for="passenger" class="btn btn-outline-primary w-100">
                                    <i class="fas fa-user mb-1"></i><br>Passenger
                                </label>
                            </div>
                            <div class="role-option">
                                <input type="radio" name="user_role" value="driver" id="driver" class="btn-check" required>
                                <label for="driver" class="btn btn-outline-primary w-100">
                                    <i class="fas fa-car mb-1"></i><br>Driver
                                </label>
                            </div>
                        </div>
                    </div>
                    <input type="text" name="userInput" id="user-input" class="form-control" placeholder="Enter your username or email" required>
                    <div id="user-error" class="error-message"></div>
                    <input type="password" name="password" id="password-input" class="form-control" placeholder="Enter your password" style="display: none;">
                    <div id="password-error" class="error-message"></div>
                    <button type="submit" id="sign-in-button" class="btn btn-primary w-100">Continue</button>
                </form>
                <div class="forgot-password">
                    <a href="forgot_password.php" id="forgot-password-link">Forgot password?</a>
                </div>
                <div class="login-descriptions">
                    <p>Haven't an account? </p>
                    <a href="signup_page.php">Sign up</a>
                </div>
            </div>
        </div>
            
        <!-- END: Full Forgot Password Modal HTML -->

        <script>
        // Your inline script to check for localStorage role
        document.addEventListener('DOMContentLoaded', function() {
            const storedRole = localStorage.getItem('selectedRole');
            if (storedRole) {
                const roleInput = document.querySelector(input[name="user_role"][value="${storedRole}"]);
                if (roleInput) {
                    roleInput.checked = true;
                }
                localStorage.removeItem('selectedRole');
            }
        });
        </script>
        <script src="assets/javascript/index.js"></script>
    </body>
</html>