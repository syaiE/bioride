<?php
session_start();
require_once __DIR__ . 'auth.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // CSRF Token Validation
    if (isset($_POST['csrf_token']) && hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
        
        // Delete user from the database
        $stmt = $conn->prepare("DELETE FROM user_account_data WHERE id = ?");
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $stmt->close();

        // Destroy the session completely
        $_SESSION = array();
        session_destroy();

        // Redirect to the homepage
        header("Location: index.php?message=account_deleted");
        exit();

    } else {
        // CSRF token mismatch
        die("Invalid security token.");
    }
}
?>