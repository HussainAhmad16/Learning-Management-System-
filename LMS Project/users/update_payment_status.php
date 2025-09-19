<?php
// Include database connection
session_start();
include("../includes/config.php");

header("Content-Type: application/json"); // Set response type as JSON

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $userTabId = $_POST['user_tab_id'] ?? null;
    $action = $_POST['action'] ?? null;
    $paymentDate = $_POST['payment_date'] ?? null;
    $actionBy = $_SESSION['user_tab_id'] ?? null; // Get user performing action

    // Check for missing required data
    if (!$userTabId || !$action || !$paymentDate || !$actionBy) {
        echo json_encode(["status" => "error", "message" => "Invalid data received."]);
        exit;
    }

    try {
        // Check if a record already exists for the user
        $checkQuery = "SELECT payment_status FROM special_training_payments WHERE user_tab_id = ?";
        $stmt = $conn->prepare($checkQuery);
        $stmt->bind_param("i", $userTabId);
        $stmt->execute();
        $result = $stmt->get_result();
        $existingPayment = $result->fetch_assoc();

        if ($action === "paid") {
            if ($existingPayment) {
                if ($existingPayment['payment_status'] == 1) {
                    echo json_encode(["status" => "info", "message" => "Payment status is already marked as Paid."]);
                    exit;
                }
                // Update the existing record if status is 0
                $query = "UPDATE special_training_payments SET payment_status = 1, payment_date = ?, action_by = ? WHERE user_tab_id = ?";
                $stmt = $conn->prepare($query);
                $stmt->bind_param("ssi", $paymentDate, $actionBy, $userTabId);
            } else {
                // Insert new record if no existing record
                $query = "INSERT INTO special_training_payments (user_tab_id, payment_status, payment_date, action_by) VALUES (?, 1, ?, ?)";
                $stmt = $conn->prepare($query);
                $stmt->bind_param("iss", $userTabId, $paymentDate, $actionBy);
            }
        } elseif ($action === "unpaid") {
            if ($existingPayment) {
                // Update the payment status to 'Unpaid' if it exists
                $query = "UPDATE special_training_payments SET payment_status = 0, action_by = ? WHERE user_tab_id = ?";
                $stmt = $conn->prepare($query);
                $stmt->bind_param("si", $actionBy, $userTabId);
            } else {
                echo json_encode(["status" => "error", "message" => "No existing record found to mark as Unpaid."]);
                exit;
            }
        } else {
            echo json_encode(["status" => "error", "message" => "Invalid action."]);
            exit;
        }

        if ($stmt->execute()) {
            echo json_encode(["status" => "success", "message" => "Payment status updated successfully."]);
        } else {
            echo json_encode(["status" => "error", "message" => "Failed to update payment status."]);
        }
    } catch (Exception $e) {
        error_log("Error updating payment status: " . $e->getMessage());
        echo json_encode(["status" => "error", "message" => "Server error. Please try again later."]);
    }
} else {
    echo json_encode(["status" => "error", "message" => "Invalid request method."]);
}
?>
