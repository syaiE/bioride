<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BioRide</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="./assets/css/signup_page.css"/>
    <style>
        :root {
            --primary-blue: #007bff;
            --primary-blue-dark: #0056b3;
            --primary-blue-light: #e6f0ff; 
        }
        .btn-primary {
            background-color: var(--primary-blue) !important;
            border-color: var(--primary-blue) !important;
        }
        .btn-primary:hover {
            background-color: var(--primary-blue-dark) !important;
            border-color: var(--primary-blue-dark) !important;
        }
        .btn-outline-primary {
            color: var(--primary-blue) !important;
            border-color: var(--primary-blue) !important;
        }
        .btn-outline-primary:hover {
            background-color: var(--primary-blue) !important;
            border-color: var(--primary-blue) !important;
            color: white !important;
        }
        .form-control:focus {
            border-color: var(--primary-blue);
            box-shadow: 0 0 0 0.25rem rgba(0, 123, 255, 0.25);
        }
        .form-check-input:checked {
            background-color: var(--primary-blue);
            border-color: var(--primary-blue); 
        }
        .text-primary {
            color: var(--primary-blue) !important;
        }
        .password-requirements {
            background-color: var(--primary-blue-light);
        }
    </style>
</head>

<body class="bg-light">
    <div class="container-fluid p-0">
        <div class="row g-0 min-vh-100">
            <!-- Left Side -->
            <div class="col-lg-5 bg-primary d-flex align-items-center justify-content-center">
                <div class="text-center text-white p-4">
                    <img src="./assets/css/pic/bioride_logo.png" alt="BioRide Logo" class="img-fluid mb-3" style="max-width: 350px;">
                    <h2 class="mb-2">Welcome to BioRide</h2>
                    <p class="lead mb-0">"Your Ride, Your Privacy"</p>
                </div>
            </div>

            <!-- Right Side -->
            <div class="col-lg-7 d-flex align-items-center justify-content-center">
                <div class="w-100 p-3 p-lg-4" style="max-width: 700px;">
                    <form id="createAccountForm" action="insert.php" method="post" class="bg-white p-3 rounded shadow-sm">
                        <h2 class="text-primary mb-2 fs-4">Create New Account</h2>
                        <p class="text-muted mb-3 small">Enter your details to sign in to the website</p>
                        
                        <!-- Role Selection -->
                        <div class="role-selection mb-2">
                            <label class="form-label fw-bold mb-1 small">Select Your Role:</label>
                            <div class="role-options d-flex gap-2">
                                <div class="role-option flex-grow-1">
                                    <input type="radio" name="user_role" value="passenger" id="passenger" class="btn-check" required>
                                    <label for="passenger" class="btn btn-outline-primary w-100 py-1 small">
                                        <i class="fas fa-user mb-1"></i>
                                        <br>Passenger
                                    </label>
                                </div>
                                <div class="role-option flex-grow-1">
                                    <input type="radio" name="user_role" value="driver" id="driver" class="btn-check" required>
                                    <label for="driver" class="btn btn-outline-primary w-100 py-1 small">
                                        <i class="fas fa-car mb-1"></i>
                                        <br>Driver
                                    </label>
                                </div>
                                <!-- Admin role removed from public signup for security, but keeping the structure -->
                            </div>
                        </div>

                        <div class="row g-2 mb-2">
                            <div class="col-md-6">
                                <!-- The ID was "first_name" but JS expects "first_user_name". Let's sync them. -->
                                <input type="text" name="first_user_name" id="first_user_name" class="form-control form-control-sm small" placeholder="First Name" required>
                            </div>
                            <div class="col-md-6">
                                <!-- The ID was "last_name" but JS expects "last_user_name". -->
                                <input type="text" name="last_user_name" id="last_user_name" class="form-control form-control-sm small" placeholder="Last Name" required>
                            </div>
                        </div>

                        <div class="row g-2 mb-2">
                            <div class="col-md-6">
                                <input type="text" name="username" id="username" class="form-control form-control-sm small" placeholder="Enter New Username" required>
                            </div>
                            <div class="col-md-6">
                                <input type="text" id="id_number" name="id_number" class="form-control form-control-sm small" placeholder="Identification Number" required>
                            </div>
                        </div>

                        <div class="row g-2 mb-2">
                            <div class="col-md-6">
                                <input type="password" name="password" id="password" class="form-control form-control-sm small" placeholder="Enter New Password" required>
                            </div>
                            <div class="col-md-6">
                                <!-- Name attribute added for consistency -->
                                <input type="password" name="confirm_password" id="confirm_password" class="form-control form-control-sm small" placeholder="Confirm Password" required>
                            </div>
                        </div>

                        <div id="password-match-message" class="text-danger small" style="display: none; margin-top: 5px;">Passwords do not match</div>

                        <div class="password-requirements mb-2 small" style="display: none; border-radius: 5px; padding: 10px;">
                            <small class="text-muted fw-bold">Password must contain:</small>
                            <div class="row g-1">
                                <div class="col-6">
                                    <ul class="list-unstyled ms-2 mb-0">
                                        <li id="length" class="text-danger"><i class="fas fa-times me-2"></i>At least 12 characters</li>
                                        <li id="uppercase" class="text-danger"><i class="fas fa-times me-2"></i>One uppercase letter</li>
                                        <li id="lowercase" class="text-danger"><i class="fas fa-times me-2"></i>One lowercase letter</li>
                                    </ul>
                                </div>
                                <div class="col-6">
                                    <ul class="list-unstyled ms-2 mb-0">
                                        <li id="number" class="text-danger"><i class="fas fa-times me-2"></i>One number</li>
                                        <li id="special" class="text-danger"><i class="fas fa-times me-2"></i>One special character</li>
                                    </ul>
                                </div>
                            </div>
                        </div>

                        <div class="row g-2 mb-2">
                            <div class="col-md-12">
                                <div class="input-group">
                                    <input type="email" id="email" name="email" class="form-control form-control-sm small" placeholder="Enter your Email for Verification" required>
                                    <button type="button" id="sendVerificationCodeBtn" class="btn btn-primary btn-sm small">Send Code</button>
                                </div>
                            </div>
                        </div>

                        <!-- Verification Code Section -->
                        <div id="verificationCodeSection" class="mb-2" style="display: none;">
                            <div class="row g-2">
                                <div class="col-md-8">
                                    <input type="text" id="verification_code" name="verification_code" class="form-control form-control-sm small" placeholder="Enter Verification Code" maxlength="6" pattern="[0-9]{6}">
                                </div>
                                <div class="col-md-4">
                                    <button type="button" id="verifyCodeBtn" class="btn btn-primary btn-sm w-100 small">Verify</button>
                                </div>
                            </div>
                            <div class="row mt-1">
                                <div class="col-12">
                                    <small class="text-muted">Verification code will be sent to your email address</small>
                                    <button type="button" id="resendCodeBtn" class="btn btn-link btn-sm p-0 ms-2 small" style="display: none;">
                                        Resend Code
                                    </button>
                                </div>
                            </div>
                        </div>

                        <div class="mb-2">
                            <label class="form-label mb-1 small">Gender:</label>
                            <div class="d-flex gap-3">
                                <div class="form-check">
                                    <!-- FIXED: Added name="gender" -->
                                    <input type="radio" name="gender" id="male" value="Male" class="form-check-input" required>
                                    <label class="form-check-label small" for="male">Male</label>
                                </div>
                                <div class="form-check">
                                    <!-- FIXED: Added name="gender" -->
                                    <input type="radio" name="gender" id="female" value="Female" class="form-check-input" required>
                                    <label class="form-check-label small" for="female">Female</label>
                                </div>
                            </div>
                        </div>

                        <!-- Driver Fields -->
                        <div id="driver-fields" class="mb-2" style="display: none;">
                            <div class="row g-2">
                                <div class="col-md-4">
                                    <input type="text" name="license_number" id="license_number" class="form-control form-control-sm small" placeholder="License Number">
                                </div>
                                <div class="col-md-4">
                                    <input type="text" name="vehicle_number" id="vehicle_number" class="form-control form-control-sm small" placeholder="Vehicle Number">
                                </div>
                                <div class="col-md-4">
                                    <input type="text" name="vehicle_model" id="vehicle_model" class="form-control form-control-sm small" placeholder="Vehicle Model">
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <div class="form-check">
                                <input type="checkbox" name="agree_w_tnc" id="agree_w_tnc" class="form-check-input" required>
                                <label class="form-check-label small" for="agree_w_tnc">
                                    I hereby agree with the <a href="terms_service.php" class="text-primary">Terms & Conditions</a> of BioRide
                                </label>
                            </div>
                        </div>

                        <!-- Fixed position for buttons -->
                        <div class="d-grid gap-2 position-sticky bottom-0 bg-white py-2" style="z-index: 1000;">
                            <button type="submit" id="createAccountBtn" class="btn btn-primary btn-sm">Create New Account</button>
                            <button type="submit" id="createDriverAccountBtn" class="btn btn-primary btn-sm" style="display: none;">Create Driver Account</button>
                            <a href="index.php" class="btn btn-outline-primary btn-sm">Return to Login Page</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    
    <!-- I've removed the payment modal for clarity as it's not part of the core issue -->

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="./assets/javascript/signup_page.js"></script>
</body>
</html>