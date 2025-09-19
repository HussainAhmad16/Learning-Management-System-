<?php
session_start();
include_once("../includes/authentication.php");
include_once("../includes/conn.php"); // Ensure you include your database connection

if ($_SERVER["REQUEST_METHOD"] == "GET") {
    // Example of how to return the status
    $response = array();

    // Check if status file or status variable exists
    if (file_exists('status.txt')) {
        $response['status'] = file_get_contents('status.txt');
    } else {
        $response['status'] = 'Archiving not started';
    }

    echo json_encode($response);
}
?>
