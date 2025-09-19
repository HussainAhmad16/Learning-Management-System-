<?php
// session_start();
$host = "localhost"; /* Host name */
$user = "hussain_adnan"; /* User */
$password = "Adandar@9"; /* Password */
$dbname = "hussain_lms"; /* Database name */
$conn = mysqli_connect($host, $user, $password, $dbname);

if (!$conn) {
    die("Connection error: " . mysqli_connect_error());
}

// Set UTF-8 character set
mysqli_set_charset($conn, "utf8");
  date_default_timezone_set('Asia/Dubai');

?>
