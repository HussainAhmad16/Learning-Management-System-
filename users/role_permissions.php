<?php
include_once("../includes/cache_control.php");
session_start();
include_once("../includes/head.php");
include_once("../includes/authentication.php");
$_SESSION['back_to'] = 'settings/system_settings';
?>
</head>
<?php
$roles = fetchRoles($conn);
$sources = fetchSources($conn);

function fetchRoles($conn)
{
    $roles = array();
    $sql = "SELECT role_id, role_name FROM roles";
    $result = mysqli_query($conn, $sql);

    while ($row = mysqli_fetch_assoc($result)) {
        $roles[] = $row;
    }

    return $roles;
}

function fetchSources($conn)
{
    $sources = array();
    $sql = "SELECT source_id, source_name FROM application_sources";
    $result = mysqli_query($conn, $sql);

    while ($row = mysqli_fetch_assoc($result)) {
        $sources[] = $row;
    }

    return $sources;
}

function fetchGrantedSources($conn, $roleId)
{
    $grantedSources = array();
    $sql = "SELECT application_sources.source_name, permissions.source_id
    FROM permissions
    JOIN application_sources ON permissions.source_id = application_sources.source_id
    WHERE permissions.role_id = $roleId AND permissions.permission = 1";


    $result = mysqli_query($conn, $sql);

    while ($row = mysqli_fetch_assoc($result)) {
        $grantedSources[] = $row;
    }

    return $grantedSources;
}
function getRoleName($roles, $roleId)
{
    foreach ($roles as $role) {
        if ($role['role_id'] == $roleId) {
            return $role['role_name'];
        }
    }
    return 'Unknown Role';
}

?>

<style>
    table {
        border-collapse: collapse !important;
        border: 1px solid black !important;
        font-family: sans-serif !important;
    }
  
</style>

<body>
    <?php include_once("../includes/navbar.php"); ?>

    <style>
        table {
            border-collapse: collapse !important;
            border: 1px solid black !important;
            font-family: sans-serif !important;

        }

        th,
        td {
            padding: 8px;
        }

        th {
            background-color: #333 !important;
            color: white !important;
        }
    </style>

    <body>
        <?php include_once("../includes/navbar.php"); ?>

        <div style="margin-top: 100px;" class="container-fluid" id="wrapper">
         
            <div class="row p-3">
                <!-- Sidebar (visible on larger screens) -->
                <?php include_once("../includes/admin_panel_sidebar.php"); ?>
                <!-- Content (visible on all screens) -->
                <main class="col-md-9 ms-sm-auto col-lg-9 px-md-3 container-fluid" id="content_wrapper">
                    <div class="card pb-4 pb-lg-0 pb-xl-0">
                        <div class="container-fluid web-color text-white card-header text-center">
                            <h4>Manage Accesses</h4>
                        </div>
                        <div class="mt-3">
                        <form action="" id="role_form" method="POST">
    <select style="text-transform:capitalize;" name="role_select" id="role_select" class="form-select text-center fw-bold m-auto w-50" onchange="submitRoleSelection()" style="border: 1px solid #ccc; border-radius: 4px; padding: 8px;">
        <option value="" disabled selected>Select Role</option>
        <?php foreach ($roles as $role): ?>
            <?php
            $selected = isset($_POST['role_select']) && $_POST['role_select'] == $role['role_id'] ? 'selected' : '';
            $disabled = $_SESSION['role'] !== 'super-admin' && $role['role_name'] === 'super-admin' ? 'disabled' : '';
            ?>
            <option value="<?php echo $role['role_id']; ?>" <?php echo $selected . ' ' . $disabled; ?>>
                <?php echo $role['role_name']; ?>
            </option>
        <?php endforeach; ?>
    </select>
</form>
</div>

                        <div class="container table-responsive card-body">
                           
                                <div class="source-list ">
                                    <?php
                                    if (isset($_POST['role_select'])) {
                                        $roleId = $_POST['role_select'];
                                        $grantedSources = fetchGrantedSources($conn, $roleId);
                                        ?>
                                        <table class="table table-striped table-bordered table-hover">
                                            <tr>
                                                <th colspan='4' class="bg-light text-dark text-center p-3 border border-collapse fs-4">Granted Access</th>
                                            </tr>
                                            <tr>
                                                <th class="">#</th>
                                                <th class="">Source Name</th>
                                                <th class="text-center">Selected Role</th>
                                                <th class="text-center">Access Status</th>
                                            </tr>
                                            <?php
                                            if (isset($_POST['role_select'])) {
                                                $roleId = $_POST['role_select'];
                                                $selectedRoleName = getRoleName($roles, $roleId);
                                                $num=1;
                                                foreach ($grantedSources as $source) {
                                                    ?>
                                                    <tr>
                                                        <td><?php echo $num;?></td>
                                                        <td class=" text-secondary fw-bold">
                                                            <?php echo $source['source_name']; ?>
                                                        </td>
                                                        <td class="text-center text-secondary fw-bold" style="text-transform:capitalize;">
                                                            <?php echo $selectedRoleName; ?>
                                                        </td>
                                                        <td style="height:100%;border:0px !important;" class="d-flex justify-content-center border-none  align-items-center ">
    <div class="form-check form-switch " style="height:100%;border:0px !important;" >
        <?php if (hasPermission($source['source_name'], $_SESSION['permissions'])): ?>
            <input class="form-check-input source-toggle"
                type="checkbox"
                data-role-id="<?php echo $roleId; ?>"
                data-source-id="<?php echo $source['source_id']; ?>"
                checked>
        <?php else: ?>
            <input class="form-check-input source-toggle"
                type="checkbox"
                data-role-id="<?php echo $roleId; ?>"
                data-source-id="<?php echo $source['source_id']; ?>"
                disabled checked>
        <?php endif; ?>
    </div>
</td>

                                                     
                                                    </tr>
                                                    <?php
                                                    $num++;
                                                }
                                            }
                                            
                                            ?>
                                        </table>
                                        <br>
                                    <table class="table table-striped table-bordered table-hover">

                                            <tr>
                                            <th colspan='4' class="bg-light mt-3 text-dark text-center p-3 border border-collapse fs-4">All Sources</th>
                                            </tr>
                                            <tr>
                                            <th class="">#</th>
                                                <th class="">Source Name</th>
                                                <th class="text-center">Selected Role</th>
                                                <th class="text-center">Access Status</th>
                                            </tr>
                                            <?php
                                            if (isset($_POST['role_select'])) {
                                                $num=1;
                                                foreach ($sources as $source) {
                                                    $isChecked = in_array($source['source_id'], array_column($grantedSources, 'source_id'));
                                                    ?>
                                                    <tr class="all-sources-row">
                                                        <td><?php echo $num;?></td>
                                                        <td class="text-secondary fw-bold">
                                                            <?php echo $source['source_name']; ?>
                                                        </td>
                                                        <td style="text-transform:capitalize;" class="text-center text-secondary fw-bold">
                                                            <?php
                                                            if (isset($_POST['role_select'])) {
                                                                echo $selectedRoleName;
                                                            }
                                                            ?>
                                                        </td>
                                                        <td style="height:100%;border:0px !important;" class="d-flex justify-content-center border-none  align-items-center ">
                                                        <div class="form-check form-switch">
    <?php if (hasPermission($source['source_name'], $_SESSION['permissions'])): ?>
        <input class="form-check-input source-toggle"
            data-source-id="<?php echo $source['source_id']; ?>"
            type="checkbox" <?php echo $isChecked ? 'checked' : ''; ?>>
    <?php else: ?>
        <input class="form-check-input source-toggle"
            data-source-id="<?php echo $source['source_id']; ?>"
            type="checkbox" disabled <?php echo $isChecked ? 'checked' : ''; ?>>
    <?php endif; ?>
</div>

                                                        </td>
                                                    </tr>
                                                    <?php
                                                    $num++;
                                                }
                                            }
                                            ?>
                                     
                                    <?php } ?>
                                </div>
                            </table>
                        </div>
                    </div>
                </main>
            </div>
        </div>

        <script>
            function submitRoleSelection() {
                document.getElementById('role_form').submit();
            }
            $(document).ready(function () {
                $(".source-toggle").change(function () {
                    var sourceId = $(this).data("source-id");
                    var roleId = $("#role_select").val();
                    var checked = $(this).prop("checked");

                    // Update access via AJAX
                    updateAccess(roleId, sourceId, checked);
                    // Update the checkbox in the "All Sources" table
                    // Update the checkbox in the "All Sources" table
                    $(".source-toggle[data-source-id='" + sourceId + "']").prop("checked", checked);

                    if (!checked) {
                        console.log("Removing row for sourceId: " + sourceId);
                        // Hide the row in the "All Sources" table when the checkbox is unchecked
                        $(".all-sources-row[data-source-id='" + sourceId + "']").hide();
                        // Remove the row from the "Granted Source Access" table
                        $(".granted-sources-row[data-source-id='" + sourceId + "']").remove();
                    } else {
                        console.log("Adding row for sourceId: " + sourceId);
                        // Show the row in the "All Sources" table when the checkbox is checked
                        $(".all-sources-row[data-source-id='" + sourceId + "']").show();
                        // Add a row to the "Granted Source Access" table
                        var sourceName = $(".all-sources-row[data-source-id='" + sourceId + "'] td:first").text();
                        var newRow = "<tr class='granted-sources-row' data-source-id='" + sourceId + "'>" +
                            "<td>" + sourceName + "</td>" +
                            "<td>" + roleId + "</td>" +
                            "<td>" +
                            "<div class='form-check form-switch'>" +
                            "<input class='form-check-input source-toggle' data-source-id='" + sourceId + "' type='checkbox' checked>" +
                            "</div>" +
                            "</td>" +
                            "</tr>";
                        $(".granted-sources-row:last").after(newRow);
                    }
                });

                // Function to update access via AJAX
                function updateAccess(roleId, sourceId, checked) {


                    $.ajax({
                        type: "POST",
                        url: "settings/update_access.php",
                        data: {
                            roleId: roleId,
                            sourceId: sourceId,
                            checked: checked
                        },
                        success: function (response) {
                            Swal.fire({
                                title: 'Access Updated',
                                icon: 'success',
                                showConfirmButton: false,
                                timer: 1000,
                            });
                        },
                        error: function (xhr, status, error) {
                            // Handle errors here by displaying an error message
                            Swal.fire({
                                title: 'Error',
                                text: 'An error occurred: ' + error,
                                icon: 'error',
                                confirmButtonText: 'OK',
                            });
                        }
                    });
                }
            });

        </script>



    </body>

    </html>