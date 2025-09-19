<?php
session_start();
include_once("../includes/config.php");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $courseId = $_POST['courseId'];
    $certificateStatus = $_POST['certificateStatus'];

    $stmt = $conn->prepare("UPDATE courses SET certificate_status = ? WHERE course_id = ?");
    $stmt->bind_param("ii", $certificateStatus, $courseId); 

    if ($stmt->execute()) {
        // Check if any rows were affected; if not, it means no record with the given course_id was found.
        if ($stmt->affected_rows > 0) {
            $response = ['success' => true];
            echo json_encode($response);
        } else {
            http_response_code(404); // Not Found
            echo json_encode(['error' => 'Course not found']);
        }
    } else {
        http_response_code(500); 
        echo json_encode(['error' => 'Failed to update Certificate status: ' . $stmt->error]);
    }
    

    $stmt->close();
    $conn->close();
} else {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid request']);
}
?>
