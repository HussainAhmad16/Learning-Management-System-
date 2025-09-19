<?php
include_once("../includes/config.php");
$uid = intval($_GET['user_tab_id']);
$html = "<option value=''>-- Select Course --</option>";
$res = mysqli_query($conn, "SELECT c.course_id, c.course_name 
                            FROM assigned_courses ac
                            JOIN courses c ON c.course_id = ac.course_id
                            WHERE ac.user_tab_id = $uid");
while ($r = mysqli_fetch_assoc($res)) {
    $html .= "<option value='{$r['course_id']}'>".htmlspecialchars($r['course_name'])."</option>";
}
echo $html;
?>