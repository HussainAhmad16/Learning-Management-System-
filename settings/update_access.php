<?php
include_once("../includes/config.php");
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Include database connection code or configuration

    // Get data from the POST request
    $roleId = $_POST['roleId'];
    $sourceId = $_POST['sourceId'];
    $checked = $_POST['checked'];

    try {
        // Check if the record already exists
        $sql = "SELECT * FROM permissions WHERE role_id = ? AND source_id = ?";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "ii", $roleId, $sourceId);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);

        if ($checked == 'true') {
            // Insert a new record when the switch is checked (true) if it doesn't exist
            if (mysqli_num_rows($result) == 0) {
                $insertSql = "INSERT INTO permissions (role_id, source_id, permission) VALUES (?, ?, 1)";
                $insertStmt = mysqli_prepare($conn, $insertSql);
                mysqli_stmt_bind_param($insertStmt, "ii", $roleId, $sourceId);
                if (mysqli_stmt_execute($insertStmt)) {
                    echo "Access granted successfully.";
                } else {
                    throw new Exception("Error granting access: " . mysqli_error($conn));
                }
            } else {
                // Update the permission column to 1 when the switch is checked
                $updateSql = "UPDATE permissions SET permission = 1 WHERE role_id = ? AND source_id = ?";
                $updateStmt = mysqli_prepare($conn, $updateSql);
                mysqli_stmt_bind_param($updateStmt, "ii", $roleId, $sourceId);
                if (mysqli_stmt_execute($updateStmt)) {
                    echo "Access granted successfully.";
                } else {
                    throw new Exception("Error granting access: " . mysqli_error($conn));
                }
            }
        } else {
            // Update the permission column to 0 when the switch is unchecked
            $updateSql = "UPDATE permissions SET permission = 0 WHERE role_id = ? AND source_id = ?";
            $updateStmt = mysqli_prepare($conn, $updateSql);
            mysqli_stmt_bind_param($updateStmt, "ii", $roleId, $sourceId);
            if (mysqli_stmt_execute($updateStmt)) {
                echo "Access revoked successfully.";
            } else {
                throw new Exception("Error revoking access: " . mysqli_error($conn));
            }
        }
    } catch (Exception $e) {
        // Handle exceptions by displaying an error message or logging the error
        echo "Error: " . $e->getMessage();
    }
} else {
    // Handle invalid requests
    header("HTTP/1.0 400 Bad Request");
    echo "Bad Request";
}

?>
