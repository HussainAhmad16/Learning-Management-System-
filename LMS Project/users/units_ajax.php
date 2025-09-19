<?php
include_once("../includes/config.php");
$cid = intval($_GET['course_id']);
$html = "";
$res = mysqli_query($conn, "SELECT unit_id, unit_name FROM units WHERE course_id=$cid");
if (mysqli_num_rows($res) > 0) {
    $html .= "<label class='form-label'>Units</label><div class='list-group'>";
    while ($u = mysqli_fetch_assoc($res)) {
        $unit_id = $u['unit_id'];
        $unit_name = htmlspecialchars($u['unit_name']);

        // count lessons
        $cnt_res = mysqli_query($conn, "SELECT COUNT(*) as cnt FROM lessons WHERE unit_id=$unit_id");
        $cnt = mysqli_fetch_assoc($cnt_res)['cnt'];
        mysqli_free_result($cnt_res);

        $html .= "<label class='list-group-item'>
                   <input type='checkbox' name='unit_ids[]' value='$unit_id'> 
                   $unit_name <small class='text-muted'>($cnt lessons)</small>
                  </label>";
    }
    $html .= "</div>";
} else {
    $html .= "<p class='text-muted'>No units found for this course.</p>";
}
echo $html;
