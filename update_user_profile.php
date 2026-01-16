<?php
session_start();
require_once 'auth.php'; // Your authentication script

error_reporting(E_ALL);
ini_set('display_errors', 1);

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get form data
    $user_firstname = trim($_POST['user_firstname']);
    $user_lastname = trim($_POST['user_lastname']);
    $user_username = trim($_POST['user_username']);
    $phone = trim($_POST['phone']);
    
    // Validate input
    if (empty($user_firstname) || empty($user_lastname) || empty($user_username)) {
        $_SESSION['error_message'] = "First name, last name, and username are required.";
        header("Location: settings_page.php");
        exit();
    }
    
    // Check if username already exists (excluding current user)
    $stmt = $conn->prepare("SELECT id FROM user_account_data WHERE user_username = ? AND id != ?");
    $stmt->bind_param("si", $user_username, $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        $_SESSION['error_message'] = "Username already exists. Please choose a different one.";
        $stmt->close();
        header("Location: settings_page.php");
        exit();
    }
    $stmt->close();
    
    // Handle profile picture upload
    $profile_pic_filename = null;
    if (isset($_FILES['profile_pic']) && $_FILES['profile_pic']['error'] === UPLOAD_ERR_OK) {
        $upload_dir = 'uploads/';
        
        // Create uploads directory if it doesn't exist
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0755, true);
        }
        
        $file_tmp = $_FILES['profile_pic']['tmp_name'];
        $file_name = $_FILES['profile_pic']['name'];
        $file_size = $_FILES['profile_pic']['size'];
        $file_error = $_FILES['profile_pic']['error'];
        
        // Get file extension
        $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
        $allowed_ext = array('jpg', 'jpeg', 'png', 'gif');
        
        // Validate file
        if (!in_array($file_ext, $allowed_ext)) {
            $_SESSION['error_message'] = "Only JPG, JPEG, PNG, and GIF files are allowed.";
            header("Location: settings_page.php");
            exit();
        }
        
        if ($file_size > 5000000) { // 5MB limit
            $_SESSION['error_message'] = "File size must be less than 5MB.";
            header("Location: settings_page.php");
            exit();
        }
        
        // Verify it's actually an image
        $check = getimagesize($file_tmp);
        if ($check === false) {
            $_SESSION['error_message'] = "File is not a valid image.";
            header("Location: settings_page.php");
            exit();
        }
        
        // Generate unique filename
        $profile_pic_filename = 'profile_' . $user_id . '_' . time() . '.' . $file_ext;
        $upload_path = $upload_dir . $profile_pic_filename;
        
        // Move uploaded file
        if (!move_uploaded_file($file_tmp, $upload_path)) {
            $_SESSION['error_message'] = "Failed to upload profile picture.";
            header("Location: settings_page.php");
            exit();
        }
        
        // Delete old profile picture if it exists
        $stmt = $conn->prepare("SELECT user_profile_pic FROM user_account_data WHERE id = ?");
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $old_pic = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        
        if ($old_pic && !empty($old_pic['user_profile_pic']) && file_exists($upload_dir . $old_pic['user_profile_pic'])) {
            unlink($upload_dir . $old_pic['user_profile_pic']);
        }
    }
    
    // Update user profile in database
    if ($profile_pic_filename) {
        // Update with new profile picture
        $stmt = $conn->prepare("UPDATE user_account_data SET user_firstname = ?, user_lastname = ?, user_username = ?, phone = ?, user_profile_pic = ? WHERE id = ?");
        $stmt->bind_param("sssssi", $user_firstname, $user_lastname, $user_username, $phone, $profile_pic_filename, $user_id);
    } else {
        // Update without changing profile picture
        $stmt = $conn->prepare("UPDATE user_account_data SET user_firstname = ?, user_lastname = ?, user_username = ?, phone = ? WHERE id = ?");
        $stmt->bind_param("ssssi", $user_firstname, $user_lastname, $user_username, $phone, $user_id);
    }
    
    if ($stmt->execute()) {
        // Update session variables
        $_SESSION['user_username'] = $user_username;
        $_SESSION['success_message'] = "Profile updated successfully!";
    } else {
        $_SESSION['error_message'] = "Failed to update profile. Please try again.";
    }
    
    $stmt->close();
    header("Location: settings_page.php");
    exit();
}

// If not POST request, redirect back
header("Location: settings_page.php");
exit();
?>