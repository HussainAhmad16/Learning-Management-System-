<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();
include_once("../includes/config.php"); // Include your database connection file

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get the user ID from the POST data
    $userId = isset($_POST["userId"]) ? $conn->real_escape_string($_POST["userId"]) : null;

    if ($userId !== null) {
        $conn->query("SET foreign_key_checks = 0");
        $conn->begin_transaction(); // Start a transaction

        $resultInsert = true; // Variable to track success of insert queries

        // Move data from time_tracking
        $query = "INSERT INTO archive_time_tracking (user_tab_id, course_id, total_time_spent)
                  SELECT user_tab_id, course_id, total_time_spent
                  FROM time_tracking
                  WHERE user_tab_id = '$userId';";
        $resultInsert = $resultInsert && $conn->query($query);

        // Move data from assigned_courses
        $query = "INSERT INTO archive_assigned_courses (user_tab_id, course_id, assigned_at, assigned_by)
                  SELECT user_tab_id, course_id, created_at, assigned_by
                  FROM assigned_courses
                  WHERE user_tab_id = '$userId';";
        $resultInsert = $resultInsert && $conn->query($query);

        // Move data from lesson_completion
        $query = "INSERT INTO archive_lesson_completion (user_tab_id, lesson_id, unit_id, completion_status, completion_date)
                  SELECT user_tab_id, lesson_id, unit_id, completion_status, created_at
                  FROM lesson_completion
                  WHERE user_tab_id = '$userId';";
        $resultInsert = $resultInsert && $conn->query($query);

        // Move data from completed_units
        $query = "INSERT INTO archive_completed_units (user_tab_id, unit_id, completion_date)
                  SELECT user_tab_id, unit_id, created_at
                  FROM completed_units
                  WHERE user_tab_id = '$userId';";
        $resultInsert = $resultInsert && $conn->query($query);

        // Move data from completed_courses
        $query = "INSERT INTO archive_completed_courses (user_tab_id, course_id, completion_date)
                  SELECT user_tab_id, course_id, created_at
                  FROM completed_courses
                  WHERE user_tab_id = '$userId';";
        $resultInsert = $resultInsert && $conn->query($query);

        // Move data from users
        $archivedBy = isset($_SESSION['user_tab_id']) && is_numeric($_SESSION['user_tab_id']) ? (int)$_SESSION['user_tab_id'] : 0;
        $query = "INSERT INTO archive_users (user_tab_id, learning_permit, name, password, email, mob_num, registration_number, language, role, registered_at, archived_at, created_by, archived_by)
                  SELECT tab_id, learning_permit, name, password, email, mob_num, registration_number, language, role, created_at, NOW(), created_by, $archivedBy
                  FROM users
                  WHERE tab_id = '$userId';";
        $resultInsert = $resultInsert && $conn->query($query);

        // Execute individual DELETE statements for each table for the specified user
        $deleteQueries = array(
            "DELETE FROM time_tracking WHERE user_tab_id = '$userId';",
            "DELETE FROM assigned_courses WHERE user_tab_id = '$userId';",
            "DELETE FROM lesson_completion WHERE user_tab_id = '$userId';",
            "DELETE FROM completed_units WHERE user_tab_id = '$userId';",
            "DELETE FROM completed_courses WHERE user_tab_id = '$userId';",
            "DELETE FROM users WHERE tab_id = '$userId';",
            "DELETE FROM success_otp WHERE user_tab_id = '$userId';",
            "DELETE FROM last_played_lesson WHERE user_tab_id = '$userId';",
            // "DELETE FROM user_log_history WHERE user_tab_id = '$userId';" // Uncomment if needed
        );

        $resultDelete = true; // Variable to track success of delete queries
        foreach ($deleteQueries as $deleteQuery) {
            if (!$conn->query($deleteQuery)) {
                echo "Error deleting records: " . $conn->error;
                $resultDelete = false;
            }
        }

        // Log the change
        $logQuery = "
            INSERT INTO user_change_logs (user_tab_id, changed_by, field_name, old_value, new_value, change_date)
            VALUES ('$userId', $archivedBy, 'Archives', 'Active', 'Deactivated', NOW())
        ";

        if (!$conn->query($logQuery)) {
            echo "Error logging change: " . $conn->error;
            $resultInsert = false; // Ensure transaction rolls back if logging fails
        }

        // Commit or rollback the transaction
        if ($resultInsert && $resultDelete) {
            $conn->commit();
            $conn->query("SET foreign_key_checks = 1");
            echo "User successfully moved to archive!";
        } else {
            $conn->rollback();
            echo "Error moving user to archive.";
        }

        $conn->close();
    } else {
        echo "Invalid user ID.";
    }
} else {
    echo "Invalid request method.";
}
?>
