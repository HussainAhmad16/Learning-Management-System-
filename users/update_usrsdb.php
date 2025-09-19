<?php

include_once("../includes/config.php");

// Assuming you are using the POST method to submit the form data
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Assuming you have the action parameter in the form
    $action = $_POST["action"];

    if ($action === "update") {
        $user_id = $_POST['tab_id'];
        $company_name = $_POST['company_name'];
        $learning_permit = $_POST['learning_permit'];
        $first_name = $_POST['first_name'];
        $last_name = $_POST['last_name'];
        $user = $_POST['user'];
        $password = $_POST['password'];
        $email = $_POST['email'];
        $registration_number = $_POST['registration_number'];
        $language = $_POST['language'];
        $role = $_POST['role'];
        // ... (retrieve other form fields similarly)

        // Assuming you have a SQL query to update the user data
        $updateQuery = "UPDATE users SET 
        company_name='$company_name', 
        learning_permit='$learning_permit', 
        first_name='$first_name', 
        last_name='$last_name', 
        user='$user', 
        password='$password', 
        email='$email', 
        registration_number='$registration_number', 
        language='$language', 
        role='$role' 
        WHERE tab_id = $user_id";
        
        if ($conn->query($sql) === TRUE) {
            $response = array("status" => "success");
        } else {
            $response = array("status" => "error", "message" => "Error updating user data: " . $conn->error);
        }

        echo json_encode($response);
    }
}

$conn->close();

?>
