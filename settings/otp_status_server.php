<?php
session_start();
include_once("../includes/config.php");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get logged-in user information
    if (!isset($_SESSION['user_tab_id'])) {
        http_response_code(403); // Forbidden
        echo json_encode(['error' => 'User not logged in']);
        exit();
    }
    
    $loggedInUserId = $_SESSION['user_tab_id']; // assuming this session variable contains the user_tab_id
    $courseId = $_POST['courseId'];
    $otpStatus = $_POST['otpStatus'];

    // Start a transaction
    $conn->begin_transaction();
    
    try {
        // First, fetch the current otp_status for logging
        $stmt = $conn->prepare("SELECT otp_status FROM courses WHERE course_id = ?");
        $stmt->bind_param("i", $courseId);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();
            $oldOtpStatus = $row['otp_status'];
        } else {
            // If the course is not found, return a 404 response
            http_response_code(404); // Not Found
            echo json_encode(['error' => 'Course not found']);
            exit();
        }

        // Update the OTP status
        $stmt = $conn->prepare("UPDATE courses SET otp_status = ? WHERE course_id = ?");
        $stmt->bind_param("ii", $otpStatus, $courseId); 

        if ($stmt->execute() && $stmt->affected_rows > 0) {
            // Log the change
            $logStmt = $conn->prepare("INSERT INTO otp_change_logs (course_id, changed_by, old_status, new_status) VALUES (?, ?, ?, ?)");
            $logStmt->bind_param("iiii", $courseId, $loggedInUserId, $oldOtpStatus, $otpStatus);
            $logStmt->execute();
            
            // Commit transaction after successful update and logging
            $conn->commit();

            $response = ['success' => true];
            echo json_encode($response);
        } else {
            http_response_code(500); // Internal Server Error
            echo json_encode(['error' => 'Failed to update OTP status or no changes made']);
        }

    } catch (Exception $e) {
        // Rollback on any failure
        $conn->rollback();
        http_response_code(500);
        echo json_encode(['error' => 'Transaction failed: ' . $e->getMessage()]);
    }

    // Close the statement and connection
    $stmt->close();
    $logStmt->close();
    $conn->close();

} else {
    http_response_code(400); // Bad Request
    echo json_encode(['error' => 'Invalid request']);
}
?>
