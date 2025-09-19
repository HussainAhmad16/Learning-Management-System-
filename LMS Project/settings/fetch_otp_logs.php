<?php
include_once("../includes/config.php");

header('Content-Type: application/json');

// Query to fetch logs with formatted date and time
$query = "
    SELECT 
        ocl.course_id, 
        c.course_name, 
        u.name as changed_by, 
        ocl.old_status, 
        ocl.new_status, 
        DATE_FORMAT(ocl.changed_at, '%d %b, %Y %h:%i %p') as changed_at
    FROM otp_change_logs ocl
    JOIN courses c ON ocl.course_id = c.course_id
    JOIN users u ON ocl.changed_by = u.tab_id
    ORDER BY ocl.changed_at DESC
";

$result = $conn->query($query);

$logs = [];
if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $logs[] = $row;
    }
}

echo json_encode($logs);

$conn->close();
?>
