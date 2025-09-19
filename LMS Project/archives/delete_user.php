<?php
session_start();
include_once("../includes/authentication.php");
include_once("../includes/config.php");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['userId'])) {
        $userId = mysqli_real_escape_string($conn, $_POST['userId']); // Sanitize userId to prevent SQL injection

        // Begin a database transaction
        mysqli_begin_transaction($conn);

        $errorMessages = []; // Initialize an array to store error messages
        $actionLogs = [];    // Initialize an array to store log messages about actions taken

        try {
            // Disable foreign key checks
            $disableForeignKeyChecksQuery = "SET FOREIGN_KEY_CHECKS=0";
            if (!mysqli_query($conn, $disableForeignKeyChecksQuery)) {
                array_push($errorMessages, "Failed to disable foreign key checks: " . mysqli_error($conn));
            } else {
                array_push($actionLogs, "Foreign key checks disabled successfully.");
            }

            // Function to execute delete query, check for errors, and log actions
            function executeDeleteQuery($conn, $query, $description, &$errorMessages, &$actionLogs) {
                if (mysqli_query($conn, $query)) {
                    $affectedRows = mysqli_affected_rows($conn);
                    if ($affectedRows > 0) {
                        array_push($actionLogs, "$description ($affectedRows Items) have been deleted.");
                    } else {
                        array_push($actionLogs, "No $description found. Skipped deletion.");
                    }
                } else {
                    array_push($errorMessages, "Failed to delete $description. Error: " . mysqli_error($conn));
                }
            }

            // Perform deletion from related tables with descriptive messages
            $queries = [
                "DELETE FROM archive_assigned_courses WHERE user_tab_id = '$userId'" => "Assigned courses",
                "DELETE FROM archive_completed_courses WHERE user_tab_id = '$userId'" => "Completed courses",
                "DELETE FROM archive_completed_units WHERE user_tab_id = '$userId'" => "Completed units",
                "DELETE FROM last_played_lesson WHERE user_tab_id = '$userId'" => "Last played lessons",
                "DELETE FROM archive_lesson_completion WHERE user_tab_id = '$userId'" => "Lesson completions",
                "DELETE FROM success_otp WHERE user_tab_id = '$userId'" => "Success OTPs",
                "DELETE FROM suspend_data WHERE user_tab_id = '$userId'" => "Suspend data",
                "DELETE FROM archive_time_tracking WHERE user_tab_id = '$userId'" => "Time tracking records",
                "DELETE FROM user_log_history WHERE user_tab_id = '$userId'" => "User log history"
            ];

            foreach ($queries as $query => $description) {
                executeDeleteQuery($conn, $query, $description, $errorMessages, $actionLogs);
            }

            // Finally, delete the user
            $deleteUserQuery = "DELETE FROM archive_users WHERE user_tab_id = '$userId'";
            if (mysqli_query($conn, $deleteUserQuery)) {
                $affectedRows = mysqli_affected_rows($conn);
                if ($affectedRows > 0) {
                    array_push($actionLogs, "Double Check : User and related records has been deleted completely.");
                } else {
                    array_push($errorMessages, "No user found to delete.");
                }
            } else {
                array_push($errorMessages, "Failed to delete the user. Error: " . mysqli_error($conn));
            }

            if (!empty($errorMessages)) {
                // Rollback the transaction
                mysqli_rollback($conn);

                // Return error messages and action logs as a JSON response
                $response = [
                    'status' => 'error',
                    'message' => 'Deletion failed',
                    'errors' => $errorMessages,
                    'actions' => $actionLogs
                ];
                echo json_encode($response);
            } else {
                // Commit the transaction
                mysqli_commit($conn);

                // Return a success JSON response with the action logs
                $response = [
                    'status' => 'success',
                    'message' => 'User has been deleted successfully.',
                    'actions' => $actionLogs
                ];
                echo json_encode($response);
            }
        } catch (Exception $e) {
            // Rollback the transaction in case of an error
            mysqli_rollback($conn);

            // Return an error JSON response
            $response = [
                'status' => 'error',
                'message' => 'Deletion failed',
                'errors' => ['An error occurred during deletion: ' . $e->getMessage()],
                'actions' => $actionLogs
            ];
            echo json_encode($response);
        }
    } else {
        // Return an error if userId is not set
        $response = [
            'status' => 'error',
            'message' => 'User ID not provided.'
        ];
        echo json_encode($response);
    }
}
?>
