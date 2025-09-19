<?php
include_once("../includes/config.php");
$q = trim($_GET['q'] ?? '');
$q = mysqli_real_escape_string($conn, $q);

$sql = "SELECT tab_id, registration_number, learning_permit, name, email, mob_num 
        FROM users 
        WHERE registration_number='$q' 
           OR learning_permit='$q' 
           OR name LIKE '%$q%' 
        LIMIT 1";

$res = mysqli_query($conn, $sql);

if ($row = mysqli_fetch_assoc($res)) {
    echo json_encode([
        "status" => "ok",
        "user_tab_id" => $row['tab_id'],
        "registration_number" => $row['registration_number'],
        "learning_permit" => $row['learning_permit'],
        "name" => $row['name'],
        "email" => $row['email'],
        "mob_num" => $row['mob_num']
    ]);
} else {
    echo json_encode(["status"=>"error"]);
}
