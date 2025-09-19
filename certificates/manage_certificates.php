<?php
session_start();
include_once("../includes/head.php");
include_once("../includes/authentication.php");
$_SESSION['back_to'] = 'settings/system_settings';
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
<?php include_once("../includes/navbar.php");
$query = "SELECT * FROM courses";
$result = mysqli_query($conn, $query);
?><div id="content">
<div style="margin-top:100px;" class="container-fluid" id="wrapper">

    <div class="row p-3">
        <!-- Sidebar (visible on larger screens) -->
   <?php include_once("../includes/admin_panel_sidebar.php"); ?>
        <!-- Content (visible on all screens) -->
        <main class="col-md-9 ms-sm-auto col-lg-9 px-md-3 container-fluid" id="content_wrapper">
    <div class="card pb-4 pb-lg-0 pb-xl-0">
        <div class="container-fluid web-color  text-white card-header text-center">
            <h4>Manage Certificates For Courses</h4>
        </div>
        <div class="container table-responsive card-body">
            <table class="table table-striped table-bordered">
                <thead>
                    <tr>
                        
                        <th class="text-nowrap">Course Name</th>
                      
                        <th class="text-nowrap">Course Category</th>
                        <th class="text-nowrap">Certificate Status</th>
                    </tr>
                </thead>
                <tbody>
    <?php foreach ($result as $course) { ?>
        <tr>
            
            <td class="fw-bold text-secondary text-nowrap"><?= $course['course_name'] ?></td>
          
            <td class="fw-bold text-secondary text-nowrap"><?= strtoupper(str_replace('_', ' ', $course['course_category'])) ?></td>

            <td >
            <div class="form-check form-switch ">
                                            <input class="form-check-input mx-auto toggle-certificate-switch"
                                                   type="checkbox"
                                                   id="toggleSwitch<?= $course['course_id'] ?>"
                                                   data-course-id="<?= $course['course_id'] ?>"
                                                   data-certificate-status="<?= $course['certificate_status'] ?>"
                                                <?php echo ($course['certificate_status'] == 1) ? 'checked' : ''; ?>>
                                            <label class="form-check-label" for="toggleSwitch<?= $course['course_id'] ?>"></label>
                                        </div>
            </td>
        </tr>
    <?php } ?>
</tbody>
            </table>
        </div>
    </div>
</main>


    </div>
    </div>
</div>

<script>
    // code to handle certificate toggle button clicks
    $(document).ready(function () {
    $('.toggle-certificate-switch').on('change', function () {
        const toggleSwitch = $(this);

        const courseId = toggleSwitch.data('course-id');
        const currentCertificateStatus = toggleSwitch.prop('checked') ? 1 : 0;

        $.ajax({
            url: 'certificates/certificate_status_server.php',
            method: 'POST',
            data: {
                courseId: courseId,
                certificateStatus: currentCertificateStatus
            },
            dataType: 'json',
            success: function (data) {
                console.log(data);

                const notificationDuration = 1000;

                if (data.success) {
                    toggleSwitch.data('Certificate-status', currentCertificateStatus);

                    Swal.fire({
                        icon: 'success',
                        title: 'Success!',
                        text: 'Certificate Status Updated Successfully.',
                        timer: notificationDuration,
                        showConfirmButton: false
                    });
                } else {
                    console.error('Failed to update Certificate status:', data.error);

                    Swal.fire({
                        icon: 'error',
                        title: 'Error!',
                        text: 'Failed to update Certificate status. Please try again.',
                        timer: notificationDuration,
                        showConfirmButton: false
                    });
                }
            }
        });
    });
});


</script>

</body>
</html>
