<?php
session_start();
include_once("../includes/head.php");
include_once("../includes/authentication.php");

if($role === 'learner'){
    header('Location: ../no_access');
    exit;
    }
   $_SESSION['back_to'] = 'admin_home';
?>
<style>
    /* .boxes .box-icon {
    transition-timing-function: ease-in !important;
    transition: 0.2s !important;
} 
.boxes:hover .box-icon {
    transform: scale(1.1);
}  */

    .boxes a {
        color: #4477CE !important;
    }

    /* .boxes a:hover {
    color: rgb(17, 123, 245) !important;
} */

    /* a .box:hover {
    border-top: 12px solid #F8DE22 !important;
} */

    /* Adjust the transition properties for smoother animation */
    a .box {
        transition-timing-function: ease-in-out !important;
        border-left: 6px solid #F8DE22 !important;
        transform: scale(1);
        transition: transform 0.2s ease-in-out, border-left 0.2s ease-in-out;
        /* Transition both transform and border-left */
    }

    a .box:hover {
        border-left: 12px solid #F8DE22 !important;

    }

    .box:hover {
        transition: 0.2s ease-in-out;
        /* Adjust the duration for other properties */
        /* transition: 0.1s !important; */
        /* Removed this line */
    }
</style>
</head>

<body>
    <?php include("../includes/navbar.php"); ?>

    <div style="margin-top: 100px;" class="container-fluid">
        
      <div class="row p-3">
    <?php include_once("../includes/admin_panel_sidebar.php"); ?>
    <main class="col-md-9 ms-sm-auto col-lg-9 px-md-3 container-fluid" id="content_wrapper">
        <div class="row">
        <?php if (hasPermission('Assigned Courses', $_SESSION['permissions'])) { ?>
            <div class="boxes col-md-4 mb-4">
                <a class="text-decoration-none" href="reports/assigned_courses">
                    <div class="box bg-light p-4 rounded shadow">
                        <i class="fas box-icon fa-2x mb-3 fa-list-alt"></i>
                        <h5>Assigned Courses</h5>
                    </div>
                </a>
            </div><?php } ?>
            <?php if (hasPermission('Completed Units', $_SESSION['permissions'])) { ?>
            <div class="boxes col-md-4 mb-4">
                <a class="text-decoration-none" href="reports/units_completions">
                    <div class="box bg-light p-4 rounded shadow">
                        <i class="fas box-icon fa-2x mb-3 fa-tasks"></i>
                        <h5>Completed Units</h5>
                    </div>
                </a>
            </div> <?php } ?>
            <?php if (hasPermission('Completed Lessons', $_SESSION['permissions'])) { ?>
            <div class="boxes col-md-4 mb-4">
                <a class="text-decoration-none" href="reports/lesson_completions">
                    <div class="box bg-light p-4 rounded shadow">
                        <i class="fas box-icon fa-2x mb-3 fa-chart-pie"></i>
                        <h5>Completed Lessons</h5>
                    </div>
                </a>
            </div> <?php } ?>
            <?php if (hasPermission('Completed Courses', $_SESSION['permissions'])) { ?>
            <div class="boxes col-md-4 mb-4">
                <a class="text-decoration-none" href="reports/course_completions">
                    <div class="box bg-light p-4 rounded shadow">
                        <i class="fas box-icon fa-2x mb-3 fa-check-circle"></i>
                        <h5>Completed Courses</h5>
                    </div>
                </a>
            </div> <?php } ?>
            <?php if (hasPermission('Summary Reports', $_SESSION['permissions'])) { ?>
            <div class="boxes col-md-4 mb-4">
                <a class="text-decoration-none" href="reports/all_reports/all_reports">
                    <div class="box bg-light p-4 rounded shadow">
                        <i class="fas box-icon fa-2x mb-3 fa-folder"></i>
                        <h5>Summary Reports</h5>
                    </div>
                </a>
            </div><?php } ?>
            <?php if (hasPermission('Theory Attendance', $_SESSION['permissions'])) { ?>
            <div class="boxes col-md-4 mb-4">
                <a class="text-decoration-none" href="reports/theory_attendance">
                    <div class="box bg-light p-4 rounded shadow">
                        <i class="fas box-icon fa-2x mb-3 fa-calendar-check"></i>
                        <h5>Theory Attendance</h5>
                    </div>
                </a>
            </div><?php } ?>
        
        </div>
    </main>
</div>

    </div>

    <script>



    </script>
<?php include('includes/footer.php') ?>
</body>

</html>