<?php
error_reporting(E_ALL); // Report all types of errors
ini_set('display_errors', 1); // Display errors on the screen
session_start();

include_once("../includes/config.php");

// Debugging output
error_log("Starting script...");

// Get the user ID from the request
$userId = isset($_GET['user_id']) ? intval($_GET['user_id']) : 0;

if ($userId <= 0) {
    die("Invalid user ID.");
}

// Debugging output
error_log("Received user ID: " . $userId);

// Fetch user details from the appropriate table
$userQuery = "
    SELECT 
        u.tab_id, 
        u.name, 
        u.registration_number, 
        u.learning_permit, 
        u.mob_num, 
        u.language, 
        u.role, 
        u.created_at, 
        u.created_by,
        NULL AS archived_at, 
        NULL AS archived_by
    FROM 
        users u
    WHERE 
        u.tab_id = ?
    
    UNION ALL
    
    SELECT 
        a.user_tab_id AS tab_id, 
        a.name, 
        a.registration_number, 
        a.learning_permit, 
        a.mob_num, 
        a.language, 
        a.role, 
        a.registered_at AS created_at, 
        a.created_by,
        a.archived_at, 
        a.archived_by
    FROM 
        archive_users a
    WHERE 
        a.user_tab_id = ?
";

$userStmt = $conn->prepare($userQuery);
if (!$userStmt) {
    die("Prepare failed: " . $conn->error);
}

// Bind parameters
$userStmt->bind_param('ii', $userId, $userId);
$executeUserResult = $userStmt->execute();
if (!$executeUserResult) {
    die("Execute failed: " . $userStmt->error);
}

// Fetch user details
$userResults = $userStmt->get_result();
if (!$userResults) {
    die("Get result failed: " . $conn->error);
}

// Debugging output for SQL query
error_log("User Query: " . $userQuery);
error_log("Bound Parameters: " . $userId . ", " . $userId);

// Fetch data and check if it's empty
$userData = $userResults->fetch_assoc();
if (!$userData) {
    error_log("No data fetched for user ID: " . $userId);
    die("User not found.");
} else {
    error_log("User data found: " . print_r($userData, true));
}

// Determine the user's status
if (isset($userData['archived_at']) && $userData['archived_at'] !== null) {
    $userStatus = 'Deactive';
} else {
    $userStatus = 'Active';
 
}

// Fetch change logs with details of the user who made the changes
$changeQuery = "
    SELECT cl.field_name, cl.old_value, cl.new_value, cl.change_date, u.name AS changed_by_name, u.registration_number AS changed_by_registration_number
    FROM user_change_logs cl
    LEFT JOIN users u ON cl.changed_by = u.tab_id
    WHERE cl.user_tab_id = ?
    ORDER BY cl.change_date
";

$changeStmt = $conn->prepare($changeQuery);
if (!$changeStmt) {
    die("Prepare failed: " . $conn->error);
}

// Bind parameters
$changeStmt->bind_param('i', $userId);
$executeChangeResult = $changeStmt->execute();
if (!$executeChangeResult) {
    die("Execute failed: " . $changeStmt->error);
}

$changeResults = $changeStmt->get_result();
if (!$changeResults) {
    die("Get result failed: " . $conn->error);
}

// Output user details and change logs
?>

<div class="card mb-3">
    <div class="card-body">
        <p><strong>LMS ID:</strong> <?php echo htmlspecialchars(ucwords($userData['tab_id'])); ?></p>
        <p><strong>Name:</strong> <?php echo htmlspecialchars(ucwords($userData['name'])); ?></p>
        <p><strong>Registration Number:</strong> <?php echo htmlspecialchars(strtoupper($userData['registration_number'])); ?></p>
        <p><strong>Learning Permit:</strong> <?php echo htmlspecialchars($userData['learning_permit']); ?></p>
        <p><strong>Mobile Number:</strong> <?php echo htmlspecialchars($userData['mob_num']); ?></p>
        <p><strong>Language:</strong> <?php echo htmlspecialchars(ucwords($userData['language'])); ?></p>
        <p><strong>Role:</strong> <?php echo htmlspecialchars(ucwords($userData['role'])); ?></p>
        <p><strong>Status:</strong> <?php echo htmlspecialchars($userStatus); ?></p>
        <p><strong>LMS Register Date:</strong> <?php echo htmlspecialchars(date('Y-m-d H:i:s', strtotime($userData['created_at']))); ?></p>
        <p><strong>Registered By:</strong> <?php echo htmlspecialchars($userData['created_by']); ?></p>

    </div>
</div>

<div class="card">
    <div class="card-header bg-secondary text-white">
        <h5 class="mb-0">Change Logs</h5>
    </div>
    <div class="card-body">
        <table class="table table-striped table-bordered">
            <thead>
                <tr>
                    <th>#</th> <!-- Add Serial Number Column Header -->
                    <th>Field Name</th>
                    <th>Old Value</th>
                    <th>New Value</th>
                    <th>Change Date</th>
                    <th>Changed By</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $serial_number = 1; // Initialize the serial number counter
                while ($changeRow = $changeResults->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo $serial_number; ?></td> <!-- Display Serial Number -->
                        <td><?php echo htmlspecialchars(ucwords($changeRow['field_name'])); ?></td>
                        <td><?php echo htmlspecialchars($changeRow['old_value']); ?></td>
                        <td><?php echo htmlspecialchars($changeRow['new_value']); ?></td>
                        <td><?php echo htmlspecialchars(date('Y-m-d H:i:s', strtotime($changeRow['change_date']))); ?></td>
                        <td><?php echo htmlspecialchars(ucwords($changeRow['changed_by_name'])) . " (" . htmlspecialchars(strtoupper($changeRow['changed_by_registration_number'])) . ")"; ?></td>
                    </tr>
                    <?php $serial_number++; // Increment the counter ?>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>
</div>
<?php
// Close connections
$userStmt->close();
$changeStmt->close();
$conn->close();
?>
