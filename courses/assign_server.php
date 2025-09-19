<?php
session_start();
include('../includes/config.php');
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $user_id = $_POST["user_id"];
    $assigned_courses = $_POST["assigned_courses"];
    $success = true; // Flag to track if the assignment was successful
    foreach ($assigned_courses as $course_id) {
    
        $checkAssignmentQuery = "SELECT * FROM assigned_courses WHERE user_tab_id = '$user_id' AND course_id = '$course_id'";
        $result = mysqli_query($conn, $checkAssignmentQuery);
        
        if (mysqli_num_rows($result) > 0) {
            $course_info_query = "SELECT course_name FROM courses WHERE course_id = '$course_id'";
            $course_info_result = mysqli_query($conn, $course_info_query);
            $course_info = mysqli_fetch_assoc($course_info_result);

            $success = false;
            $_SESSION['course_assigned'] = "Assignment Failed: Course '{$course_info['course_name']}' is already assigned to this user.";
            break; 
        }
        
     
        $current_date = date("Y-m-d H:i:s"); 
        $assigned_by=$_SESSION['user_tab_id'];
       $assignCourseQuery = "INSERT INTO assigned_courses (user_tab_id, course_id, created_at, assigned_by) 
                      VALUES ('$user_id', '$course_id', '$current_date', $assigned_by)";

        if (!mysqli_query($conn, $assignCourseQuery)) {
            $success = false;
            break; 
        }
    }

    if ($success) {
        $_SESSION['course_assigned'] = "Assignment Success";
    }

    header("Location: assign_course.php");
}
?>
