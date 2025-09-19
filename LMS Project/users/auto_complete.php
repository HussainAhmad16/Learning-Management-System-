<?php
// autocomplete.php
include_once("../includes/config.php");

$term = isset($_GET['term']) ? mysqli_real_escape_string($conn, $_GET['term']) : '';
$query = "SELECT CONCAT(first_name, ' ', last_name) AS value FROM users WHERE first_name LIKE '%$term%' OR last_name LIKE '%$term%'";
$result = mysqli_query($conn, $query);

$suggestions = array();
while ($row = mysqli_fetch_assoc($result)) {
  $suggestions[] = $row['value'];
}

echo json_encode($suggestions);
?>
