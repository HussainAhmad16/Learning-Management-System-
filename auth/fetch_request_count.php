<?php
// fetch_request_count.php
session_start();
include_once("../includes/config.php");

// Check user permissions if necessary

$query = "SELECT COUNT(*) AS pending_requests FROM employee_access_requests WHERE status = 'pending'";
$result = mysqli_query($conn, $query);
$row = mysqli_fetch_assoc($result);
$pendingRequests = $row['pending_requests'];

// Output the result as JSON
echo json_encode(array('pending_requests' => $pendingRequests));
?>
