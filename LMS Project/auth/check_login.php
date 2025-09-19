<?php
include("../includes/config.php");
session_start();

$query = "SELECT unique_session_id FROM prevent_multi_login WHERE user_tab_id = '".$_SESSION['user_tab_id']."'";


$result = $conn->query($query);
foreach($result as $row){
    if($_SESSION['user_session_id'] != $row['unique_session_id']){
        $data['output']='logout';
        
    }else{
        $data['output']='login'.$_SESSION['user_session_id'];
    }
}
echo json_encode($data);

?>