<?php
require('../includes/config.php');
session_start();
// Get the OTP sent by the client
$request_data = json_decode(file_get_contents("php://input"), true);
$client_otp = $request_data['otp'];
// Get the stored OTP from the session
$stored_otp = isset($_SESSION['otp']) ? $_SESSION['otp'] : null;
if ($stored_otp === $client_otp) {
    $response = ['valid' => true];
} else {
    $response = ['valid' => false];
}
header('Content-Type: application/json');
echo json_encode($response);
 ?>
