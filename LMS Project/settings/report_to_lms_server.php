<?php
session_start();
include_once("../includes/config.php");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $lessonId = $_POST['lessonId'];
    $reportToLMS = $_POST['reportToLMS'];

    $stmt = $conn->prepare("UPDATE lessons SET report_to_lms = ? WHERE lesson_id = ?");
    $stmt->bind_param("ii", $reportToLMS, $lessonId); // Use the correct variable names

    if ($stmt->execute()) {
        // Check if any rows were affected; if not, it means no record with the given lessonId was found.
        if ($stmt->affected_rows > 0) {
            $response = ['success' => true];
            echo json_encode($response);
        } else {
            http_response_code(404); // Not Found
            echo json_encode(['error' => 'Lesson not found']);
        }
    } else {
        http_response_code(500); 
        echo json_encode(['error' => 'Failed to update report_to_lms: ' . $stmt->error]);
    }

    $stmt->close();
    $conn->close();
} else {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid request']);
}
?>
