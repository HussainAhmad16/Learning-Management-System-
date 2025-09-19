<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();

// Check if there is a SQL error in the session
$sql_error = isset($_SESSION['sql_error']) ? $_SESSION['sql_error'] : "Unknown SQL error";

// Display the error message
echo "Error in SQL query execution: " . $sql_error;

// Clear the SQL error from the session
unset($_SESSION['sql_error']);
?>
