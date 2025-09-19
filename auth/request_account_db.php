<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once('../includes/config.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get and sanitize input
    $employee_id = filter_input(INPUT_POST, 'employee_id', FILTER_SANITIZE_SPECIAL_CHARS);
    $full_name = filter_input(INPUT_POST, 'full_name', FILTER_SANITIZE_SPECIAL_CHARS);
    $mobile_number = filter_input(INPUT_POST, 'mobile_number', FILTER_SANITIZE_SPECIAL_CHARS);
    $email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);

    // Initialize response array
    $response = ['status' => 'error', 'message' => 'An unexpected error occurred.'];

    try {
        // Check if employee_id is more than 5 digits
        if (strlen($employee_id) > 5) {
            $response['message'] = 'This request form is not for students. Sorry, you can register by entering your registration number and clicking on submit on the recent page, which will lead you to the registration process for students/learners.';
        } elseif (empty($employee_id) || empty($full_name) || empty($mobile_number) || empty($email)) {
            $response['message'] = 'All fields are required!';
        } else {
            // Check if employee_id already exists in the user table
            $stmt = $conn->prepare("SELECT COUNT(*) FROM users WHERE registration_number = ?");
            $stmt->bind_param('s', $employee_id);
            $stmt->execute();
            $stmt->bind_result($count);
            $stmt->fetch();
            $stmt->close();

            if ($count > 0) {
                $response['message'] = 'An account with this employee ID already exists. Please login instead using your credentials or reach IT for further assistance.';
            } else {
                // Check if employee_id already exists in the employee_access_requests table
                $stmt = $conn->prepare("SELECT COUNT(*) FROM employee_access_requests WHERE employee_id = ?");
                $stmt->bind_param('s', $employee_id);
                $stmt->execute();
                $stmt->bind_result($count);
                $stmt->fetch();
                $stmt->close();

                if ($count > 0) {
                    $response['message'] = 'A request with this employee ID has already been submitted.';
                } else {
                    // Prepare SQL statement for inserting new request
                    $stmt = $conn->prepare("INSERT INTO employee_access_requests (employee_id, full_name, mobile_number, email, status) VALUES (?, ?, ?, ?, 'pending')");
                    
                    if (!$stmt) {
                        throw new Exception('Error preparing statement: ' . $conn->error);
                    }

                    $stmt->bind_param('ssss', $employee_id, $full_name, $mobile_number, $email);

                    // Execute and check if successful
                    if ($stmt->execute()) {
                        $response = [
                            'status' => 'success',
                            'message' => 'Your access request has been submitted successfully.'
                        ];
                    } else {
                        throw new Exception('Error executing statement: ' . $stmt->error);
                    }

                    $stmt->close();
                }
            }
        }
    } catch (Exception $e) {
        $response['message'] = $e->getMessage();
    }

    $conn->close();

    // Return response as JSON
    echo json_encode($response);
}
?>
