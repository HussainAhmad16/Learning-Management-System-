<?php
session_start();
include_once("../includes/config.php"); // Include your database connection file
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get the current user's ID from the session
    $user_tab_id = $_SESSION['user_tab_id'];
    // Get the form data
    $currentPassword = $_POST['currentPassword'];
    $newPassword = $_POST['newPassword'];

    // Initialize an error message variable
    $error = "";

    // Validate the input
    if (empty($currentPassword) || empty($newPassword)) {
        $error = "Please fill in all fields.";
    } else {
        
        $sql = "SELECT password FROM users WHERE tab_id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $user_tab_id);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 0) {
            $error = "User not found.";
        } else {
            $row = $result->fetch_assoc();
            $storedPassword = $row['password'];

            // Check if the current password matches
            if ($currentPassword === $storedPassword) {
                // Update the password in the database
                $updateSql = "UPDATE users SET password = ? WHERE tab_id = ?";
                $updateStmt = $conn->prepare($updateSql);
                $updateStmt->bind_param("ss", $newPassword, $user_tab_id);
                $updateStmt->execute();
                // Password updated successfully
                $successMessage = "Password updated successfully.";
            } else {
                $error = "Current password is incorrect.";
            }
        }
    }

    // Return a JSON response to the client
    if (empty($error)) {
        $response = array("success" => $successMessage);
        echo json_encode($response);
        
        // Echo the success message directly
        echo $successMessage;
    } else {
        $response = array("error" => $error);
        echo json_encode($response);
    }

    echo json_encode($response);
}
?>
