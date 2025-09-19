<?php
session_start();
include("../includes/head.php");
include("../includes/disable_cache.php");
include_once("../includes/authentication.php");
?>
<link rel="stylesheet" href="assets/css/report_page.css">
<script>  if ( window.history.replaceState ) {
        window.history.replaceState( null, null, window.location.href );
    }</script>
    
    
</head>
<body>
    <?php
    require '../vendor/autoload.php';
    use PhpOffice\PhpSpreadsheet\Spreadsheet;
    use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
    include('../includes/navbar.php');
    include_once("../includes/authentication.php");
    // Associative array for column header labels.
    $columnLabels = array(
        'Users_Assigned_Courses' => array('Registration Number', 'Learning Permit', 'Full Name', 'Course Name', 'Assigned At'),
        'Users_Completed_Units' => array('Registration Number', 'Learning Permit', 'Full Name', 'Course Name', 'Unit Name', 'Completion Status', 'Completed At'),
        'Users_Lesson_Completion' => array('Registration Number', 'Learning Permit', 'Full Name', 'Unit Name', 'Lesson Name', 'Completion Status', 'Completed At'),
        'Course_Completion' => array('Registration Number', 'Learning Permit', 'Full Name', 'Course Name', 'Status', 'Completed At')
    );

    $defaultColumnLabels = array('Column 1', 'Column 2', 'Column 3', 'Column 4', 'Column 5', 'Column 6');

    $startDate = "";
    $endDate = "";
    $studentSearch = "";
    $courseFilter = "";
    $reportName = $_GET['report_name'];

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $startDate = $_POST["start_date"];
        $endDate = $_POST["end_date"];
        $studentSearch = $_POST["student_search"];
        $courseFilter = $_POST["course_filter"];
    }
  
    ?>
    <div style="margin-top:100px;" class="container-fluid" id="wrapper">
    <div class="row p-3">
    <?php include_once("../includes/admin_panel_sidebar.php"); ?>
    <main class="col-md-9 ms-sm-auto col-lg-9 px-md-3 container-fluid" id="content_wrapper">
        <div  class=" row">
            <div class="col-md-12">
                <a href="reports/reports_panel" class="text-decoration-none text-dark mb-3">
                    <i class="fa-solid fa-arrow-right-from-bracket me-1 fa-flip-horizontal"></i> Go Back
                </a>

            </div>
        </div>
        <hr>
        <div  class="card pb-5">

            <div   class="card-header resp-text-head web-color text-white">
                <?php echo ucwords(str_replace('_', ' ', $reportName)); ?>
            </div>
            <div  class="card-body  ">
            <form method="POST" action="">

                    <div class="row">
                    
                    <div class="col-md-3 mb-3">
    <select class="form-select text-smooth" id="filter_method" name="filter_method" onchange="clearSearchParameters()">
        <option value="" selected>Search by...</option>
        <option value="student">Search by Student</option>
        <option value="course">Search by Course</option>
        <option value="date">Search by Date</option>
    </select>
</div>


 <div class="col-md-3 mb-3 filter-input" id="start_date_input">
                            <input type="text" class="form-control text-smooth" placeholder="Start Date" id="start_date"
                                name="start_date">
                        </div>
                        <div class="col-md-3 mb-3 filter-input" id="end_date_input">
                            <input type="text" class="form-control text-smooth" placeholder="Till Date" id="end_date"
                                name="end_date">
                        </div>
                        <div class="col-md-3 mb-3 filter-input" id="student_search_input">
                            <input type="text" class="form-control text-smooth" placeholder="Search By Learner"
                                id="student_search" name="student_search" value="<?php echo $studentSearch; ?>"
                                list="student_list">
                            <datalist id="student_list">
                                <?php
                               $studentQuery = "SELECT DISTINCT tab_id, CONCAT(first_name, ' ', last_name) AS student_name, registration_number, learning_permit FROM users";
                               $studentResult = $conn->query($studentQuery);
                               
                               // Generate the datalist options for all students
                               while ($row = $studentResult->fetch_assoc()) {
                                echo "<option value='" . $row['registration_number'] . ' - ' . $row['learning_permit'] . ' - ' . $row['student_name'] . "' data-tabid='" . $row['tab_id'] . "' data-regnumber='" . $row['registration_number'] . "' data-learnpermit='" . $row['learning_permit'] . "'>";
                            }  
                                ?>
                            </datalist>
                        </div>
                        <div class="col-md-3 mb-3 filter-input" id="course_filter_input">
    <input type="text" class="form-control text-smooth" id="course_filter" placeholder="Search By Course" name="course_filter" list="course_list">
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
                    <div class="row">
                        <div class="col-md-12 text-end">
                            <input type="hidden" id="user_id" name="user_id" value="">
                            <input type="hidden" id="course_id" name="course_id" value="">
                            <button type="submit" class="btn web-button text-white">Apply Filters</button>
                            <button type="submit" class="btn web-button text-white" name="export">Export to
                                Excel</button>

                        </div>
                    </div>
                </form>
            </div>
            <?php
            if ($_SERVER["REQUEST_METHOD"] == "POST" && (isset($_POST["start_date"]) || isset($_POST["end_date"]) || isset($_POST["student_search"]) || isset($_POST["course_filter"]))) {
                // Depending on the reportName, generate the report content.
                switch ($reportName) {
                    case 'Users_Assigned_Courses':
                        $query = "SELECT users.registration_number, users.learning_permit, CONCAT(users.first_name, ' ', users.last_name) AS full_name, courses.course_name, assigned_courses.created_at
                       FROM users
                       JOIN assigned_courses ON users.tab_id = assigned_courses.user_tab_id
                       JOIN courses ON assigned_courses.course_id = courses.course_id
                       WHERE 1";

                        if (!empty($startDate) && !empty($endDate)) {
                            $query .= " AND assigned_courses.created_at BETWEEN '$startDate' AND '$endDate'";
                        }

                       if (!empty($studentSearch)) {
    $tabId = $_POST['user_id'];
    $query .= " AND (CONCAT(users.first_name, ' ', users.last_name) LIKE '%$studentSearch%' OR users.registration_number LIKE '%$studentSearch%' OR users.learning_permit LIKE '%$studentSearch%' OR users.tab_id = '$tabId')";
}


                        if (!empty($courseFilter)) {
                            $courseId = $_POST['course_id'];
                            $query .= " AND (courses.course_name LIKE '%$courseFilter%' OR courses.course_id = '$courseId')";
                        }

                        $result = $conn->query($query);
                        break;

                    case 'Users_Completed_Units':
                        $query = "SELECT users.registration_number, users.learning_permit, CONCAT(users.first_name, ' ', users.last_name) AS full_name, courses.course_name, units.unit_name, completed_units.completion_status, completed_units.created_at
                           FROM users
                           JOIN completed_units ON users.tab_id = completed_units.user_tab_id
                           JOIN units ON completed_units.unit_id = units.unit_id
                           JOIN courses ON units.course_id = courses.course_id
                           WHERE 1";

                        if (!empty($startDate) && !empty($endDate)) {
                            $query .= " AND completed_units.created_at BETWEEN '$startDate' AND '$endDate'";
                        }

                        if (!empty($studentSearch)) {
                            $selectedTabId = $_POST['user_id'];
                            $query .= " AND (CONCAT(users.first_name, ' ', users.last_name) LIKE '%$studentSearch%' OR users.tab_id = '$selectedTabId')";
                        }

                        if (!empty($courseFilter)) {
                            $selectedCourseId = $_POST['course_id'];
                            $query .= " AND (courses.course_name LIKE '%$courseFilter%' OR courses.course_id = '$selectedCourseId')";
                        }

                        $result = $conn->query($query);
                        break;

                    case 'Users_Lesson_Completion':
                        $query = "SELECT users.registration_number, users.learning_permit, CONCAT(users.first_name, ' ', users.last_name) AS full_name, units.unit_name, lessons.lesson_name, lesson_completion.completion_status, lesson_completion.created_at
                               FROM users
                               JOIN lesson_completion ON users.tab_id = lesson_completion.user_tab_id
                               JOIN units ON lesson_completion.unit_id = units.unit_id
                               JOIN lessons ON lesson_completion.lesson_id = lessons.lesson_id
                               JOIN courses ON units.course_id = courses.course_id  -- Join with courses to link the lesson to its course
                               WHERE 1";

                        if (!empty($startDate) && !empty($endDate)) {
                            $query .= " AND lesson_completion.created_at BETWEEN '$startDate' AND '$endDate'";
                        }

                       if (!empty($studentSearch)) {
    $tabId = $_POST['user_id'];
    $query .= " AND (CONCAT(users.first_name, ' ', users.last_name) LIKE '%$studentSearch%' OR users.registration_number LIKE '%$studentSearch%' OR users.learning_permit LIKE '%$studentSearch%' OR users.tab_id = '$tabId')";
}


                        if (!empty($courseFilter)) {
                            // Use a subquery to find the course_id by the course name
                            $courseName = $_POST['course_filter'];
                            $subQuery = "SELECT course_id FROM courses WHERE course_name LIKE '%$courseName%'";
                            $query .= " AND units.course_id IN ($subQuery)";
                        }

                        $result = $conn->query($query);
                        break;


                    case 'Course_Completion':
                        $query = "SELECT users.registration_number, users.learning_permit, CONCAT(users.first_name, ' ', users.last_name) AS full_name, courses.course_name, completed_courses.status, completed_courses.created_at
                           FROM users
                           JOIN completed_courses ON users.tab_id = completed_courses.user_tab_id
                           JOIN courses ON completed_courses.course_id = courses.course_id
                           WHERE 1";

                        if (!empty($startDate) && !empty($endDate)) {
                            $query .= " AND completed_courses.created_at BETWEEN '$startDate' AND '$endDate'";
                        }

                       if (!empty($studentSearch)) {
    $tabId = $_POST['user_id'];
    $query .= " AND (CONCAT(users.first_name, ' ', users.last_name) LIKE '%$studentSearch%' OR users.registration_number LIKE '%$studentSearch%' OR users.learning_permit LIKE '%$studentSearch%' OR users.tab_id = '$tabId')";
}


                        if (!empty($courseFilter)) {
                            $courseId = $_POST['course_id'];
                            $query .= " AND (courses.course_name LIKE '%$courseFilter%' OR courses.course_id = '$courseId')";
                        }

                        $result = $conn->query($query);
                        break;

                    default:
                        $reportContent .= "Invalid report name";
                        break;
                }


                ?>

     

        </div></main>
    </div>
    <div class="row">           <?php
                if (isset($result) && $result) {
                    if ($result->num_rows > 0) {
                        ?>
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <?php
                                        // Fetching field names as column headers and showing dynamically.
                                        $fields = $result->fetch_fields();
                                        foreach ($fields as $index => $field) {
                                            $reportLabel = isset($columnLabels[$reportName][$index]) ? $columnLabels[$reportName][$index] : $defaultColumnLabels[$index];
                                            echo "<th class='p-3'>" . ucwords(str_replace('_', ' ', $reportLabel)) . "</th>";
                                        }
                                        ?>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    while ($row = $result->fetch_assoc()) {
                                        echo "<tr>";
                                        foreach ($row as $key => $value) {
                                            if ($reportName === 'Users_Completed_Units' && $key === 'completion_status') {
                                                echo "<td class='bg-success text-white p-2 text-center'><i class='fas fa-check'></i></td>";
                                            } elseif ($reportName === 'Users_Lesson_Completion' && $key === 'completion_status') {
                                                echo "<td class='bg-success text-white p-2 text-center'><i class='fas fa-check'></i></td>";
                                            } elseif ($reportName === 'Course_Completion' && $key === 'status' && strtolower($value) === 'completed') {
                                                echo "<td class='bg-success text-white p-2 text-center'><i class='fas fa-check'></i></td>";
                                            } elseif (($reportName === 'Users_Assigned_Courses' || $reportName === 'Course_Completion') && $key === 'course_name' && $value === $row['course_name']) {
                                                echo "<td class='fw-bold p-2 text-secondary' style='background:#FFF3DA!important;'>$value</td>";
                                            } elseif ($reportName === 'Users_Completed_Units' && $key === 'unit_name') {
                                                echo "<td class='fw-bold p-2 text-secondary' style='background:#FFF3DA!important;'>$value</td>";
                                            } elseif ($reportName === 'Users_Lesson_Completion' && $key === 'lesson_name') {
                                                echo "<td class='fw-bold p-2 text-secondary' style='background:#F0E68C!important;'>$value</td>";
                                            } else {
                                                echo "<td class='text-secondary fw-bold'>$value</td>";
                                            }
                                        }
                                        echo "</tr>";
                                    }
                                    // if (isset($_POST['export'])) {
                                    //     // Create a spreadsheet and add data
                                    //     $spreadsheet = new Spreadsheet();
                                    //     $sheet = $spreadsheet->getActiveSheet();

                                    //     // Populate the Excel sheet with data
                                    //     $rowIndex = 1;
                                    //     foreach ($result as $row) {
                                    //         $colIndex = 1;
                                    //         foreach ($row as $key => $value) {
                                    //             $sheet->setCellValueByColumnAndRow($colIndex, $rowIndex, $value);
                                    //             $colIndex++;
                                    //         }
                                    //         $rowIndex++;
                                    //     }

                                    //     // Set the headers for downloading the Excel file
                                    //     header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
                                    //     header('Content-Disposition: attachment; filename="exported_data.xlsx"');
                                    //     header('Content-Transfer-Encoding: binary');

                                    //     // Create an Xlsx writer and save the Excel file
                                    //     $writer = new Xlsx($spreadsheet);
                                    //     $writer->save('php://output');
                                        
                                    //     // Clean the output buffer
                                    //     ob_end_clean();
                                    //     exit;
                                    // }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                        <?php

                    } else {

                        echo "<script>
Swal.fire({
    icon: 'info',
    title: 'No Data Found',
    text: 'No data found for this report.',
});
</script>";
                    }

                    $result->close();
                } else {

                    echo "<script>
Swal.fire({
    icon: 'error',
    title: 'Error',
    text: 'Error executing the query: " . $conn->error . "',
});
</script>";
                }
           
                
              ;
             
                
          

            }
            ?></div></div>
    <script>
    function clearSearchResults() {
        // Clear the search input field
        document.getElementById('student_search').value = '';

        // Clear the datalist options
        var datalist = document.getElementById('student_list');
        while (datalist.firstChild) {
            datalist.removeChild(datalist.firstChild);
        }
    }
 
    $('#start_date').on('focus', function () {
        convertToDatePicker($(this));
    });

    $('#end_date').on('focus', function () {
        convertToDatePicker($(this));
    });

    $('#student_search').on('input', function () {
        var selectedOption = $('#student_list option[value="' + $(this).val() + '"]');
        var tabId = selectedOption.data("tabid");
        var regNumber = selectedOption.data("regnumber");
        var learnPermit = selectedOption.data("learnpermit");
        console.log("Selected Tab ID:", tabId);
        if (tabId) {
            $('#user_id').val(tabId);
        }
        if (regNumber) {
            $('#registration_number').val(regNumber);
        }
        if (learnPermit) {
            $('#learning_permit').val(learnPermit);
        }
    });

    $('#course_filter').on('input', function () {
        var selectedOption = $('#course_list option[value="' + $(this).val() + '"]');
        var courseId = selectedOption.data("courseid");
        console.log("Selected Course ID:", courseId);
        if (courseId) {
            $('#course_id').val(courseId);
        }
    });

    // Initially hide all input boxes
    $('.filter-input').hide();

    $('#filter_method').on('change', function () {
        var selectedMethod = $(this).val();

        // Hide all input boxes
        $('.filter-input').hide();

        // Show input boxes based on the selected method
        if (selectedMethod === 'student') {
            $('#student_search_input').show();
        } else if (selectedMethod === 'course') {
            $('#course_filter_input').show();
        } else if (selectedMethod === 'date') {
            $('#start_date_input').show();
            $('#end_date_input').show();
        }
    });
    // Create copies of the datalist options when the page loads
var studentDatalistCopy = document.getElementById('student_list').cloneNode(true);
var courseDatalistCopy = document.getElementById('course_list').cloneNode(true);

function clearSearchParameters() {
    // Clear the search input field
    document.getElementById('student_search').value = '';
    document.getElementById('course_filter').value = '';

    // Restore the original datalist options
    var studentDatalist = document.getElementById('student_list');
    studentDatalist.parentNode.replaceChild(studentDatalistCopy, studentDatalist);

    var courseDatalist = document.getElementById('course_list');
    courseDatalist.parentNode.replaceChild(courseDatalistCopy, courseDatalist);
}

// Attach the clearSearchParameters function to the filter_method change event
document.getElementById('filter_method').addEventListener('change', function() {
    clearSearchParameters();
});
</script>

  
</body>
</html>
