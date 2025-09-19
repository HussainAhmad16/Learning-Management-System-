<?php
session_start();
include_once("../includes/config.php");

if (isset($_SESSION['role']) && $_SESSION['role'] === 'learner') {
    if (isset($_POST['lesson_id'], $_POST['user_id'])) {
        $lesson_id = $_POST['lesson_id'];
        $user_id = $_POST['user_id'];

        // Check if suspend data exists in the suspend_data table
        $checkSuspendDataQuery = "SELECT suspend_data FROM suspend_data WHERE lesson_id = ? AND user_tab_id = ?";
        $checkSuspendDataStmt = $conn->prepare($checkSuspendDataQuery);
        $checkSuspendDataStmt->bind_param("ii", $lesson_id, $user_id);
        $checkSuspendDataStmt->execute();
        $checkSuspendDataStmt->store_result();

        if ($checkSuspendDataStmt->num_rows > 0) {
            // Suspend data exists, fetch it
            $checkSuspendDataStmt->bind_result($suspend_data);
            $checkSuspendDataStmt->fetch();

            // Return suspend data along with the response
            echo "suspend_data_available|" . $suspend_data;
        } else {
            echo "suspend_data_not_available";
        }
    } else {
        echo "Invalid parameters";
    }
} else {
    echo "Tracking is available for learners only.";
}

if ($conn) {
    $conn->close();
}
?>
