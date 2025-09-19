<?php
session_start();
include("../includes/disable_cache.php");

// Check if the request method is POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Assuming you have a database connection established ($conn)
    
    $insertUserQuery = "INSERT INTO users (learning_permit, name, email, mob_num, registration_number, created_at) VALUES (?, ?, ?, ?, ?, ?)";
    $insertUserStmt = $conn->prepare($insertUserQuery);
    $insertUserStmt->bind_param("ssssss", $_SESSION['lpNo'], $_SESSION['name'], $_SESSION['email'], $_SESSION['mob_num_for_reg'], $_SESSION['reg_num_for_reg'], date('Y-m-d'));
    
    // Execute the query
    $insertUserStmt->execute();

    // Close the database connection if necessary
  
}
?>
