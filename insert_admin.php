<?php
// insert_admin.php

include 'conn.php';

// Admin details
$fullname = "Admin BioRide";
$email = "admin@bioride.com";
$raw_password = "admin123456";

// Hash the password using password_hash
$hashed_password = password_hash($raw_password, PASSWORD_DEFAULT);

// Check if the admin already exists
$check = mysqli_query($conn, "SELECT * FROM admins WHERE email = '$email'");

if (mysqli_num_rows($check) == 0) {
    // Insert new admin
    $insert = mysqli_query($conn, "INSERT INTO admins (fullname, email, password) 
                                   VALUES ('$fullname', '$email', '$hashed_password')");

    if ($insert) {
        echo "✅ Admin account inserted successfully.";
    } else {
        echo "❌ Insert failed: " . mysqli_error($conn);
    }
} else {
    echo "⚠️ Admin with this email already exists.";
}
?>
