<?php
session_start();
include_once("../includes/config.php");

// Fetch search term from AJAX request
$search_term = isset($_GET['search']) ? $_GET['search'] : '';

// Prepare the SQL statement with a parameterized query
$stmt = $conn->prepare("
    SELECT DISTINCT
        u.registration_number,
        u.name,
        u.learning_permit AS lp_number,
        c.category,
        l.lecture,
        l.api_response
    FROM
        users u
    JOIN
        lecture_updated_erp l ON u.tab_id = l.user_tab_id
    JOIN
        course_category_erp c ON u.registration_number = c.registration_number
    WHERE
        u.registration_number LIKE ? OR u.learning_permit LIKE ?
");


// Bind parameters
$search_term_like = "%$search_term%";
$stmt->bind_param('ss', $search_term_like, $search_term_like);

// Execute the statement
$stmt->execute();

// Get the result
$result = $stmt->get_result();

// Prepare the output
$output = '';
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        // Decode the JSON string stored in api_response
        $api_response = json_decode($row['api_response'], true);
        
        // Extract individual components from the JSON object
        $success = $api_response['success'] ? 'Yes' : 'No';
        $message = htmlspecialchars($api_response['message']);
        $classDate = htmlspecialchars($api_response['data']['classDate']);
        $startTime = htmlspecialchars($api_response['data']['startTime']);
        $endTime = htmlspecialchars($api_response['data']['endTime']);
        $classTopic = htmlspecialchars($api_response['data']['classTopic']);
        
        $output .= '<tr>
                        <td>'.htmlspecialchars($row['registration_number']).'</td>
                        <td>'.htmlspecialchars($row['name']).'</td>
                        <td>'.htmlspecialchars($row['lp_number']).'</td>
                        <td>'.htmlspecialchars($row['category']).'</td>
                        <td>'.htmlspecialchars($row['lecture']).'</td>
                        <td>'.$success.'</td>
                        <td>'.$message.'</td>
                        <td>'.$classDate.'</td>
                        <td>'.$startTime.'</td>
                        <td>'.$endTime.'</td>
                        <td>'.$classTopic.'</td>
                    </tr>';
    }
} else {
    $output = '<tr><td class="text-dark py-5 fw-bold" colspan="11">
                    No records found. 
                    <ul>
                        <li>The student may not have completed the entire course yet, and the progress is not 100%.</li>
                        <li>The student might be enrolled in a program (e.g., Safe Driving or Corporate) for which attendance is not tracked in EPR.</li>
                        <li>There may be a technical or network issue preventing the update of the student’s record. Please guide the student to log in once | this will ensure their lecture completion records are updated.</li>
                    </ul>
                </td></tr>';
}

// Return the output as JSON
echo json_encode(array('data' => $output));

// Close the statement and connection
$stmt->close();
$conn->close();
?>
