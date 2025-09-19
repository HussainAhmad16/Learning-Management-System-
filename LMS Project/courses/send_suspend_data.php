<?php
session_start();
include_once("../includes/config.php");
if (isset($_SESSION['role']) && $_SESSION['role'] === 'learner') {
    $lesson_id = $_POST['lesson_id'];
    $unit_id = $_POST['unit_id'];
    $user_tab_id = $_SESSION['user_tab_id'];
    $suspendData = $_POST['suspendData'];
    if (isset($_POST['suspendData']) && !empty($_POST['suspendData'])) {
        $suspendData = $_POST['suspendData'];
        // Check if suspend data already exists for the same lesson and user
        $checkSuspendDataQuery = "SELECT suspend_id FROM suspend_data WHERE lesson_id = ?";
        $checkSuspendDataStmt = $conn->prepare($checkSuspendDataQuery);
        $checkSuspendDataStmt->bind_param("i", $lesson_id);
        $checkSuspendDataStmt->execute();
        $checkSuspendDataStmt->store_result();
        if ($checkSuspendDataStmt->num_rows > 0) {
            // Suspend data already exists, update it
            $updateSuspendDataQuery = "UPDATE suspend_data SET suspend_data = ? WHERE user_tab_id = ? AND lesson_id = ?";
            $updateSuspendDataStmt = $conn->prepare($updateSuspendDataQuery);
            $updateSuspendDataStmt->bind_param("sii", $suspendData, $user_tab_id, $lesson_id);

            if ($updateSuspendDataStmt->execute()) {
                echo "Suspend data updated successfully!";
            } else {
                echo "Error updating suspend data in the database: " . $updateSuspendDataStmt->error;
            }
        } else {
            // Suspend data does not exist, insert new suspend data
            $insertSuspendDataQuery = "INSERT INTO suspend_data (user_tab_id, lesson_id, suspend_data) VALUES (?, ?, ?)";
            $suspendDataStmt = $conn->prepare($insertSuspendDataQuery);
            $suspendDataStmt->bind_param("iis", $user_tab_id, $lesson_id, $suspendData);
            if ($suspendDataStmt->execute()) {
                echo "Suspend data inserted successfully!";
            } else {
                echo "Error inserting suspend data into the database: " . $suspendDataStmt->error;
            }
        }
    } else {
        echo "Suspend data is empty; not inserting or updating.";
    }
} else {
    echo "Tracking is available for learners only.";
}
?>
