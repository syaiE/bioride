<?php
require_once 'conn.php';

$token = $_GET['token'] ?? '';
$error = '';
$success = '';
$user_email = '';
$is_valid_token = false;

date_default_timezone_set('Asia/Kuala_Lumpur');

// Validate the token from the URL first
if ($token) {
    $sql = "SELECT user_email FROM user_account_data WHERE reset_token = ? AND reset_token_expiry > NOW()";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $token);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($user = $result->fetch_assoc()) {
        $is_valid_token = true;
        $user_email = $user['user_email'];
    } else {
        $error = 'This password reset link is invalid or has expired. Please request a new one.';
    }
    $stmt->close();
} else {
    $error = 'No reset token provided. Please use the link from your email.';
}

// Handle the form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $is_valid_token) {
    $new_password = $_POST['new_password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    $posted_token = $_POST['token'] ?? '';

    // Basic validation
    if ($posted_token !== $token) {
        $error = "Form submission error. Please try again.";
    } elseif (empty($new_password) || empty($confirm_password)) {
        $error = "Please fill in both password fields.";
    } elseif ($new_password !== $confirm_password) {
        $error = "The passwords do not match.";
    } elseif (strlen($new_password) < 8) { // Example: Add a length check
        $error = "Password must be at least 8 characters long.";
    } else {
        // All checks passed, update the password
        $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
        
        $sql_update = "UPDATE user_account_data SET user_password = ?, reset_token = NULL, reset_token_expiry = NULL WHERE reset_token = ?";
        $stmt_update = $conn->prepare($sql_update);
        $stmt_update->bind_param("ss", $hashed_password, $token);
        
        if ($stmt_update->execute()) {
            $success = 'Your password has been reset successfully! You will be redirected to the login page shortly.';
            header("refresh:3;url=index.php"); // Redirect after 3 seconds
        } else {
            $error = 'Failed to update password. Please try again.';
        }
        $stmt_update->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Reset Password - BioRide</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css" rel="stylesheet">
    <style>
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, 'Open Sans', 'Helvetica Neue', sans-serif;
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .form-container {
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 450px;
            overflow: hidden;
            animation: fadeIn 0.5s ease-out;
        }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(-20px); } to { opacity: 1; transform: translateY(0); } }
        
        .form-header {
            background: linear-gradient(135deg, #007bff 0%, #0056b3 100%);
            color: white;
            padding: 30px;
            text-align: center;
        }
        .form-header h1 {
            font-size: 24px;
            margin: 0;
            font-weight: 600;
        }
        
        .form-body {
            padding: 40px;
        }
        
        .form-control:focus {
            border-color: #007bff;
            box-shadow: 0 0 0 0.25rem rgba(0, 123, 255, 0.25);
        }
        
        .btn-primary {
            background-color: #007bff;
            border-color: #007bff;
            padding: 12px;
            font-weight: 600;
        }
        .btn-primary:hover {
            background-color: #0056b3;
            border-color: #0056b3;
        }
        
        .back-link {
            text-align: center;
            margin-top: 20px;
        }
        .back-link a {
            color: #007bff;
            text-decoration: none;
            font-weight: 500;
        }
    </style>
</head>
<body>
    <div class="form-container">
        <div class="form-header">
            <h1><i class="fas fa-key"></i> Set New Password</h1>
        </div>
        <div class="form-body">
            
            <?php if ($success): ?>
                <div class="alert alert-success"><?= $success; ?></div>
            <?php elseif ($error): ?>
                <div class="alert alert-danger"><?= htmlspecialchars($error); ?></div>
                <div class="back-link">
                    <a href="index.php"><i class="fas fa-arrow-left"></i> Back to Login</a>
                </div>
            <?php else: // Show the form only if the token is valid and not yet used ?>
                <p class="text-center text-muted">Create a new, secure password for your account: <br><strong><?= htmlspecialchars($user_email); ?></strong></p>
                <form method="POST">
                    <input type="hidden" name="token" value="<?= htmlspecialchars($token) ?>">
                    
                    <div class="mb-3">
                        <label for="new_password" class="form-label">New Password</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fas fa-lock"></i></span>
                            <input type="password" class="form-control" id="new_password" name="new_password" placeholder="Enter new password" required>
                        </div>
                    </div>
                    
                    <div class="mb-4">
                        <label for="confirm_password" class="form-label">Confirm New Password</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fas fa-lock"></i></span>
                            <input type="password" class="form-control" id="confirm_password" name="confirm_password" placeholder="Confirm new password" required>
                        </div>
                    </div>
                    
                    <button type="submit" class="btn btn-primary w-100">Reset Password</button>
                </form>
            <?php endif; ?>

        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>