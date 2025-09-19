<?php
require("../includes/config.php");
session_start();

$unit_id = $_POST['unit_id'];
$insertQuery = "INSERT INTO success_otp (user_tab_id, unit_id, otp) VALUES (?, ?, ?)";

// Assuming you have the user_tab_id in the session.
$user_tab_id = $_SESSION['user_tab_id'];
$otp = $_SESSION['otp'];

// Prepare the SQL statement.
$insertStmt = $conn->prepare($insertQuery);

// Bind the parameters to the prepared statement.
$insertStmt->bind_param("iii", $user_tab_id, $unit_id, $otp);

// Create an associative array for the response
$response = array();

// Execute the prepared statement to insert the data.
if ($insertStmt->execute()) {
    unset($_SESSION['otp']);
    
    // Set a success message in the response array
    $response['success'] = true;
    $response['message'] = "Data inserted successfully!";
} else {
    // An error occurred while inserting data. Set an error message in the response array.
    $response['success'] = false;
    $response['message'] = "Error: " . $insertStmt->error;
}

// Close the prepared statement and the database connection.
$insertStmt->close();
$conn->close();

// Send the JSON response to the AJAX call
header('Content-Type: application/json');
echo json_encode($response);
?>
