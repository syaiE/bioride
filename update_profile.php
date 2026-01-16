<?php
session_start();
require_once __DIR__ . '/driver_auth.php'; // Use correct path for auth

// Check if the form was submitted
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: driver_edit_profile.php');
    exit();
}

// --- FORM DATA ---
$firstname = trim($_POST['user_firstname']);
$lastname = trim($_POST['user_lastname']);
$phone = trim($_POST['phone']);

// --- FILE UPLOAD LOGIC ---
$profile_pic_filename = null;
if (isset($_FILES['profile_pic']) && $_FILES['profile_pic']['error'] === UPLOAD_ERR_OK) {
    
    $file = $_FILES['profile_pic'];
    $upload_dir = __DIR__ . '/uploads/';
    
    // Create uploads directory if it doesn't exist
    if (!is_dir($upload_dir)) {
        mkdir($upload_dir, 0755, true);
    }

    // File validation
    $allowed_types = ['image/jpeg', 'image/png'];
    $max_size = 2 * 1024 * 1024; // 2 MB

    if (in_array($file['type'], $allowed_types) && $file['size'] <= $max_size) {
        // Generate a unique filename to prevent overwriting
        $file_extension = pathinfo($file['name'], PATHINFO_EXTENSION);
        $profile_pic_filename = 'driver_' . $driver_id . '_' . uniqid() . '.' . $file_extension;
        
        // Move the file to the uploads directory
        if (move_uploaded_file($file['tmp_name'], $upload_dir . $profile_pic_filename)) {
            // File uploaded successfully, now update the database
        } else {
            $_SESSION['error_message'] = "Failed to move uploaded file.";
            header('Location: driver_edit_profile.php');
            exit();
        }
    } else {
        $_SESSION['error_message'] = "Invalid file type or size. Please upload a JPG or PNG under 2MB.";
        header('Location: driver_edit_profile.php');
        exit();
    }
}

// --- DATABASE UPDATE ---
try {
    // Build the SQL query dynamically based on whether a new picture was uploaded
    if ($profile_pic_filename) {
        // Query to update all fields including the profile picture
        $sql = "UPDATE user_account_data SET user_firstname = ?, user_lastname = ?, phone = ?, user_profile_pic = ? WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssssi", $firstname, $lastname, $phone, $profile_pic_filename, $driver_id);
    } else {
        // Query to update only text fields, leaving the picture unchanged
        $sql = "UPDATE user_account_data SET user_firstname = ?, user_lastname = ?, phone = ? WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sssi", $firstname, $lastname, $phone, $driver_id);
    }

    if ($stmt->execute()) {
        $_SESSION['success_message'] = "Profile updated successfully!";
        // Update the session variable for the name if it changed
        $_SESSION['driver_name'] = $firstname;
    } else {
        $_SESSION['error_message'] = "Database update failed. Please try again.";
    }
    $stmt->close();

} catch (Exception $e) {
    // Log the error for the developer
    error_log("Profile update failed: " . $e->getMessage());
    $_SESSION['error_message'] = "An unexpected error occurred.";
}

// Redirect back to the edit profile page to show the message
header('Location: driver_edit_profile.php');
exit();
?>