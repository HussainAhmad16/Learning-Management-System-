<?php
session_start();
// error_reporting(E_ALL);
// ini_set('display_errors', 1);
include_once("../includes/head.php");
include_once("../includes/authentication.php");

if ($role === 'learner') {
    header('Location: no_access');
    exit;
}

echo '<script src="https://cdn.jsdelivr.net/npm/sweetalert2@10"></script>';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['move']) && $_POST['move'] === 'move') {
        echo "<script>
        Swal.fire({
            title: 'Archiving in progress',
            html: '<div class=\"text-wrap\" style=\"max-width: 100%; white-space: nowrap; overflow: hidden;\">' +
                  'This may take a bit longer as you are moving data in bulk.<br>Please wait... ' +
                  '<div id=\"loading-spinner\" style=\"display: inline-block;\">' +
                  '<i class=\"fa fa-spinner fa-spin\"></i> Archiving...</div></div>',
            icon: 'info',
            allowOutsideClick: false,
            showConfirmButton: false
        });
        </script>";

        ob_flush();
        flush();

        $conn->query("SET foreign_key_checks = 0");
        $daysInput = isset($_POST['daysInput']) ? intval($_POST['daysInput']) : 0;

        $checkLoginQuery = "
            SELECT ulh.user_tab_id, u.name, u.registration_number, ulh.login_time
            FROM user_log_history ulh
            INNER JOIN users u ON ulh.user_tab_id = u.tab_id
            WHERE ulh.login_time < NOW() - INTERVAL $daysInput DAY
        ";

        $loginResult = $conn->query($checkLoginQuery);
        if ($loginResult) {
            $conn->begin_transaction(); // Start the transaction
            try {
              while ($row = $loginResult->fetch_assoc()) {
    $user_tab_id = $row['user_tab_id'];
    $resultInsert = true;

    // Move data to archive tables
    $queries = [
        "INSERT INTO archive_time_tracking (user_tab_id, course_id, total_time_spent)
         SELECT user_tab_id, course_id, total_time_spent FROM time_tracking WHERE user_tab_id = '$user_tab_id';",

        "INSERT INTO archive_assigned_courses (user_tab_id, course_id, assigned_at, assigned_by)
         SELECT user_tab_id, course_id, created_at, assigned_by FROM assigned_courses WHERE user_tab_id = '$user_tab_id';",

        "INSERT INTO archive_lesson_completion (user_tab_id, lesson_id, unit_id, completion_status, completion_date)
         SELECT user_tab_id, lesson_id, unit_id, completion_status, created_at FROM lesson_completion WHERE user_tab_id = '$user_tab_id';",

        "INSERT INTO archive_completed_units (user_tab_id, unit_id, completion_date)
         SELECT user_tab_id, unit_id, created_at FROM completed_units WHERE user_tab_id = '$user_tab_id';",

        "INSERT INTO archive_completed_courses (user_tab_id, course_id, completion_date)
         SELECT user_tab_id, course_id, created_at FROM completed_courses WHERE user_tab_id = '$user_tab_id';",

        "INSERT INTO archive_users (user_tab_id, learning_permit, name, password, email, mob_num, registration_number, language, role, registered_at, archived_at, created_by, archived_by)
         SELECT tab_id, learning_permit, name, password, email, mob_num, registration_number, language, role, created_at, NOW(), created_by, '" . ($_SESSION['user_tab_id'] ?? '') . "' 
         FROM users WHERE tab_id = '$user_tab_id';"
    ];

    foreach ($queries as $query) {
        if (!$conn->query($query)) {
            throw new Exception("Error in INSERT query: " . $conn->error);
        }
    }

    // Insert into user_change_logs table
    $logQuery = "
        INSERT INTO user_change_logs (user_tab_id, changed_by, field_name, old_value, new_value, change_date)
        VALUES ('$user_tab_id', '" . ($_SESSION['user_tab_id'] ?? '') . "', 'Archives', 'Active', 'Deactivated', NOW())
    ";

    if (!$conn->query($logQuery)) {
        throw new Exception("Error in log INSERT query: " . $conn->error);
    }

    // DELETE queries
    $deleteQueries = [
        "DELETE FROM time_tracking WHERE user_tab_id = '$user_tab_id';",
        "DELETE FROM assigned_courses WHERE user_tab_id = '$user_tab_id';",
        "DELETE FROM lesson_completion WHERE user_tab_id = '$user_tab_id';",
        "DELETE FROM completed_units WHERE user_tab_id = '$user_tab_id';",
        "DELETE FROM completed_courses WHERE user_tab_id = '$user_tab_id';",
        "DELETE FROM users WHERE tab_id = '$user_tab_id';",
        "DELETE FROM success_otp WHERE user_tab_id = '$user_tab_id';",
        "DELETE FROM last_played_lesson WHERE user_tab_id = '$user_tab_id';"
    ];

    foreach ($deleteQueries as $deleteQuery) {
        if (!$conn->query($deleteQuery)) {
            throw new Exception("Error in DELETE query: " . $conn->error);
        }
    }
}


                $conn->commit(); // Commit the transaction
                $conn->query("SET foreign_key_checks = 1");

                echo "<script>
                    Swal.fire({
                        icon: 'success',
                        title: 'Success!',
                        text: 'Records Moved To Archive Successfully!',
                        timer: 1000,
                        showConfirmButton: false 
                    }).then(() => {
                        window.location.href = 'archives/move_to_archive';
                    });
                </script>";

            } catch (Exception $e) {
                // Rollback the transaction if any error occurs
                $conn->rollback();
                echo "<script>
                    Swal.fire({
                        icon: 'error',
                        title: 'Error!',
                        text: 'An error occurred: " . addslashes($e->getMessage()) . "',
                        confirmButtonColor: '#d33'
                    }).then((result) => {
                        if (result.isConfirmed || result.isDismissed) {
                            window.location.href = 'archives/move_to_archive';
                        }
                    });
                </script>";
            }

            $conn->close();
        }
    }
}
?>
</body>
