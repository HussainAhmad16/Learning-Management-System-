<?php
error_reporting(E_ALL); // Enable error reporting for all errors
ini_set('display_errors', 1);
session_start();
include_once("../includes/head.php");
include_once("../includes/authentication.php");
// Fetch data from the "lessons" table
$sql = "SELECT * FROM lessons WHERE lesson_name != '' ";
$result = mysqli_query($conn, $sql);
$_SESSION['back_to'] = 'settings/system_settings';
// Start HTML output
?>
</head>
<style>
  table {
  border-collapse: collapse !important;
  border: 1px solid black !important;
  font-family: sans-serif !important;
  
}
th, td {
  padding: 8px;
}
th {
  background-color: #333 !important;
  color: white !important;
}
</style>
<body>
<?php include_once("../includes/navbar.php"); ?>
<div id="content">
<div style="margin-top:100px;" class="container-fluid" id="wrapper">
 
    <hr>
    <div class="row p-3">
        <!-- Sidebar (visible on larger screens) -->
        <?php include_once("../includes/admin_panel_sidebar.php"); ?>
        <!-- Content (visible on all screens) -->
        <main class="col-md-9 ms-sm-auto col-lg-9 px-md-3 container-fluid" id="content_wrapper">
            <div class="card pb-4 pb-lg-0 pb-xl-0">
                <div class="container-fluid web-color text-white card-header text-center">
                    <h1>Manage Lesson Report to LMS</h1>
                </div>
                <div class="container table-responsive card-body">
                    <table class="table table-striped table-bordered">
                        <thead>
                            <tr>
                                <th>lesson_id</th>
                                <th>unit_id</th>
                                <th>lesson_name</th>
                                <th>unit_language</th>
                                <th>authoring_tool</th>
                                <th>lesson_content</th>
                                <th>created_at</th>
                                <th>report_to_lms</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php
$counter = 1; // Initialize the counter
while ($row = mysqli_fetch_assoc($result)) {
    echo '<tr>
        <td>' . $counter . '</td>
        <td>' . $row['unit_id'] . '</td>
        <td>' . $row['lesson_name'] . '</td>
        <td>' . $row['unit_language'] . '</td>
        <td>' . $row['authoring_tool'] . '</td>
        <td>' . $row['lesson_content'] . '</td>
        <td>' . $row['created_at'] . '</td>
        <td>
            <div class="form-check form-switch">
                <input class="form-check-input mx-auto toggle-report-to-lms-switch"
                    type="checkbox"
                    id="toggleSwitch' . $row['lesson_id'] . '"
                    data-lesson-id="' . $row['lesson_id'] . '"
                    data-report-to-lms="' . $row['report_to_lms'] . '"
                    ' . ($row['report_to_lms'] ? 'checked' : '') . '>
                <label class="form-check-label" for="toggleSwitch' . $row['lesson_id'] . '"></label>
            </div>
        </td>
    </tr>';
    $counter++; // Increment the counter
}
?>

                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>
</div>

<script>
    // Code to handle report_to_lms checkbox changes
    $(document).ready(function () {
        $('.toggle-report-to-lms-switch').on('change', function () {
            const checkbox = $(this);
            const lessonId = checkbox.data('lesson-id');
            const reportToLMS = checkbox.is(':checked') ? 1 : 0;

            // Send an AJAX request to update the 'report_to_lms' field in your database.
            $.ajax({
                type: 'POST',
                url: 'settings/report_to_lms_server.php',
                data: { lessonId: lessonId, reportToLMS: reportToLMS },
                dataType: 'json',
                success: function (data) {
                    if (data.success) {
                        // Show a success SweetAlert with different messages based on reportToLMS value
                        if (reportToLMS === 1) {
                            Swal.fire({
                                title: 'Success',
                                text: 'Reporting enabled',
                                icon: 'success'
                            });
                        } else {
                            Swal.fire({
                                title: 'Success',
                                text: 'Reporting disabled',
                                icon: 'success'
                            });
                        }
                    } else {
                        // Show an error SweetAlert
                        Swal.fire({
                            title: 'Error',
                            text: 'An error occurred while updating the status',
                            icon: 'error'
                        });
                    }
                },
                error: function () {
                    // Show an error SweetAlert for any AJAX errors
                    Swal.fire({
                        title: 'Error',
                        text: 'An error occurred while communicating with the server',
                        icon: 'error'
                    });
                }
            });
        });
    });
</script>

</body>
</html>
