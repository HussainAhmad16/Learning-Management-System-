<?php
session_start();
include_once("../includes/head.php");
include_once("../includes/authentication.php");

// Get user_tab_id and course_id from the session
$user_tab_id = $_SESSION['user_tab_id'];
$course_id = $_SESSION['course_id_for_time_tracking'];

if (isset($user_tab_id) && isset($course_id)) {
    $time_increase = 200 ; // You can change this as needed


    // Check if a record exists
    $checkQuery = "SELECT COUNT(*) FROM time_tracking WHERE user_tab_id = ? AND course_id = ?";
    $stmt = mysqli_prepare($conn, $checkQuery);

    if ($stmt === false) {
        die("Failed to prepare statement: " . mysqli_error($conn));
    }

    mysqli_stmt_bind_param($stmt, "ii", $user_tab_id, $course_id);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_bind_result($stmt, $recordCount);
    mysqli_stmt_fetch($stmt);
    mysqli_stmt_close($stmt);

    if ($recordCount > 0) {
        // Record exists; update it
        $updateQuery = "UPDATE time_tracking SET total_time_spent = total_time_spent + ? WHERE user_tab_id = ? AND course_id = ?";
    } else {
        // Record doesn't exist; insert a new one
        $updateQuery = "INSERT INTO time_tracking (user_tab_id, course_id, total_time_spent) VALUES (?, ?, ?)";
    }

    // Prepare the SQL query with placeholders
    $stmt = mysqli_prepare($conn, $updateQuery);

    if ($stmt === false) {
        die("Failed to prepare statement: " . mysqli_error($conn));
    }

    // Bind parameters
    if ($recordCount > 0) {
        mysqli_stmt_bind_param($stmt, "iii", $time_increase, $user_tab_id, $course_id);
    } else {
        mysqli_stmt_bind_param($stmt, "iii", $user_tab_id, $course_id, $time_increase);
    }

    // Execute the query
    if (mysqli_stmt_execute($stmt)) {
        echo "Time updated successfully";
    } else {
        echo "Time update failed: " . mysqli_stmt_error($stmt);
    }

    // Close the statement and connection
    mysqli_stmt_close($stmt);
    mysqli_close($conn);
} else {
    echo "Session data not found. Please make sure user_tab_id and course_id are set in the session.";
}
?>
