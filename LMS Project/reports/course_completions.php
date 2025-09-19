<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();
include("../includes/head.php");
include_once("../includes/authentication.php");
 $_SESSION['back_to'] = 'reports/reports_panel';
?>

<!-- Include necessary CSS and JavaScript libraries -->
<link rel="stylesheet" href="assets/css/report_page.css">

</head>
<style>.nowrap-cell {
  white-space: nowrap; /* Prevent text from wrapping */
}

/* Media query for smaller screens (e.g., mobile devices) */
@media (max-width: 768px) {
  .nowrap-cell {
    white-space: normal; /* Allow text to wrap on smaller screens */
  }
}</style>
<body>
 <?php
// Include necessary libraries and files
require '../vendor/autoload.php';
include('../includes/navbar.php');
include_once("../includes/authentication.php");

// Initialize database connection
if ($_SERVER["REQUEST_METHOD"] == "POST" && (isset($_POST["start_date"]) || isset($_POST["end_date"]) || isset($_POST["student_search"]) || isset($_POST["course_filter"]))) {
   $_SESSION['loading']=true;
    $startDate = $_POST['start_date'] ?? '';
    $endDate = $_POST['end_date'] ?? '';
    $studentSearch = $_POST['student_search'] ?? '';
    $courseFilter = $_POST['course_filter'] ?? '';

    // Initializing the base query
    $query = "SELECT
        users.registration_number,
        users.learning_permit,
        users.name,
        courses.course_name,
        courses.course_id,
        completed_courses.status,
        MAX(completed_courses.created_at) AS max_created_at,
        MIN(assigned_courses.created_at) AS assigned_created_at,
        IFNULL(SUM(time_tracking.total_time_spent), 'NA') AS total_completion_time
    FROM users
    JOIN completed_courses ON users.tab_id = completed_courses.user_tab_id
    JOIN assigned_courses ON users.tab_id = assigned_courses.user_tab_id
    JOIN courses ON completed_courses.course_id = courses.course_id
    LEFT JOIN time_tracking ON users.tab_id = time_tracking.user_tab_id AND completed_courses.course_id = time_tracking.course_id
    WHERE 1";

    // Applying additional conditions based on user input
    if (!empty($startDate) && !empty($endDate)) {
        $query .= " AND completed_courses.created_at BETWEEN '$startDate' AND '$endDate'";
    }

    if (!empty($studentSearch)) {
        $tabId = $_POST['user_id'];
        $query .= " AND (users.name LIKE '%$studentSearch%' OR users.registration_number LIKE '%$studentSearch%' OR users.learning_permit LIKE '%$studentSearch%' OR users.tab_id = '$tabId')";
    }

    if (!empty($courseFilter)) {
        $courseId = $_POST['course_id'];
        $query .= " AND (courses.course_name LIKE '%$courseFilter%' OR courses.course_id = '$courseId')";
    }

    // Grouping and ordering the results
    $query .= " GROUP BY
        users.registration_number,
        users.learning_permit,
        users.name,
        courses.course_name,
        courses.course_id,
        completed_courses.status
    ORDER BY MAX(completed_courses.created_at) DESC";

    
    $result = $conn->query($query);
 unset($_SESSION['loading']);
}
?>



    <div style="margin-top:100px;" class="container-fluid" id="wrapper">
        <div class="row p-3">
            <?php include_once("../includes/admin_panel_sidebar.php"); ?>
            <main class="col-md-9 ms-sm-auto col-lg-9 px-md-3 container-fluid" id="content_wrapper">
                <div class="card-body  ">
                    <form method="POST" action="">
                        <div class="card">
                            <div   class="card-header resp-text-head web-color text-white">
                                Completed Courses
                            </div>
                            <div class="card-body">
                        
                                <div class="row">
                                    <div class="col-md-3 mb-3">
                                            <span style="border-radius:0px 0px 0px 0px  !important;" class="badge d-flex align-items-center bg-secondary ">Search By...</span>
                                        <select style="border-radius:0px 0px 0px 0px  !important;" class="form-select text-smooth" id="filter_method" name="filter_method" onchange="clearSearchParameters()">
                                            <option value="" selected>Select</option>
                                            <option value="student">Search by Student</option>
                                            <option value="course">Search by Course</option>
                                            <option value="date">Search by Date</option>
                                        </select>
                                    </div>
                                    <div style="display:block;" class="col-md-3 mb-3 filter-input" id="start_date_input">
                                        <span style="border-radius:0px 0px 0px 0px  !important;" class="badge d-flex align-items-center bg-secondary ">Start Date</span>
                                        <input style="border-radius:0px 0px 0px 0px  !important;" type="date" class="form-control text-smooth " placeholder="Start Date" id="start_date" name="start_date" required>
                                    </div>
                                    <div style="display:block;" class="col-md-3 mb-3 filter-input" id="end_date_input">
                                        <span style="border-radius:0px 0px 0px 0px  !important;" class="badge d-flex align-items-center bg-secondary ">End Date</span>
                                        <input style="border-radius:0px 0px 0px 0px  !important;" type="date" class="form-control text-smooth " placeholder="Till Date" id="end_date" name="end_date" required>
                                    </div>
                                    <div style="display:block;"  class="col-md-3 mb-3 filter-input" id="student_search_input">
                                        <span style="border-radius:0px 0px 0px 0px  !important;" class="badge d-flex align-items-center bg-secondary ">Search By Learner</span>
                                        <input style="border-radius:0px 0px 0px 0px !important;" type="text" class="form-control text-smooth" placeholder="Search By Learner" id="student_search" name="student_search" list="student_list">
                                        <datalist id="student_list">
                                            <?php
                                            $studentQuery = "SELECT DISTINCT tab_id, name AS student_name, registration_number, learning_permit FROM users";
                                            $studentResult = $conn->query($studentQuery);

                                            // Generate the datalist options for all students
                                            while ($row = $studentResult->fetch_assoc()) {
                                                echo "<option value='" . $row['registration_number'] . ' - ' . $row['learning_permit'] . ' - ' . $row['student_name'] . "' data-tabid='" . $row['tab_id'] . "' data-regnumber='" . $row['registration_number'] . "' data-learnpermit='" . $row['learning_permit'] . "'>";
                                            }
                                            ?>
                                        </datalist>
                                    </div>
                                    <div style="display:block;" class="col-md-3 mb-3 filter-input" id="course_filter_input">
                                             <span style="border-radius:0px 0px 0px 0px  !important;" class="badge d-flex align-items-center bg-secondary ">Search Course</span>
                                        <input style="border-radius:0px 0px 0px 0px  !important;" type="text" class="form-control text-smooth" id="course_filter" placeholder="Search By Course" name="course_filter" list="course_list">
                                        <datalist id="course_list">
                                            <?php
                                            $courseQuery = "SELECT DISTINCT course_id, course_name FROM courses";
                                            $courseResult = $conn->query($courseQuery);

                                            while ($row = $courseResult->fetch_assoc()) {
                                                echo "<option value='" . $row['course_name'] . "' data-courseid='" . $row['course_id'] . "'>";
                                            }
                                            ?>
                                        </datalist>
                                    </div>
                                </div>
                            </div>
                            <div class="row p-2">
                                <div class="col-md-12 text-end">
                                    <input type="hidden" id="user_id" name="user_id" value="">
                                    <input type="hidden" id="course_id" name="course_id" value="">
                             
<button type="submit" class="btn web-button text-white" id="submitButton">
  Apply Filters
</button>

<script>
  document.addEventListener("DOMContentLoaded", function() {
    const submitButton = document.getElementById("submitButton");
    const form = document.querySelector("form");

    form.addEventListener("submit", function() {
      submitButton.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Working on it...';

      // Handle loading state until the page is fully loaded
      window.onload = function() {
        submitButton.innerHTML = "Apply Filters";
      };
    });
  });
</script>



                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </main>
        </div>
        
       
                
        <div class="row">
                   
            <div class=" table-container table-responsive col-md-12">
                <?php
                if (isset($result) && $result !== null && $result->num_rows > 0) {
                ?>
                <form method="POST" action="reports/export_excel.php">
                    <table style="font-size:14px;" class="table  table-striped table-bordered table-hover ">
                        <button type="submit" class="btn m-auto mb-3 d-block p-2 px-3 text-white btn-info" name="export">
                            <i class="fas fa-file-export"></i> Export
                        </button>
                        <thead>
                            <tr>
                            
                                <th class="border-0 text-nowrap">Reg #</th>
                                <th class="border-0 text-nowrap">LP #</th>
                                <th  class="border-0 text-nowrap">Full Name</th>
                                <th class="border-0 text-nowrap " colspan=2>Course Name</th>
                                <th class="border-0 text-nowrap">Assigned At</th>
                                <th class="border-0 text-nowrap">Completed At</th>
                                <th class="border-0 text-nowrap">Completed In</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            while ($row = $result->fetch_assoc()) {
                                echo "<tr>
                             
                                    <td class='fw-bold  text-secondary '>" . ucwords(strtolower($row["registration_number"])) . "</td>
                                    <td class='text-secondary   fw-bold '>" . ucwords(strtolower($row["learning_permit"])) . "</td>
                                    <td class='fw-bold  text-secondary '>" . ucwords(strtolower($row["name"])) . "</td>
                                    <td class='fw-bold  border-0 border-right  text-dark'>" . $row["course_name"] . "</td>
                                    <td class='fw-bold nowrap-cell border-0 border-left  text-success'><i class='fas  fa-check-circle'></i></td>
                                    <td class='fw-bold text-secondary '>" . date('M j, Y', strtotime($row["assigned_created_at"])) . "</td>
                                    <td class='fw-bold text-secondary '>" . date('M j, Y', strtotime($row["max_created_at"])) . "</td>
                                    <td class='text-secondary fw-bold'>" . (($row['total_completion_time'] === 'NA') ? 'NA' : gmdate("H:i:s", $row['total_completion_time'])) . "</td>
                                    <input type='hidden' name='registration_number[]' value='" . $row["registration_number"] . "'>
                                    <input type='hidden' name='learning_permit[]' value='" . $row["learning_permit"] . "'>
                                    <input type='hidden' name='name[]' value='" . $row["name"] . "'>
                                    <input type='hidden' name='course_name[]' value='" . $row["course_name"] . "'>
                                    <input type='hidden' name='assigned_created_at[]' value='" . $row["assigned_created_at"] . "'>
                                    <input type='hidden' name='created_at[]' value='" . $row["max_created_at"] . "'>
                                    <input type='hidden' name='total_completion_time[]' value='" . $row["total_completion_time"] . "'>
                                </tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </form>
                <?php
                } else if (isset($_POST["start_date"]) || isset($_POST["end_date"]) || isset($_POST["student_search"]) || isset($_POST["course_filter"])) {
                    echo "<script>
                    Swal.fire({
                        icon: 'info',
                        title: 'No Records Found',
                        text: 'No matching records were found',
                    });
                    </script>";
                }
                ?>
            </div>
        </div> 
    </div>

    <?php
    // Close the database connection
    $conn->close();
    ?>
    <script src="reports/reports.js"></script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const tableContainer = document.querySelector(".table-container");
            let isMouseDown = false;
            let startX, startY, scrollLeft, scrollTop;

            tableContainer.addEventListener("contextmenu", function(event) {
                event.preventDefault(); // Prevent the context menu from appearing on right-click
            });

            tableContainer.addEventListener("mousedown", function(event) {
                if (event.button === 2) { // Check if right mouse button is clicked
                    isMouseDown = true;
                    startX = event.pageX - tableContainer.offsetLeft;
                    startY = event.pageY - tableContainer.offsetTop;
                    scrollLeft = tableContainer.scrollLeft;
                    scrollTop = tableContainer.scrollTop;
                    tableContainer.style.cursor = "grabbing"; // Change cursor icon on right-click
                    event.preventDefault(); // Prevent default behavior of right-click
                }
            });

            tableContainer.addEventListener("mouseleave", function() {
                if (isMouseDown) {
                    isMouseDown = false;
                    tableContainer.style.cursor = "grab"; // Revert cursor icon when mouse leaves container
                }
            });

            tableContainer.addEventListener("mouseup", function() {
                if (isMouseDown) {
                    isMouseDown = false;
                    tableContainer.style.cursor = "grab"; // Revert cursor icon on mouse up
                }
            });

            tableContainer.addEventListener("mousemove", function(event) {
                if (!isMouseDown) return;
                event.preventDefault();
                const x = event.pageX - tableContainer.offsetLeft;
                const y = event.pageY - tableContainer.offsetTop;
                const walkX = (x - startX) * 2; // Adjust horizontal scrolling speed if needed
                const walkY = (y - startY) * 2; // Adjust vertical scrolling speed if needed
                tableContainer.scrollLeft = scrollLeft - walkX;
                tableContainer.scrollTop = scrollTop - walkY;
            });
        });
    </script>
</body>
</html>
