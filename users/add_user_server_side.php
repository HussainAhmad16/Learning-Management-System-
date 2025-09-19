<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();
include_once("../includes/config.php");
require('../vendor/autoload.php');
use Twilio\Rest\Client;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Retrieve form data
    $learning_permit = $_POST['learning_permit'];
    $first_name = $_POST['first_name'];
    $last_name = $_POST['last_name'];
    $user = $_POST['user'];
    $password = $_POST['password'];
    $email = $_POST['email'];
    $mob_num = $_POST['mob_num'];
    $registration_number = $_POST['registration_number'];
    $language = $_POST['language'];

    // Prepare the INSERT query
    $sql = "INSERT INTO users (learning_permit, first_name, last_name, user, password, email, mob_num, registration_number, language)
    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";

    // Prepare the statement
    $stmt = $conn->prepare($sql);

    // Bind parameters
    $stmt->bind_param(
        "sssssssss",
        $learning_permit,
        $first_name,
        $last_name,
        $user,
        $password,
        $email,
        $mob_num,
        $registration_number,
        $language
    );

    // Execute the query
    if ($stmt->execute()) {
        // Fetch the updated user list
        $query = "SELECT * FROM users";
        $result = mysqli_query($conn, $query);

        $users = array();
        while ($row = mysqli_fetch_assoc($result)) {
            $users[] = $row;
        }
    

  // Twilio configuration
  $account_sid = getenv('ACc33e1c28cd63ef85f1ddd3cdbc4ec900');
  $auth_token = getenv('e2d7f8569626a6c5e5a098f8b1fdf312');
  $twilio_number = "+12569603083";

  // Initialize Twilio client
  $client = new Client($account_sid, $auth_token);

  // Send SMS to the submitted phone number
  $client->messages->create(
      $mob_num, // Use the submitted phone number as the recipient
      [
          'from' => $twilio_number,
          'body' => "Greetings Learner!\nHere are your credentials for Login to DDC-LMS,\nUser ID / Name: $user\nPassword: $password"
      ]
  );

  // Return success response along with the updated user list
  $response = array(
      'status' => 'success',
      'users' => $users
  );
        echo json_encode($response);
    } else {
        // Return error response
        $response = array(
            "status" => "error",
            "message" => "Error occurred while adding user: " . mysqli_error($conn)
        );
        echo json_encode($response);
    }
    
    $stmt->close();
    $conn->close();
} else {
    $response = array(
        "status" => "error",
        "message" => "Invalid request method."
    );
    echo json_encode($response);
}
?>