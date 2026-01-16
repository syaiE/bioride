<?php
// user_data.php - Universal user data handler
// Include this file after auth.php on all pages that need user profile data

if (!isset($user_id) || !isset($conn)) {
    // Make sure auth.php is included first
    die('Error: Please include auth.php before user_data.php');
}

// Check if user data is already loaded to avoid duplicate queries
if (!isset($user) || empty($user)) {
    // Fetch current user details for profile display
    $stmt = $conn->prepare("SELECT user_firstname, user_lastname, user_username, user_email, phone, user_profile_pic FROM user_account_data WHERE id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $user = $stmt->get_result()->fetch_assoc();
    $stmt->close();
    
    // If user not found, logout for security
    if (!$user) {
        header("Location: user_logout.php");
        exit();
    }
    
    // Update session variables with fresh data
    $_SESSION['user_username'] = $user['user_username'];
    $_SESSION['user_email'] = $user['user_email'];
    $_SESSION['user_firstname'] = $user['user_firstname'];
    $_SESSION['user_lastname'] = $user['user_lastname'];
}

// Helper function to get profile picture URL
function getUserProfilePicture($user) {
    $default_pic = 'assets/css/pic/default_profile.png';
    
    if (empty($user['user_profile_pic'])) {
        return $default_pic;
    }
    
    $profile_pic_path = 'uploads/' . $user['user_profile_pic'];
    
    // Check if file actually exists
    if (file_exists($profile_pic_path)) {
        return $profile_pic_path;
    }
    
    return $default_pic;
}

// Helper function to get user display name
function getUserDisplayName($user) {
    if (!empty($user['user_firstname']) && !empty($user['user_lastname'])) {
        return htmlspecialchars($user['user_firstname'] . ' ' . $user['user_lastname']);
    } elseif (!empty($user['user_username'])) {
        return htmlspecialchars($user['user_username']);
    }
    return 'User';
}
?>