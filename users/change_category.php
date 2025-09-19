<?php
session_start();
include_once("../includes/config.php");

header('Content-Type: application/json'); // Ensure response is JSON formatted

// Handle GET request to fetch the current category
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    if (!isset($_GET['registration_number']) || empty($_GET['registration_number'])) {
        http_response_code(400); // Bad Request
        echo json_encode(["status" => "error", "message" => "Registration number is required."]);
        exit();
    }

    $registrationNumber = $_GET['registration_number'];

    // Query the database for the current category
    $stmt = $conn->prepare("SELECT category FROM course_category_erp WHERE registration_number = ?");
    if (!$stmt) {
        error_log("Database error: " . $conn->error); // Log error
        http_response_code(500); // Internal Server Error
        echo json_encode(["status" => "error", "message" => "Internal server error occurred."]);
        exit();
    }

    $stmt->bind_param("s", $registrationNumber);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($row = $result->fetch_assoc()) {
        // Send success response
        echo json_encode(["status" => "success", "category" => $row['category']]);
    } else {
        // No record found, suggest adding a category
        echo json_encode([
            "status" => "no_record", 
            "message" => "The category for the user has not been stored due to manual registration or a technical error. Do you want to add the category for the user?"
        ]);
    }

    $stmt->close();
}

// Handle POST request to update the category or insert new one
elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input = json_decode(file_get_contents('php://input'), true);

    if (!isset($input['registration_number']) || !isset($input['new_category'])) {
        http_response_code(400); // Bad Request
        echo json_encode(["status" => "error", "message" => "Invalid input. Registration number and new category are required."]);
        exit();
    }

    $registrationNumber = $input['registration_number'];
    $newCategory = $input['new_category'];

    // Check if a record already exists for the registration number
    $checkStmt = $conn->prepare("SELECT category FROM course_category_erp WHERE registration_number = ?");
    $checkStmt->bind_param("s", $registrationNumber);
    $checkStmt->execute();
    $checkResult = $checkStmt->get_result();

    if ($checkResult->num_rows > 0) {
        // If a record exists, update it
        $stmt = $conn->prepare("UPDATE course_category_erp SET category = ? WHERE registration_number = ?");
        if (!$stmt) {
            error_log("Database error: " . $conn->error); // Log error
            http_response_code(500); // Internal Server Error
            echo json_encode(["status" => "error", "message" => "Internal server error occurred."]);
            exit();
        }

        $stmt->bind_param("ss", $newCategory, $registrationNumber);

        if ($stmt->execute()) {
            if ($stmt->affected_rows > 0) {
                echo json_encode(["status" => "success", "message" => "Category updated successfully."]);
            } else {
                http_response_code(400); // Bad Request (No changes made)
                echo json_encode(["status" => "error", "message" => "No changes made. The category might be the same."]);
            }
        } else {
            error_log("Error executing statement: " . $stmt->error); // Log error
            http_response_code(500); // Internal Server Error
            echo json_encode(["status" => "error", "message" => "Failed to update category."]);
        }

        $stmt->close();
    } else {
        // If no record exists, insert a new one
        $insertStmt = $conn->prepare("INSERT INTO course_category_erp (registration_number, category) VALUES (?, ?)");
        if (!$insertStmt) {
            error_log("Database error: " . $conn->error); // Log error
            http_response_code(500); // Internal Server Error
            echo json_encode(["status" => "error", "message" => "Internal server error occurred."]);
            exit();
        }

        $insertStmt->bind_param("ss", $registrationNumber, $newCategory);

        if ($insertStmt->execute()) {
            echo json_encode(["status" => "success", "message" => "Category added successfully for the user."]);
        } else {
            error_log("Error executing statement: " . $insertStmt->error); // Log error
            http_response_code(500); // Internal Server Error
            echo json_encode(["status" => "error", "message" => "Failed to add category."]);
        }

        $insertStmt->close();
    }

    $checkStmt->close();
}

// Handle unsupported request methods
else {
    http_response_code(405); // Method Not Allowed
    echo json_encode(["status" => "error", "message" => "Invalid request method."]);
}
?>
