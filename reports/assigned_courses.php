<?php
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
        $startDate = $_POST['start_date'] ?? '';
        $endDate = $_POST['end_date'] ?? '';
        $studentSearch = $_POST['student_search'] ?? '';
        $courseFilter = $_POST['course_filter'] ?? '';
        $query = "SELECT users.registration_number, users.learning_permit, users.name, courses.course_name, assigned_courses.created_at
        FROM users
        JOIN assigned_courses ON users.tab_id = assigned_courses.user_tab_id
        JOIN courses ON assigned_courses.course_id = courses.course_id
        WHERE 1";

if (!empty($startDate) && !empty($endDate)) {
 $query .= " AND assigned_courses.created_at BETWEEN '$startDate' AND '$endDate'";
}

if (!empty($studentSearch)) {
 $tabId = $_POST['user_id'];
 $query .= " AND (users.name LIKE '%$studentSearch%' OR users.registration_number LIKE '%$studentSearch%' OR users.learning_permit LIKE '%$studentSearch%' OR users.tab_id = '$tabId')";
}

if (!empty($courseFilter)) {
 $courseId = $_POST['course_id'];
 $query .= " AND (courses.course_name LIKE '%$courseFilter%' OR courses.course_id = '$courseId')";
}

$result = $conn->query($query);
  }
    ?>

    <!-- Display the records in a table -->
    <div style="margin-top:100px;" class="container-fluid" id="wrapper">
    <div class="row p-3">
    <?php include_once("../includes/admin_panel_sidebar.php"); ?>
    <main class="col-md-9 ms-sm-auto col-lg-9 px-md-3 container-fluid" id="content_wrapper">
    <div class="card-body  ">
        <form method="POST" action="">
<div class="card">
<div   class="card-header resp-text-head web-color text-white">
                Assigned Courses
            </div>
            <div class="card-body">
                            <div class="row">

                                <div class="col-md-3 mb-3">
                                    <select class="form-select text-smooth" id="filter_method" name="filter_method"
                                        onchange="clearSearchParameters()">
                                        <option value="" selected>Search by...</option>
                                        <option value="student">Search by Student</option>
                                        <option value="course">Search by Course</option>
                                        <option value="date">Search by Date</option>
                                    </select>
                                </div>

                                <div class="col-md-3 mb-3 filter-input d-flex" id="start_date_input">
    <span style="border-radius:3px 0px 0px 3px  !important;" class="badge d-flex align-items-center bg-primary ">Start Date</span>
    <input style="border-radius:0px 3px 3px 0px  !important;" type="date" class="form-control text-smooth " placeholder="Start Date" id="start_date" name="start_date" required>
</div>

<div class="col-md-3 mb-3 filter-input d-flex" id="end_date_input">
    <span style="border-radius:3px 0px 0px 3px  !important;" class="badge d-flex align-items-center bg-secondary ">End Date</span>
    <input style="border-radius:0px 3px 3px 0px  !important;" type="date" class="form-control text-smooth " placeholder="Till Date" id="end_date" name="end_date" required>
</div>

                                <div class="col-md-3 mb-3 filter-input" id="student_search_input">
                                    <input type="text" class="form-control text-smooth" placeholder="Search By Learner"
                                        id="student_search" name="student_search"
                                        list="student_list">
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
                                <div class="col-md-3 mb-3 filter-input" id="course_filter_input">
                                    <input type="text" class="form-control text-smooth" id="course_filter"
                                        placeholder="Search By Course" name="course_filter" list="course_list">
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

        document.querySelector("form").addEventListener("submit", function() {
            submitButton.innerHTML = "Working on it...";
        });
    });
</script>
                                </div>
                            </div>
                            </div>
                        </form>
                    </div>
    </main></div>
                    <div class="row">
                    <div class=" table-container table-responsive col-md-12">
            <?php
            if (isset($result) && $result !== null && $result->num_rows > 0) {
              ?>  <table class="table table-bordered  table-hover">
                    <thead>
                        <tr>
                            <th class="">Reg #</th>
                            <th class="">LP #</th>
                            <th class="">Name</th>
                            <th class="">Course Name</th>
                            <th class="">Assigned At</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white">
                        <?php
                        
                           while ($row = $result->fetch_assoc()) {
    echo "<tr>";
    echo "<td class='fw-bold p-3 px-2 border-0 border nowrap-cell text-secondary'>" . ucwords(strtolower($row["registration_number"])) . "</td>";
    echo "<td class='fw-bold p-3 px-2 border-0 border nowrap-cell text-secondary'>" . ucwords(strtolower($row["learning_permit"])) . "</td>";
    echo "<td class='fw-bold p-3 px-2 border-0 border nowrap-cell text-secondary'>" . ucwords(strtolower($row["name"])) . "</td>";
    echo "<td class='fw-bold p-3 px-2 border-0 border nowrap-cell text-secondary' style='background:#FFF3DA!important;'>" . $row["course_name"] . "</td>";
    echo "<td class='fw-bold p-3 px-2 border-0 border nowrap-cell text-secondary'>" . date('M j, Y', strtotime($row["created_at"])) . "</td>";
    echo "</tr>";
}

                        } else if (isset($_POST["start_date"]) || isset($_POST["end_date"]) || isset($_POST["student_search"]) || isset($_POST["course_filter"])) {
                            echo "<script>
                            Swal.fire({
                                icon: 'info',
                                title: 'No Records Found',
                                text: 'No matching records were found, or the user does not have any assigned courses',
                            });
                            </script>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <?php
    // Close the database connection
    $conn->close();
    ?>
     <script src="reports/reports.js"></script>
     <script>document.addEventListener("DOMContentLoaded", function() {
  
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
