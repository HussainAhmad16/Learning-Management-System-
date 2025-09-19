<?php
session_start();
include("../includes/config.php");

$searchField = isset($_POST['searchField']) ? $_POST['searchField'] : '';
$page = isset($_POST['page']) ? (int)$_POST['page'] : 1;
$limit = 20; // Number of records per page
$offset = ($page - 1) * $limit;

// Debugging output to check if searchField is received
error_log("Search Field: " . $searchField);

if (!empty($searchField)) {
    $query = "
        SELECT DISTINCT 
            u.tab_id, 
            u.name AS user_name, 
            u.registration_number AS user_registration_number, 
            c.changed_by,
            c.field_name,
            c.old_value,
            c.new_value,
            c.change_date,
            change_user.name AS change_by_name,
            change_user.registration_number AS change_by_registration_number
        FROM (
            SELECT tab_id, name, registration_number FROM users
            UNION ALL
            SELECT user_tab_id AS tab_id, name, registration_number FROM archive_users
        ) AS u
        JOIN user_change_logs c ON u.tab_id = c.user_tab_id
        LEFT JOIN users change_user ON c.changed_by = change_user.tab_id
        WHERE c.field_name = ?
        ORDER BY u.tab_id
        LIMIT ? OFFSET ?;
    ";
    
    $stmt = $conn->prepare($query);
    $stmt->bind_param('sii', $searchField, $limit, $offset);
    $stmt->execute();
    $results = $stmt->get_result();
} else {
    $query = "
        SELECT DISTINCT 
            u.tab_id, 
            u.name AS user_name, 
            u.registration_number AS user_registration_number, 
            c.changed_by,
            c.field_name,
            c.old_value,
            c.new_value,
            c.change_date,
            change_user.name AS change_by_name,
            change_user.registration_number AS change_by_registration_number
        FROM (
            SELECT tab_id, name, registration_number FROM users
            UNION ALL
            SELECT user_tab_id AS tab_id, name, registration_number FROM archive_users
        ) AS u
        JOIN user_change_logs c ON u.tab_id = c.user_tab_id
        LEFT JOIN users change_user ON c.changed_by = change_user.tab_id
        ORDER BY u.tab_id
        LIMIT ? OFFSET ?;
    ";
    $stmt = $conn->prepare($query);
    $stmt->bind_param('ii', $limit, $offset);
    $stmt->execute();
    $results = $stmt->get_result();
}

if ($results && $results->num_rows > 0) {
    while ($row = $results->fetch_assoc()) {
        echo "<tr>";
        echo "<td>" . htmlspecialchars($row['user_name']) . "</td>";
        echo "<td>" . htmlspecialchars($row['user_registration_number']) . "</td>";
        echo "<td>" . htmlspecialchars($row['change_by_name']) . "</td>";
        echo "<td>" . htmlspecialchars($row['change_by_registration_number']) . "</td>";
        echo "<td><button class='btn btn-sm border border' data-bs-toggle='modal' data-bs-target='#userModal' data-user-id='" . $row['tab_id'] . "'>View Changes</button></td>";
        echo "</tr>";
    }
} else {
    // Return an empty string if no data
    echo "";
}
?>
