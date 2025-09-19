<?php
include_once("../includes/config.php");

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $course_id = $_POST['course_id'];
    
    // Sanitize and validate the course_id if needed
    
    // Perform the deletion query
    $deleteQuery = "DELETE FROM Courses WHERE course_id = ?";
    $stmt = $conn->prepare($deleteQuery);
    $stmt->bind_param("i", $course_id);

    if ($stmt->execute()) {
        // Redirect back to the course listing page after successful deletion
        header("Location: courses.php");
        exit();
    } else {
        // Handle the deletion error
        echo "Failed to delete the course.";
    }
} else {
    // Handle invalid or missing course_id
    echo "Invalid request.";
}
?>
