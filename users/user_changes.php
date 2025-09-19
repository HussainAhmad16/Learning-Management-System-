<?php
session_start();
include_once("../includes/head.php");
include_once("../includes/authentication.php");
include_once("../includes/database_connection.php");
$_SESSION['back_to'] = 'js_back';
if($role === 'learner'){
    header('Location: no_access');
    exit;
}

// Get the tab_id from the query string
$tab_id = isset($_GET['id']) ? $_GET['id'] : '';

if (!$tab_id) {
    echo "Invalid User ID";
    exit;
}

// SQL query to fetch change logs and user details
$sql = "
    SELECT 
        u.name AS user_name,
        u.registration_number AS user_registration_number,
        ucl.field_name,
        ucl.old_value,
        ucl.new_value,
        ucl.change_date,
        changed_by_user.name AS changed_by_name,
        changed_by_user.registration_number AS changed_by_registration_number
    FROM 
        user_change_logs ucl
    JOIN 
        users u ON ucl.user_tab_id = u.tab_id
    JOIN 
        users changed_by_user ON ucl.changed_by = changed_by_user.tab_id
    WHERE 
        ucl.user_tab_id = ?
";

// Use prepared statements to prevent SQL injection
$stmt = $conn->prepare($sql);
$stmt->bind_param('s', $tab_id);  // Bind the tab_id
$stmt->execute();
$result = $stmt->get_result();

?>
</head>
<body>
    <?php include_once("../includes/navbar.php"); ?>

    <div class="container-fluid" style="margin-top: 100px;">
        <div class="row p-3">
            <?php include_once("../includes/admin_panel_sidebar.php"); ?>
            <main class="col-md-9 ms-sm-auto col-lg-9 px-md-3 container-fluid" id="content_wrapper">
                <div class="card">
                    <div class="text-white fs-4 p-3 web-color card-head container-fluid d-flex">
                        Change Logs For ID : <?php echo htmlspecialchars($tab_id); ?>
                    </div>
                

                    <div class="px-3 table-responsive">
                        <?php
                        // Display the results in a table
                        if ($result->num_rows > 0) {
                            echo '<table class="table table-bordered">';
                            echo '<thead><tr>
                                    <th>User Name</th>
                                    <th>User Reg / Emp ID</th>
                                    <th>Field Changed</th>
                                    <th>Old Value</th>
                                    <th>New Value</th>
                                    <th>Change Date</th>
                                    <th colspan="2">Changed By</th>
                                 
                                  </tr></thead>';
                            echo '<tbody>';
                            while ($row = $result->fetch_assoc()) {
                                echo '<tr>';
                            echo '<td>' . strtoupper(htmlspecialchars($row['user_name'])) . '</td>';
echo '<td>' . htmlspecialchars($row['user_registration_number']) . '</td>';  // No need for ucfirst here since it's a registration number
echo '<td>' . ucfirst(htmlspecialchars($row['field_name'])) . '</td>';
echo '<td>' . ucfirst(htmlspecialchars($row['old_value'])) . '</td>';
echo '<td>' . ucfirst(htmlspecialchars($row['new_value'])) . '</td>';
echo '<td>' . htmlspecialchars($row['change_date']) . '</td>';  // Dates should stay unchanged
echo '<td>' . ucwords(htmlspecialchars($row['changed_by_name'])) . '</td>';
echo '<td>' . htmlspecialchars($row['changed_by_registration_number']) . '</td>';  // No need for ucfirst here either

                                echo '</tr>';
                            }
                            echo '</tbody>';
                            echo '</table>';
                        } else {
                            echo '<p class="m-3 text-secondary fw-bold">No changes made.</p>';
                        }

                        $stmt->close();
                        $conn->close();
                        ?>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <?php include('../includes/footer.php')?>
</body>
</html>
