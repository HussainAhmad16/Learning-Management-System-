<?php
require_once('../includes/config.php');

// Check if the request method is POST (indicating an AJAX request)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_SESSION['loggedin']) && $role === 'learner') {
        $user_tab_id = $_SESSION['user_tab_id'];
        if (isset($_SESSION['course_id_for_time_tracking'])) {
            $course_id = $_SESSION['course_id_for_time_tracking'];
        }

        // Check if the user has completed the course
        $sql = "SELECT status FROM completed_courses WHERE user_tab_id = ? AND course_id = ?";
        $stmt = $conn->prepare($sql);
        if ($stmt) {
            $stmt->bind_param("ii", $user_tab_id, $course_id);
            $stmt->execute();
            $stmt->store_result();

            if ($stmt->num_rows == 0) {
                if (isset($_SESSION['lesson_content_time'])) {
                    $start_time = $_SESSION['lesson_content_time'];
                    $end_time = time();
                    $start_time_db = date('Y-m-d H:i:s', $start_time);
                    $end_time_db = date('Y-m-d H:i:s', $end_time);

                    // Insert the time tracking data into the database
                    $sql = "INSERT INTO time_tracking (user_tab_id, course_id, start_time, end_time) VALUES (?, ?, ?, ?)";
                    $stmt = $conn->prepare($sql);

                    if ($stmt) {
                        $stmt->bind_param("iiss", $user_tab_id, $course_id, $start_time_db, $end_time_db);
                        $stmt->execute();

                        if ($stmt->error) {
                            error_log('Database Error: ' . $stmt->error);
                            echo 'Failed: ' . $stmt->error;
                        }
                        else {
                            echo 'Success';
                            unset($_SESSION['lesson_content_time']);
                            unset($_SESSION['course_id_for_time_tracking']);
                        }
                    } else {
                        echo 'Database Error';
                    }
                }
            }
        }
    }
} else {
    // Handle non-POST requests, e.g., display an error message or redirect to an error page.
    echo 'This page is only accessible via AJAX POST requests.';
}

?> 