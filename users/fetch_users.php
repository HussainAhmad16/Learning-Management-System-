<?php
session_start();

include_once("../includes/head.php");
if (!isset($_SESSION['loggedin'])) {
  header("Location: ../auth/login.php");
  exit; // Stop further execution
}

// Define the number of items per page
$itemsPerPage = 15;

// Get the current page from the query parameter
$currentPage = isset($_GET['page']) ? intval($_GET['page']) : 1;
$currentPage = max(1, $currentPage);

// Calculate the offset for pagination
$offset = ($currentPage - 1) * $itemsPerPage;

// Fetch limited users from the database based on pagination
$query = "SELECT * FROM users LIMIT $offset, $itemsPerPage";
$result = mysqli_query($conn, $query);

$users = array();
while ($row = mysqli_fetch_assoc($result)) {
  $users[] = $row;
}

// Include the user table content
include('user_table.php');
?>
