<?php
// Uncomment for debugging
// error_reporting(E_ALL);
// ini_set('display_errors', 1);

session_start();
include_once("../includes/config.php");

$response = ['status' => 'error', 'message' => 'An unexpected error occurred.'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $request_id = filter_input(INPUT_POST, 'request_id', FILTER_VALIDATE_INT);
    $status = filter_input(INPUT_POST, 'status', FILTER_SANITIZE_STRING);

    if ($request_id && in_array($status, ['created', 'hold', 'rejected'])) {
        try {
            $stmt = $conn->prepare("UPDATE employee_access_requests SET status = ? WHERE id = ?");
            $stmt->bind_param('si', $status, $request_id);

            if ($stmt->execute()) {
                $response = [
                    'status' => 'success',
                    'message' => 'Status updated successfully.',
                ];
            } else {
                throw new Exception('Error executing statement: ' . $stmt->error);
            }

            $stmt->close();
        } catch (Exception $e) {
            $response['message'] = $e->getMessage();
        }
    } else {
        $response['message'] = 'Invalid request.';
    }

    $conn->close();
}

// Return response as JSON
echo json_encode($response);
?>
