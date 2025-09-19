<?php
require('../includes/config.php');
session_start();

// Get the OTP sent by the client
$request_data = json_decode(file_get_contents("php://input"), true);
$client_otp = $request_data['otp'];

// Get the stored OTP from the session
$stored_otp = isset($_SESSION['otp']) ? $_SESSION['otp'] : null;

try {
    if ($stored_otp === $client_otp) {
        // OTP is valid
        unset($_SESSION['otp']);

        // Check if a user with the same registration number already exists
        $checkUserQuery = "SELECT * FROM users WHERE registration_number = ?";
        $checkUserStmt = $conn->prepare($checkUserQuery);
        $checkUserStmt->bind_param("s", $_SESSION['reg_num_for_reg']);
        $checkUserStmt->execute();
        $checkUserResult = $checkUserStmt->get_result();

        if ($checkUserResult->num_rows > 0) {
            // User exists with the same registration number
            $userRow = $checkUserResult->fetch_assoc();
            if (empty($userRow['password'])) {
                // User has an empty or null password, send response 'valid'
                $response = ['valid' => true, 'message' => 'User with empty password already exists.'];
            } else {
                // User has a non-empty password, send response 'invalid'
                $response = ['valid' => false, 'message' => 'User Already Exists.'];
            }
        } else {
            // User does not exist, proceed with registration
            $insertUserQuery = "INSERT INTO users (learning_permit, name, email, mob_num, registration_number, created_at) VALUES (?, ?, ?, ?, ?, ?)";
            $insertUserStmt = $conn->prepare($insertUserQuery);
            $insertUserStmt->bind_param("ssssss", $_SESSION['lpNo'], $_SESSION['name'], $_SESSION['email'], $_SESSION['mob_num_for_reg'], strtoupper($_SESSION['reg_num_for_reg']), date('Y-m-d'));
            $insertUserStmt->execute();
            $response = ['valid' => true, 'message' => 'Registration Successful'];
        }
    } else {
        $response = ['valid' => false, 'message' => 'Invalid OTP. Please try again.'];
    }
} catch (Exception $e) {
    $response = ['valid' => false, 'message' => 'Error: ' . $e->getMessage()];
}

header('Content-Type: application/json');
echo json_encode($response);
?>
