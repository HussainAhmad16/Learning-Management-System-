<?php
session_start();
include_once("../includes/config.php");
include_once("../includes/authentication.php");

try {
    if (isset($_POST)) {
        $unit_id = $_POST['unit_id'];
        $query = "SELECT * FROM lessons WHERE unit_id = '$unit_id'";
        $result = mysqli_query($conn, $query);

        if ($result) {
            if (mysqli_num_rows($result) > 0) {
                while ($row = mysqli_fetch_assoc($result)) {
                    $lesson_id = $row['lesson_id'];
                    $learner_id = $_POST['learner_id'];
                    $initiator_tab_id = $_SESSION["user_tab_id"];
                    $completion_status = "completed";
                    $created_at = date("Y-m-d H:i:s");

                    // Check if the record already exists
                    $check_query = "SELECT * FROM lesson_completion 
                                    WHERE user_tab_id = '$learner_id' 
                                    AND lesson_id = '$lesson_id' 
                                    AND unit_id = '$unit_id'";
                    $check_result = mysqli_query($conn, $check_query);

                    if ($check_result && mysqli_num_rows($check_result) > 0) {
                        // Update existing record
                        $update_query = "UPDATE lesson_completion 
                                         SET completion_status = '$completion_status', 
                                             created_at = '$created_at', 
                                             completion_actor = '$initiator_tab_id' 
                                         WHERE user_tab_id = '$learner_id' 
                                         AND lesson_id = '$lesson_id' 
                                         AND unit_id = '$unit_id'";
                        mysqli_query($conn, $update_query);
                    } else {
                        // Insert new record
                        $insert_query = "INSERT INTO lesson_completion (user_tab_id, lesson_id, unit_id, completion_status, created_at, completion_actor) 
                                         VALUES ('$learner_id', '$lesson_id', '$unit_id', '$completion_status', '$created_at','$initiator_tab_id')";
                        mysqli_query($conn, $insert_query);
                    }
                }

                echo "Lessons completed successfully.";
            } else {
                echo "No lessons found for the specified unit_id.";
            }
        } else {
            throw new Exception("Query execution failed.");
        }
    }
} catch (Exception $e) {
    echo "An error occurred: " . $e->getMessage();
}

?>
