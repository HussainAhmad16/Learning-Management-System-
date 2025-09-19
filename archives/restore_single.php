<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();
include_once("../includes/config.php"); // Include your database connection file

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    try {
        $userId = isset($_POST["userId"]) ? $_POST["userId"] : null;

        if ($userId !== null) {
            $conn->query("SET foreign_key_checks = 0");
            $conn->begin_transaction(); // Start transaction

            $resultInsert = true;

            // Restore time_tracking data
            $query = "INSERT IGNORE INTO time_tracking (user_tab_id, course_id, total_time_spent)
                      SELECT user_tab_id, course_id, total_time_spent
                      FROM archive_time_tracking
                      WHERE user_tab_id = '$userId';";
            $resultInsert = $conn->query($query);

            // Restore assigned_courses data
            $query = "INSERT IGNORE INTO assigned_courses (user_tab_id, course_id, created_at, assigned_by)
                      SELECT user_tab_id, course_id, assigned_at, assigned_by
                      FROM archive_assigned_courses
                      WHERE user_tab_id = '$userId';";
            $resultInsert = $resultInsert && $conn->query($query);

            // Restore lesson_completion data
            $query = "INSERT IGNORE INTO lesson_completion (user_tab_id, lesson_id, unit_id, completion_status, created_at)
                      SELECT user_tab_id, lesson_id, unit_id, completion_status, completion_date
                      FROM archive_lesson_completion
                      WHERE user_tab_id = '$userId';";
            $resultInsert = $resultInsert && $conn->query($query);

            // Restore completed_units data
            $query = "INSERT IGNORE INTO completed_units (user_tab_id, unit_id, created_at)
                      SELECT user_tab_id, unit_id, completion_date
                      FROM archive_completed_units
                      WHERE user_tab_id = '$userId';";
            $resultInsert = $resultInsert && $conn->query($query);

            // Restore completed_courses data
            $query = "INSERT IGNORE INTO completed_courses (user_tab_id, course_id, created_at)
                      SELECT user_tab_id, course_id, completion_date
                      FROM archive_completed_courses
                      WHERE user_tab_id = '$userId';";
            $resultInsert = $resultInsert && $conn->query($query);

            // Restore users data
            $query = "INSERT IGNORE INTO users (tab_id, learning_permit, name, password, email, mob_num, registration_number, language, role, created_at, created_by)
                      SELECT user_tab_id, learning_permit, name, password, email, mob_num, registration_number, language, role, registered_at, created_by
                      FROM archive_users
                      WHERE user_tab_id = '$userId';";
            $resultInsert = $resultInsert && $conn->query($query);

            // Delete from archive tables
            $deleteQueries = [
                "DELETE FROM archive_time_tracking WHERE user_tab_id = '$userId';",
                "DELETE FROM archive_assigned_courses WHERE user_tab_id = '$userId';",
                "DELETE FROM archive_lesson_completion WHERE user_tab_id = '$userId';",
                "DELETE FROM archive_completed_units WHERE user_tab_id = '$userId';",
                "DELETE FROM archive_completed_courses WHERE user_tab_id = '$userId';",
                "DELETE FROM archive_users WHERE user_tab_id = '$userId';",
                "DELETE FROM theory_passed_users WHERE user_tab_id = '$userId';"
            ];

            foreach ($deleteQueries as $deleteQuery) {
                if (!$conn->query($deleteQuery)) {
                    throw new Exception("Error deleting records: " . $conn->error);
                }
            }

            // Logging the user restoration
            $changedBy = $_SESSION['user_tab_id'];
            $logQuery = "INSERT INTO user_change_logs (user_tab_id, changed_by, field_name, old_value, new_value, change_date)
                         VALUES ('$userId', '$changedBy', 'Archives', 'Deactive', 'Activated', NOW())";
            
            if (!$conn->query($logQuery)) {
                throw new Exception("Error logging change: " . $conn->error);
            }

            $conn->commit(); // Commit transaction if all queries succeed
            $conn->query("SET foreign_key_checks = 1");

            if ($resultInsert === false) {
                throw new Exception("Error restoring user.");
            }

            echo "User successfully restored!";
            
        } else {
            throw new Exception("Invalid user ID.");
        }
    } catch (Exception $e) {
        echo "Exception: " . $e->getMessage();
        $conn->rollback();
    } finally {
        $conn->close();
    }
} else {
    echo "Invalid request method.";
}
?>
