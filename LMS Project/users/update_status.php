<?php
session_start();
include_once("../includes/config.php");

if (!isset($_SESSION['loggedin'])) {
  header("Location: ../auth/login.php");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['userId']) && isset($_POST['status'])) {
  $userId = $_POST['userId'];
  $status = $_POST['status'];

  // Update the status in the database
  $updateQuery = "UPDATE users SET status = $status WHERE tab_id = $userId";
  if (mysqli_query($conn, $updateQuery)) {
    $response = array('status' => 'success');
    echo json_encode($response);
  } else {
    $response = array('status' => 'error');
    echo json_encode($response);
  }
}


?>
