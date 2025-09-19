<?php
include('../includes/config.php');  // Include database connection

if (isset($_POST['registration_number'])) {
    $registration_number = $_POST['registration_number'];
    $response = array();
    
    // Function to get user tab_id from a table
    function getUserTabId($conn, $registration_number, $table, $id_column) {
        $query = "SELECT $id_column FROM $table WHERE registration_number = ?";
        $stmt = $conn->prepare($query);
        if (!$stmt) {
            return ['error' => 'Database query preparation failed: ' . $conn->error];
        }
        $stmt->bind_param("s", $registration_number);
        $stmt->execute();
        $result = $stmt->get_result();
        $data = $result->fetch_assoc();
        $stmt->close();
        return $data[$id_column] ?? null;
    }

    // Get user tab_id from users table or archive_users table
    $user_tab_id = getUserTabId($conn, $registration_number, 'users', 'tab_id') 
                 ?? getUserTabId($conn, $registration_number, 'archive_users', 'user_tab_id');
    
    if ($user_tab_id === null) {
        $response['data'] = 'No user found with the provided registration number. Double-check the registration number please.';
        echo json_encode($response);
        exit;
    }

    // Query to get user changes including archive_users
    $query_changes = "
        SELECT 
            COALESCE(u.name, au.name) AS user_name,
            COALESCE(u.registration_number, au.registration_number) AS user_registration_number,
            ucl.field_name,
            ucl.old_value,
            ucl.new_value,
            ucl.change_date,
            changed_by_user.name AS changed_by_name,
            changed_by_user.registration_number AS changed_by_registration_number
        FROM 
            user_change_logs ucl
        LEFT JOIN 
            users u ON ucl.user_tab_id = u.tab_id
        LEFT JOIN 
            archive_users au ON ucl.user_tab_id = au.user_tab_id
        JOIN 
            users changed_by_user ON ucl.changed_by = changed_by_user.tab_id
        WHERE 
            ucl.user_tab_id = ?
    ";

    $stmt_changes = $conn->prepare($query_changes);
    if (!$stmt_changes) {
        $response['error'] = 'Database query preparation failed for fetching user changes: ' . $conn->error;
        echo json_encode($response);
        exit;
    }
    $stmt_changes->bind_param("s", $user_tab_id);
    $stmt_changes->execute();
    $result_changes = $stmt_changes->get_result();

    // Generate response data with serial numbers
    if ($result_changes->num_rows > 0) {
        $response['data'] = '<table class="table table-bordered">
            <thead>
                <tr>
                    <th>S.No.</th>
                    <th>User Name</th>
                    <th>Registration Number</th>
                    <th>Field Name</th>
                    <th>Old Value</th>
                    <th>New Value</th>
                    <th>Change Date</th>
                    <th colspan="2">Changed By</th>
                </tr>
            </thead>
            <tbody>';
        
        // Initialize serial number counter
        $serial_number = 1;

        // Loop through the result set and add rows with serial numbers
        while ($row = $result_changes->fetch_assoc()) {
            $response['data'] .= '<tr>';
            $response['data'] .= '<td>' . $serial_number++ . '</td>';  // Add serial number

            // Add the remaining data in the row
            foreach ($row as $key => $value) {
                $response['data'] .= '<td>' . ucfirst(htmlspecialchars($value)) . '</td>';
            }

            $response['data'] .= '</tr>';
        }

        $response['data'] .= '</tbody></table>';
    } else {
        $response['data'] = 'No changes found for the provided registration number.';
    }

    $stmt_changes->close();
    $conn->close();
    echo json_encode($response);
}
?>
