<?php
require("../includes/config.php");

function isOtpExists($unit_id, $user_tab_id, $conn)
{
    // Prepare the SQL query to check if OTP exists for the specified unit and lesson
    $checkOtpQuery = "SELECT COUNT(*) as count FROM success_otp WHERE unit_id = ? AND user_tab_id = ?";
    $checkOtpStmt = $conn->prepare($checkOtpQuery);
    $checkOtpStmt->bind_param("ii", $unit_id, $user_tab_id);
    $checkOtpStmt->execute();
    $result = $checkOtpStmt->get_result();
    $row = $result->fetch_assoc();
    $otpCount = $row['count'];

    // If there is at least one OTP entry, return true; otherwise, return false
    return $otpCount > 0;
}

// // Check if the unit_id and user_tab_id parameters are provided
// if (isset($_POST['unit_id']) && isset($_POST['user_tab_id'])) {
//     $unit_id = $_POST['unit_id'];
//     $user_tab_id = $_POST['user_tab_id'];
//     $otpExists = isOtpExists($unit_id, $user_tab_id, $conn);

//     // Return a JSON response
//     // echo json_encode(["exists" => $otpExists]);
// } else {
//     // Return 'false' by default if parameters are not provided
//     // echo json_encode(["exists" => false]);
// }
?>
