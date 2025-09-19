<?php
session_start();
include("../includes/head.php");
$uid=$_SESSION['user_tab_id'];
$time=time()+200;
$res=mysqli_query($conn,"update user_log_history set online_tracking_time=$time where user_tab_id=$uid");
?>