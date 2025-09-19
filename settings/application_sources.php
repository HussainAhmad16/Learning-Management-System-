<?php
session_start();
include_once("../includes/head.php");
include_once("../includes/authentication.php");

$_SESSION['back_to'] = 'settings/system_settings';
if ($role === 'learner') {
    header('Location: no_access');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get data from the form
    $sourceName = $_POST['source_name']; // Assuming you have a form field named 'source_name'

    // Prepare and execute the SQL INSERT statement for application_sources
    $sql = "INSERT INTO application_sources (source_name) VALUES (?)";
    $stmt = mysqli_prepare($conn, $sql);

    // Bind the parameter
    mysqli_stmt_bind_param($stmt, "s", $sourceName);

    // Execute the statement
    if (mysqli_stmt_execute($stmt)) {
        //ID of the recently inserted source
        $newSourceId = mysqli_insert_id($conn);
        
        // permission for Super Admin (role_id = 1)
        $superAdminRoleId = 1;
        $permission = 1; //'1' means permission granted
        
        $sqlPermission = "INSERT INTO permissions (role_id, source_id, permission) VALUES (?, ?, ?)";
        $stmtPermission = mysqli_prepare($conn, $sqlPermission);

        mysqli_stmt_bind_param($stmtPermission, "iii", $superAdminRoleId, $newSourceId, $permission);

        if (mysqli_stmt_execute($stmtPermission)) {
            echo "Data inserted successfully, and Super Admin permission granted.";
        } else {
            echo "Error inserting permission: " . mysqli_error($conn);
        }

        mysqli_stmt_close($stmtPermission);
    } else {
        echo "Error inserting data: " . mysqli_error($conn);
    }

    mysqli_stmt_close($stmt);
}

mysqli_close($conn);
?>

<style>.form-control::placeholder {
    color: #999;
    opacity: 1;
    transition: opacity 0.3s ease, color 0.3s ease;
}

.form-control:focus::placeholder {
    opacity: 0.6;
    color: #666;
}


.form-control:hover {

    box-shadow: 0 0 10px rgba(0, 123, 255, 0.3);
    
  
}


.form-control:focus {
    border: 0px !important;
    border-color: rgba(0, 123, 255, 0.5) !important;
    /* Blue border on focus */
    box-shadow: 0 0 10px rgba(0, 123, 255, 0.3);
 
}</style>
<body>
<?php include("../includes/navbar.php"); ?>
<div style="margin-top: 100px;" class="container-fluid" id="wrapper">
   
            <hr>
            <div class="row p-3">
                <!-- Sidebar (visible on larger screens) -->
                <?php include_once("../includes/admin_panel_sidebar.php"); ?>
                <!-- Content (visible on all screens) -->
                <main class="col-md-9 ms-sm-auto col-lg-9 px-md-3 container-fluid" id="content_wrapper">
                    <div class="card pb-4 pb-lg-0 pb-xl-0">
                        <div class="container-fluid web-color text-white card-header text-center">
                            <h1>Add Source</h1>
                        </div>
    <div class="p-5 w-50 mx-auto">
    <div class="alert alert-info">
    <span class="fw-bold fs-6">Info:</span><span class="text-secondary"> From here, you have to add the menu or section of the application you want to appear in the Role Permissions List.</span> <br>  <span class="fw-bold fs-6"> Note: </span><span class="text-secondary"> The code for that section of the application have to be exist, or the code for that should be written already.</span>
</div>
    <form method="post" action="" class="my-4">
    <div class="input-group">
        <span class="input-group-text web-color fw-bold py-2 text-white">Source Name</span>
        <input type="text" name="source_name" id="source_name" class="form-control" required>
    </div>
    <button type="submit" class="btn web-button d-block ms-auto mt-3">Insert</button>
</form>

    </div>            </div></div></main></div>
</body>
</html>
