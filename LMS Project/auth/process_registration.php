<?php
require('../includes/config.php');
require('reg_query.php');
session_start();

// Check if the registration was successful (flag set in validate_otp_reg.php)
if (isset($_SESSION['registration_success']) && $_SESSION['registration_success']) {
    $insertUserQuery = insertUserQuery($conn);
    $insertUserStmt = $conn->prepare($insertUserQuery);
    $insertUserStmt->bind_param("ssssss", $_SESSION['lpNo'], $_SESSION['name'], $_SESSION['email'], $_SESSION['mob_num_for_reg'], $_SESSION['reg_num_for_reg'], date('Y-m-d'));

    if ($insertUserStmt->execute()) {
        // Success
        unset($_SESSION['registration_success']);
        unset($_SESSION['otp']);
        header("Location: success_page.php"); // Redirect to the success page
        exit;
    } else {
        // Failure with SQL error
        $_SESSION['sql_error'] = $insertUserStmt->error; // Save the error in session
        header("Location: error_page.php"); // Redirect to the error page
        exit;
    }
} else {
    // Invalid access without successful OTP verification
    header("Location: error_page.php");
    exit;
}
?>
