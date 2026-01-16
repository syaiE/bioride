<?php
$page_title = 'Settings';
require_once 'auth.php'; // Use our passenger authentication script
require_once 'user_data.php';

// Generate a CSRF token for the delete account form
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BioRide</title>
    <link rel="stylesheet" href="assets/css/main_page.css">
    <link rel="stylesheet" href="assets/css/settings.css"> <!-- New CSS file -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<!-- START: CORRECTED NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-light bg-light">
        <div class="logo">
            <img id="logo-image" src="assets/css/pic/bioride_logo_light.png" alt="BioRide Logo">
        </div>
        <div class="flex-grow-1 d-flex justify-content-center">
            <div class="nav-links" id="nav-links">
                <a href="main_page.php" id="home-button"><i class="fas fa-home"></i> Home</a>
                <a href="activity_activenow_page.php" id="active-button"><i class="fas fa-bell me-1"></i> Activity</a>
                <a href="wallet_page.php" id="wallet-button"><i class="fas fa-wallet"></i> Wallet</a>
                <a href="activity_history_page.php" id="history-button"><i class="fas fa-history me-1"></i> Ride History</a><li>
                <a href="settings_page.php" id="settings-button"><i class="fas fa-cog"></i> Settings</a>
            </div>
        </div>

            <!-- Hamburger button for mobile -->
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar" aria-controls="mainNavbar" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <!-- Profile Dropdown (moves to the right) -->
            <div class="profile-section dropdown">
                    <a href="#" role="button" id="profileDropdownToggle" data-bs-toggle="dropdown" aria-expanded="false">
                    <img src="<?php echo getUserProfilePicture($user); ?>" alt="Profile" class="profile-pic-circle">
                    </a>
                    
                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="profileDropdownToggle">
                        <li class="dropdown-header">
                        <h6 class="mb-0"><?php echo getUserDisplayName($user); ?></h6>
                        <small class="text-muted"><?php echo htmlspecialchars($user['user_email'] ?? ''); ?></small>
                        </li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item" href="settings_page.php"><i class="fas fa-user-cog me-2"></i>Edit Profile</a>
                        <li><a class="dropdown-item text-danger" href="user_logout.php"><i class="fas fa-sign-out-alt me-2"></i>Logout</a>
                    </ul>
                </div>
            </div>
        </div>
    </nav>

    <div class="container-fluid p-0">
    <div class="settings-container row g-0">
            <!-- Left Column: Settings Navigation -->
            <div class="col-lg-3">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <h4 class="card-title mb-3">Settings</h4>
                        <div class="nav flex-column nav-pills" id="v-pills-tab" role="tablist" aria-orientation="vertical">
                            <button class="nav-link active text-start" id="v-pills-profile-tab" data-bs-toggle="pill" data-bs-target="#v-pills-profile" type="button" role="tab"><i class="fas fa-user-edit me-2"></i>Edit Profile</button>
                            <button class="nav-link text-start" id="v-pills-security-tab" data-bs-toggle="pill" data-bs-target="#v-pills-security" type="button" role="tab"><i class="fas fa-shield-alt me-2"></i>Security</button>
                            <button class="nav-link text-start" id="v-pills-about-tab" data-bs-toggle="pill" data-bs-target="#v-pills-about" type="button" role="tab"><i class="fas fa-info-circle me-2"></i>About & Legal</button>
                            <button class="nav-link text-start" id="v-pills-faq-tab" data-bs-toggle="pill" data-bs-target="#v-pills-faq" type="button" role="tab"><i class="fas fa-question-circle me-2"></i>FAQ</button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Column: Settings Content -->
            <div class="col-lg-9">
                <div class="tab-content" id="v-pills-tabContent">
                    
                    <!-- Edit Profile Pane -->
                    <div class="tab-pane fade show active" id="v-pills-profile" role="tabpanel">
                        <div class="card shadow-sm"><div class="card-body p-4">
                            <h4 class="mb-4">Edit Profile</h4>
                            <!-- Success/Error Messages -->
                            <?php if (isset($_SESSION['success_message'])): ?>
                                <div class="alert alert-success"><?php echo $_SESSION['success_message']; unset($_SESSION['success_message']); ?></div>
                            <?php endif; ?>
                            <?php if (isset($_SESSION['error_message'])): ?>
                                <div class="alert alert-danger"><?php echo $_SESSION['error_message']; unset($_SESSION['error_message']); ?></div>
                            <?php endif; ?>

                            <form action="update_user_profile.php" method="POST" enctype="multipart/form-data">
                                <div class="row align-items-center mb-4">
                                    <div class="col-md-3 text-center">
                                        <img src="<?php echo !empty($user['user_profile_pic']) ? 'uploads/' . $user['user_profile_pic'] : 'assets/css/pic/default_profile.png'; ?>" alt="Profile" class="img-fluid rounded-circle" style="width:100px; height:100px; object-fit:cover;">
                                    </div>
                                    <div class="col-md-9">
                                        <label for="profile_pic" class="form-label">Change Profile Picture</label>
                                        <input class="form-control" type="file" id="profile_pic" name="profile_pic" accept="image/png, image/jpeg">
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <div class="col-md-6"><label for="user_firstname" class="form-label">First Name</label><input type="text" class="form-control" name="user_firstname" value="<?php echo htmlspecialchars($user['user_firstname']); ?>"></div>
                                    <div class="col-md-6"><label for="user_lastname" class="form-label">Last Name</label><input type="text" class="form-control" name="user_lastname" value="<?php echo htmlspecialchars($user['user_lastname']); ?>"></div>
                                </div>
                                <div class="mb-3"><label for="user_username" class="form-label">Username</label><input type="text" class="form-control" name="user_username" value="<?php echo htmlspecialchars($user['user_username']); ?>"></div>
                                <div class="mb-3"><label for="phone" class="form-label">Phone Number</label><input type="tel" class="form-control" name="phone" value="<?php echo htmlspecialchars($user['phone'] ?? ''); ?>"></div>
                                <div class="text-end"><button type="submit" class="btn btn-primary">Save Changes</button></div>
                            </form>
                        </div></div>
                    </div>

                    <!-- Security Pane -->
                    <div class="tab-pane fade" id="v-pills-security" role="tabpanel">
                        <div class="card shadow-sm"><div class="card-body p-4">
                            <h4 class="mb-3">Account Security</h4>
                            <div class="delete-section p-4 rounded">
                                <h5 class="text-danger">Delete Account</h5>
                                <p>Permanently delete your account and all associated data. This action is irreversible.</p>
                                <button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#deleteAccountModal">Delete My Account</button>
                            </div>
                        </div></div>
                    </div>

                    <!-- START: ABOUT & LEGAL PANE WITH YOUR CONTENT -->
                    <div class="tab-pane fade" id="v-pills-about" role="tabpanel">
                        <div class="card shadow-sm"><div class="card-body p-4">
                            <h4 class="mb-3">About BioRide</h4>
                            <p class="text-justify">BioRide: Ride-Hailing Web Application for Kereta Sewa & Teksi Batu Pahat, Johor is a privacy-focused ride-hailing web application designed specifically for the local taxi in Batu Pahat, Johor. We offer a secure and user-friendly platform where customers can book rides with local drivers and authenticate the ride using a unique verification key. BioRide empowers both passengers and drivers by reducing misunderstandings and streamlining the entire booking process.</p>
                            
                            <div class="row mt-4">
                                <div class="col-md-6">
                                    <h5><i class="fas fa-bullseye text-primary me-2"></i>Our Vision</h5>
                                    <p class="text-justify">Our mission is to digitize and modernize traditional transportation services while preserving privacy and trust between drivers and customers.</p>
                                </div>
                                <div class="col-md-6">
                                    <h5><i class="fas fa-rocket text-primary me-2"></i>Our Mission</h5>
                                    <p class="text-justify">Our mission is to support the local economy, ensure safety and reliability for both parties, and provide a simple yet effective ride-hailing solution tailored to the needs of Batu Pahat residents and visitors.</p> 
                                </div>
                            </div>
                            
                            <hr class="my-4">
                            
                            <h4 class="mb-3">Privacy Policy</h4>
                            <p>Your privacy is important to us. This policy explains how we collect, use, and protect your personal information when using BioRide.</p>
                            <h6>1. Information We Collect</h6>
                            <ul><li>Name, contact number, and email during registration</li><li>Ride booking details and verification key usage</li><li>Location data (if applicable, with your permission)</li></ul>
                            <h6>2. How We Use Your Information</h6>
                            <ul><li>To facilitate ride bookings and driver-passenger verification</li><li>To improve our services and enhance user experience</li><li>To contact you for support, updates, or account-related information</li></ul>
                            <h6>3. Data Security</h6>
                            <p>We implement secure technologies and encryption to protect your data. However, no system is completely secure, and users are advised to practice caution with their login credentials.</p>
                            <h6>4. Third-Party Sharing</h6>
                            <p>We do not sell or share your personal information with third parties, except where required by law or with your explicit consent.</p>
                            
                            <hr class="my-4">
                            
                            <h4 class="mb-3">Terms and Conditions</h4>
                            <p>Welcome to BioRide. By accessing or using our web application, you agree to comply with and be bound by the following terms and conditions:</p>
                            <ul><li><strong>Eligibility:</strong> Users must be at least 18 years old and provide accurate information during registration.</li><li><strong>Booking & Verification:</strong> Passengers must only enter the verification key provided by the driver to confirm their ride. Sharing or misusing this key is strictly prohibited.</li><li><strong>Driver Conduct:</strong> Drivers are expected to provide a safe, respectful, and professional service at all times.</li><li><strong>Cancellation:</strong> Riders and drivers are encouraged to communicate promptly for any ride cancellations or delays.</li><li><strong>Limitation of Liability:</strong> BioRide is not responsible for personal belongings left in vehicles, driver behavior, or any disputes between users.</li><li><strong>Modifications:</strong> We reserve the right to update these terms at any time without prior notice. Continued use of the platform means you accept any revised terms.</li></ul>
                            <p class="text-justify mt-3">The Driver hereby agrees and acknowledges that BioRide has the rights to add, insert and or amend the Driver’s Code of Conduct from time to time.</p> 
                        </div></div>
                    </div>
                    <!-- END: ABOUT & LEGAL PANE -->


                    <!-- START: FAQ PANE WITH YOUR CONTENT -->
                    <div class="tab-pane fade" id="v-pills-faq" role="tabpanel">
                        <div class="card shadow-sm"><div class="card-body p-4">
                            <h4 class="mb-4">Frequently Asked Questions (FAQ)</h4>
                            <div class="accordion" id="faqAccordion">
                                <div class="accordion-item"><h2 class="accordion-header" id="q1h"><button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#q1">1. What is BioRide?</button></h2><div id="q1" class="accordion-collapse collapse" data-bs-parent="#faqAccordion"><div class="accordion-body">BioRide is a ride-hailing web application designed for Kereta Sewa and Teksi services in Batu Pahat, Johor. It connects passengers with local drivers in a simple, secure way using a verification key system.</div></div></div>
                                <div class="accordion-item"><h2 class="accordion-header" id="q2h"><button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#q2">2. How do I book a ride?</button></h2><div id="q2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion"><div class="accordion-body">After logging in, you can select your pickup and drop-off locations. Once a driver is assigned, you will receive a verification key from the email, which you must enter to confirm and start the ride.</div></div></div>
                                <div class="accordion-item"><h2 class="accordion-header" id="q3h"><button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#q3">3. What is a verification key?</button></h2><div id="q3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion"><div class="accordion-body">A verification key is a unique code generated through email. You must enter this code to ensure you’re getting into the correct vehicle and to authenticate the ride.</div></div></div>
                                <div class="accordion-item"><h2 class="accordion-header" id="q4h"><button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#q4">4. Do I need to share my location?</button></h2><div id="q4" class="accordion-collapse collapse" data-bs-parent="#faqAccordion"><div class="accordion-body">No. BioRide is designed with privacy in mind. We do not track your real-time location unless explicitly allowed for route accuracy.</div></div></div>
                                <div class="accordion-item"><h2 class="accordion-header" id="q5h"><button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#q5">5. Can I cancel my ride?</button></h2><div id="q5" class="accordion-collapse collapse" data-bs-parent="#faqAccordion"><div class="accordion-body">Yes, you can cancel your ride before it starts. Please notify the driver promptly to avoid inconvenience.</div></div></div>
                                <div class="accordion-item"><h2 class="accordion-header" id="q6h"><button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#q6">6. How can I become a driver?</button></h2><div id="q6" class="accordion-collapse collapse" data-bs-parent="#faqAccordion"><div class="accordion-body">If you're a licensed Kereta Sewa or Teksi driver in Batu Pahat, you can register through our Driver Registration page. After verification, you'll be able to accept bookings via the BioRide platform.</div></div></div>
                                <div class="accordion-item"><h2 class="accordion-header" id="q7h"><button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#q7">7. Is BioRide available outside Batu Pahat?</button></h2><div id="q7" class="accordion-collapse collapse" data-bs-parent="#faqAccordion"><div class="accordion-body">Currently, BioRide is focused on serving Batu Pahat, Johor. Expansion to other regions may be considered in the future.</div></div></div>
                                <div class="accordion-item"><h2 class="accordion-header" id="q8h"><button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#q8">8. Is there a fee for using BioRide?</button></h2><div id="q8" class="accordion-collapse collapse" data-bs-parent="#faqAccordion"><div class="accordion-body">Passengers pay the fare displayed when booking a ride. No extra platform usage fee is charged to riders. Drivers may be subject to a small commission fee per ride.</div></div></div>
                                <div class="accordion-item"><h2 class="accordion-header" id="q9h"><button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#q9">9. How is my personal information protected?</button></h2><div id="q9" class="accordion-collapse collapse" data-bs-parent="#faqAccordion"><div class="accordion-body">We prioritize your privacy and security. Your data is securely stored and not shared with third parties. See our Privacy Policy for full details.</div></div></div>
                                <div class="accordion-item"><h2 class="accordion-header" id="q10h"><button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#q10">10. What should I do if I have a problem with my ride?</button></h2><div id="q10" class="accordion-collapse collapse" data-bs-parent="#faqAccordion"><div class="accordion-body">If you experience any issues during or after your ride, please use the contact or support feature to report the problem. Our team will respond as soon as possible.</div></div></div>
                            </div>
                        </div></div>
                    </div>
                    <!-- END: FAQ PANE -->

                </div>
            </div>
        </div>
    </div>
    </div>

    <!-- Delete Account Confirmation Modal -->
<div class="modal fade" id="deleteAccountModal" tabindex="-1" data-username="<?php echo htmlspecialchars($user['user_username']); ?>">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title">Are you absolutely sure?</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>This action cannot be undone. This will permanently delete your account, ride history, and all other associated data.</p>
                <p>Please type your username <strong class="text-danger"><?php echo htmlspecialchars($user['user_username']); ?></strong> to confirm.</p>
                <input type="text" class="form-control" id="deleteConfirmInput" placeholder="Type your username here" autocomplete="off">
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <form action="actions/delete_account.php" method="POST" id="deleteAccountForm">
                    <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['csrf_token']); ?>">
                    <button type="submit" class="btn btn-secondary" id="confirmDeleteBtn" disabled>I understand, delete my account</button>
                </form>
            </div>
        </div>
    </div>
</div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="assets/javascript/settings.js"></script> <!-- New JS file -->
</body>
</html>