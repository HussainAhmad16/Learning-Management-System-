<?php
session_start();
include_once("../includes/authentication.php");
include_once("../includes/config.php");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['userId'])) {
        $userId = mysqli_real_escape_string($conn, $_POST['userId']); // Sanitize userId to prevent SQL injection

        // Query to get counts
        $completedUnitsQuery = "SELECT COUNT(*) as count FROM archive_completed_units WHERE user_tab_id = '$userId'";
        $completedLessonsQuery = "SELECT COUNT(*) as count FROM archive_lesson_completion WHERE user_tab_id = '$userId'";
        $completedCoursesQuery = "SELECT COUNT(*) as count FROM archive_completed_courses WHERE user_tab_id = '$userId'";

        $completedUnitsResult = mysqli_query($conn, $completedUnitsQuery);
        $completedLessonsResult = mysqli_query($conn, $completedLessonsQuery);
        $completedCoursesResult = mysqli_query($conn, $completedCoursesQuery);

        $completedUnitsCount = mysqli_fetch_assoc($completedUnitsResult)['count'];
        $completedLessonsCount = mysqli_fetch_assoc($completedLessonsResult)['count'];
        $completedCoursesCount = mysqli_fetch_assoc($completedCoursesResult)['count'];

        $response = [
            'status' => 'success',
            'counts' => [
                'completedUnits' => $completedUnitsCount,
                'completedLessons' => $completedLessonsCount,
                'completedCourses' => $completedCoursesCount
            ]
        ];
        echo json_encode($response);
    } else {
        $response = [
            'status' => 'error',
            'message' => 'User ID not provided.'
        ];
        echo json_encode($response);
    }
}
?>
