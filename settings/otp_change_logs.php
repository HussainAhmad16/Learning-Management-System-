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
<?php include_once("../includes/navbar.php");?>
<div style="margin-top:100px;" class="container-fluid" id="wrapper">

    <div class="row p-3">
        <!-- Sidebar (visible on larger screens) -->
   <?php include_once("../includes/admin_panel_sidebar.php"); ?>
        <!-- Content (visible on all screens) -->
        <main class="col-md-9 ms-sm-auto col-lg-9 px-md-3 container-fluid" id="content_wrapper">
    <div class="card pb-4 pb-lg-0 pb-xl-0">
        <div class="container-fluid web-color  text-white card-header text-center">
         <h2>OTP Change Logs</h2>
        </div>
    <div class="container card-body ">
       
       
        <div id="logsContainer" class="mt-3"></div>
    </div>
    
    </div>
    </main>
</div>
    <script>
        $(document).ready(function() {
            // Fetch OTP change logs
                $.ajax({
                    url: 'settings/fetch_otp_logs.php', // Backend PHP file to fetch logs
                    type: 'GET',
                    dataType: 'json',
                success: function(data) {
                        let logHtml = '<table class="table table-bordered">';
                        logHtml += '<thead><tr><th>Course Name</th><th>Changed By</th><th>Old Status</th><th>New Status</th><th>Changed At</th></tr></thead>';
                        logHtml += '<tbody>';

                        if (data.length > 0) {
                            data.forEach(log => {
                                logHtml += `
                                    <tr>
                                        <td>${log.course_name}</td>
                                        <td>${log.changed_by}</td>
                                        <td>${log.old_status}</td>
                                        <td>${log.new_status}</td>
                                        <td>${log.changed_at}</td>
                                    </tr>
                                `;
                            });
                        } else {
                            logHtml += '<tr><td colspan="5" class="text-center">No logs found</td></tr>';
                        }

                        logHtml += '</tbody></table>';
                        $('#logsContainer').html(logHtml);
                    },
                    error: function() {
                        $('#logsContainer').html('<div class="alert alert-danger">Failed to fetch logs.</div>');
                    }
                });
           
        });
    </script>
</body>
</html>