<?php
$page_title = 'Bioride-Driver'; // Set the page title
require_once 'driver_auth.php'; // Authenticate the driver

// Fetch all details for the logged-in driver from the user_account_data table
$stmt = $conn->prepare("SELECT * FROM user_account_data WHERE id = ?");
$stmt->bind_param("i", $driver_id);
$stmt->execute();
$driver = $stmt->get_result()->fetch_assoc();
$stmt->close();

// If for some reason the driver isn't found, redirect away.
if (!$driver) {
    header("Location: user_logout.php");
    exit();
}

// Include the header template
require_once 'driver_header.php';
?>

<!-- Custom styles for smaller profile elements -->
<style>
/* Smaller profile picture styles */
.profile-pic-circle.large {
    width: 150px !important;
    height: 150px !important;
    border-radius: 50%;
    object-fit: cover;
    border: 4px solid #e3e3e3;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
}

/* Reduce profile card padding and font sizes */
.profile-card {
    max-width: 350px;
    margin: 0 auto;
}

.profile-card .card-body {
    padding: 1.5rem !important;
}

.profile-card h4.card-title {
    font-size: 1.25rem !important;
    margin-bottom: 0.5rem;
}

.profile-card p.text-muted {
    font-size: 0.875rem !important;
    margin-bottom: 1rem;
}

/* Smaller list items in profile card */
.profile-card .list-group-item {
    padding: 0.5rem 1rem !important;
    font-size: 0.875rem !important;
}

.profile-card .list-group-item i {
    font-size: 1rem !important;
}

.profile-card .badge {
    font-size: 0.75rem !important;
}

/* Adjust the main content tabs */
.nav-tabs .nav-link {
    padding: 0.5rem 1rem !important;
    font-size: 0.875rem !important;
}

.tab-content {
    padding: 1rem !important;
}

.tab-content h5 {
    font-size: 1.1rem !important;
    margin-bottom: 1rem !important;
}

.tab-content .list-group-item {
    padding: 0.75rem 1rem !important;
    font-size: 0.875rem !important;
}

/* Responsive adjustments */
@media (max-width: 768px) {
    .profile-pic-circle.large {
        width: 120px !important;
        height: 120px !important;
    }
    
    .profile-card h4.card-title {
        font-size: 1.1rem !important;
    }
}

/* Make the overall container more compact */
.container-fluid {
    max-width: 1200px;
    margin: 0 auto;
    padding: 1rem;
}

/* Reduce card spacing */
.card {
    margin-bottom: 1rem !important;
}

/* Smaller buttons */
.btn {
    padding: 0.375rem 0.75rem !important;
    font-size: 0.875rem !important;
}

/* Compact layout for columns */
.col-lg-4 {
    max-width: 400px;
}

@media (min-width: 992px) {
    .col-lg-8 {
        padding-left: 2rem;
    }
}
</style>

<div class="container-fluid">
    <div class="row justify-content-center">
        <!-- Left Column: Profile Card -->
        <div class="col-lg-4 mb-4">
            <div class="card profile-card shadow-sm">
                <div class="card-body text-center">
                    
                    <!-- Display the profile picture (now smaller) -->
                    <?php 
                        $profile_pic_path = !empty($driver['user_profile_pic']) ? 'uploads/' . $driver['user_profile_pic'] : 'assets/css/pic/default_profile.png';
                    ?>
                    <img src="<?php echo htmlspecialchars($profile_pic_path); ?>" alt="Profile Picture" class="profile-pic-circle large mb-3">

                    <h4 class="card-title"><?php echo htmlspecialchars($driver['user_firstname'] . ' ' . $driver['user_lastname']); ?></h4>
                    <p class="text-muted">BioRide Verified Driver</p>
                    
                    <hr class="my-3">

                    <ul class="list-group list-group-flush text-start">
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <span><i class="fas fa-star text-warning me-2"></i>Overall Rating</span>
                            <span class="badge bg-primary rounded-pill">5.0</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <span><i class="fas fa-calendar-alt text-secondary me-2"></i>Member Since</span>
                            <strong><?php echo date("M d, Y", strtotime($driver['user_registration_date'])); ?></strong>
                        </li>
                    </ul>

                </div>
            </div>
        </div>

        <!-- Right Column: Details and Tabs -->
        <div class="col-lg-8">
            <div class="card shadow-sm">
                <div class="card-body">
                    <!-- Tab Navigation -->
                    <ul class="nav nav-tabs" id="profileTabs" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active" id="details-tab" data-bs-toggle="tab" data-bs-target="#details" type="button" role="tab">Account Details</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="vehicle-tab" data-bs-toggle="tab" data-bs-target="#vehicle" type="button" role="tab">Vehicle Information</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="documents-tab" data-bs-toggle="tab" data-bs-target="#documents" type="button" role="tab">Documents</button>
                        </li>
                    </ul>
                    
                    <!-- Tab Content -->
                    <div class="tab-content p-3" id="profileTabsContent">
                        <!-- Account Details Pane -->
                        <div class="tab-pane fade show active" id="details" role="tabpanel">
                            <h5 class="mb-3">Personal Information</h5>
                            <ul class="list-group">
                                <li class="list-group-item"><strong>Full Name:</strong> <?php echo htmlspecialchars($driver['user_firstname'] . ' ' . $driver['user_lastname']); ?></li>
                                <li class="list-group-item"><strong>Email:</strong> <?php echo htmlspecialchars($driver['user_email']); ?></li>
                                <li class="list-group-item"><strong>Phone:</strong> <?php echo htmlspecialchars($driver['phone'] ?? 'Not Provided'); ?></li>
                            </ul>
                            <a href="driver_edit_profile.php" class="btn btn-primary mt-3"><i class="fas fa-edit me-2"></i>Edit Profile</a>
                        </div>
                        
                        <!-- Vehicle Information Pane -->
                        <div class="tab-pane fade" id="vehicle" role="tabpanel">
                             <h5 class="mb-3">Registered Vehicle</h5>
                             <ul class="list-group">
                                <li class="list-group-item"><strong>Model:</strong> <?php echo htmlspecialchars($driver['user_vehiclemodel'] ?? 'Not Provided'); ?></li>
                                <li class="list-group-item"><strong>Plate Number:</strong> <?php echo htmlspecialchars($driver['user_vehiclenum'] ?? 'Not Provided'); ?></li>
                                <li class="list-group-item"><strong>License Number:</strong> <?php echo htmlspecialchars($driver['user_licensenum'] ?? 'Not Provided'); ?></li>
                            </ul>
                        </div>

                        <!-- Documents Content Pane -->
                        <div class="tab-pane fade" id="documents" role="tabpanel">
                             <h5 class="mb-3">Uploaded Documents</h5>
                             <p class="text-muted small">These are the documents provided during registration. To update them, please contact support.</p>
                             <ul class="list-group">
                                <li class="list-group-item">
                                    <strong>License Image:</strong> 
                                    <?php if (!empty($driver['user_license_image'])): ?>
                                        <a href="uploads/documents/<?php echo htmlspecialchars($driver['user_license_image']); ?>" target="_blank" class="text-primary">View License</a>
                                    <?php else: ?>
                                        <span class="text-muted">Not Uploaded</span>
                                    <?php endif; ?>
                                </li>
                                <li class="list-group-item">
                                    <strong>Vehicle Image:</strong> 
                                    <?php if (!empty($driver['user_vehicle_image'])): ?>
                                        <a href="uploads/documents/<?php echo htmlspecialchars($driver['user_vehicle_image']); ?>" target="_blank" class="text-primary">View Vehicle Image</a>
                                    <?php else: ?>
                                        <span class="text-muted">Not Uploaded</span>
                                    <?php endif; ?>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php
// Include the footer template
require_once 'driver_footer.php';
?>