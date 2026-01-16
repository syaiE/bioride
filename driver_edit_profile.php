<?php
$page_title = 'Edit Profile';
require_once 'driver_auth.php'; // Authenticate the driver

// Fetch current driver details to pre-fill the form
$stmt = $conn->prepare("SELECT user_firstname, user_lastname, user_email, phone, user_profile_pic FROM user_account_data WHERE id = ?");
$stmt->bind_param("i", $driver_id);
$stmt->execute();
$driver = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$driver) {
    header("Location: user_logout.php");
    exit();
}

require_once 'driver_header.php'; // Include the header
?>

<!-- Start of Edit Profile Page Content -->
<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">Edit Your Profile</h4>
                </div>
                <div class="card-body p-4">

                    <!-- Display any success or error messages -->
                    <?php if (isset($_SESSION['success_message'])): ?>
                        <div class="alert alert-success"><?php echo $_SESSION['success_message']; unset($_SESSION['success_message']); ?></div>
                    <?php endif; ?>
                    <?php if (isset($_SESSION['error_message'])): ?>
                        <div class="alert alert-danger"><?php echo $_SESSION['error_message']; unset($_SESSION['error_message']); ?></div>
                    <?php endif; ?>

                    <form action="update_profile.php" method="POST" enctype="multipart/form-data">
                        
                        <!-- Profile Picture Upload -->
                        <div class="row align-items-center mb-4">
                            <div class="col-md-3 text-center">
                                <?php 
                                    $profile_pic_path = !empty($driver['user_profile_pic']) ? 'uploads/' . $driver['user_profile_pic'] : 'assets/css/pic/profile_pics.png';
                                ?>
                                <img src="<?php echo $profile_pic_path; ?>" alt="Profile Picture" class="img-fluid rounded-circle" style="width: 100px; height: 100px; object-fit: cover;">
                            </div>
                            <div class="col-md-9">
                                <label for="profile_pic" class="form-label">Change Profile Picture</label>
                                <input class="form-control" type="file" id="profile_pic" name="profile_pic" accept="image/png, image/jpeg">
                                <small class="form-text text-muted">Max file size: 2MB. Allowed formats: JPG, PNG.</small>
                            </div>
                        </div>

                        <hr>

                        <!-- Personal Information -->
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="user_firstname" class="form-label">First Name</label>
                                <input type="text" class="form-control" id="user_firstname" name="user_firstname" value="<?php echo htmlspecialchars($driver['user_firstname']); ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label for="user_lastname" class="form-label">Last Name</label>
                                <input type="text" class="form-control" id="user_lastname" name="user_lastname" value="<?php echo htmlspecialchars($driver['user_lastname']); ?>" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="email" class="form-label">Email Address</label>
                            <input type="email" class="form-control" id="email" value="<?php echo htmlspecialchars($driver['user_email']); ?>" disabled>
                            <small class="form-text text-muted">Email address cannot be changed.</small>
                        </div>

                        <div class="mb-4">
                            <label for="phone" class="form-label">Phone Number</label>
                            <input type="tel" class="form-control" id="phone" name="phone" value="<?php echo htmlspecialchars($driver['phone'] ?? ''); ?>" placeholder="e.g., 0123456789">
                        </div>

                        <hr>

                        <!-- Action Buttons -->
                        <div class="d-flex justify-content-end">
                            <a href="driver_profile.php" class="btn btn-secondary me-2">Cancel</a>
                            <button type="submit" class="btn btn-primary">Save Changes</button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Documents Section -->
            <div class="card shadow-sm mt-4">
                <div class="card-header bg-secondary text-white">
                    <h4 class="mb-0">Your Documents</h4>
                </div>
                <div class="card-body">
                    <p class="text-muted">These are the documents you provided during registration. To update them, please contact support.</p>
                    <!-- We will add the logic to display document links/images here in a future step -->
                    <ul class="list-group">
                        <li class="list-group-item">License Image: <span class="text-success">Uploaded</span></li>
                        <li class="list-group-item">Vehicle Image: <span class="text-success">Uploaded</span></li>
                    </ul>
                </div>
            </div>

        </div>
    </div>
</div>
<!-- End of Edit Profile Page Content -->

<?php
require_once 'driver_footer.php'; // Include the footer
?>