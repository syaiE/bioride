<?php
session_start();

// --- CSRF Token Generation ---
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
$csrf_token = $_SESSION['csrf_token'];

// --- Logout Processing ---
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['csrf_token']) && hash_equals($csrf_token, $_POST['csrf_token'])) {
        $_SESSION = array();
        session_destroy();
        header("Location: index.php");
        exit();
    } else {
        error_log("Invalid CSRF token on logout attempt.");
        die("Invalid security token. Please try again.");
    }
}

$page_title = "Logout";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?> - BioRide</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/driver.css">
    <script src="https://kit.fontawesome.com/a2e0c6ad5a.js" crossorigin="anonymous"></script>
</head>
<body class="logout-body">

<div class="logout-wrapper">
    <div class="logout-card shadow">
        <div class="logout-icon">
            <i class="fas fa-sign-out-alt"></i>
        </div>
        <h2 class="logout-title">Log Out?</h2>
        <p class="logout-text">Are you sure you want to log out from your account?</p>
        
        <form method="POST" action="user_logout.php">
            <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrf_token); ?>">
            <div class="logout-actions d-grid gap-2">
                <button type="submit" class="btn btn-primary btn-lg">Yes, Logout</button>
                <a href="javascript:history.back()" class="btn btn-outline-secondary btn-lg">No, Go Back</a>
            </div>
        </form>
    </div>
</div>

</body>
</html>
