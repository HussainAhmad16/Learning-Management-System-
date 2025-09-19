<?php
// error_log(E_ALL);
// ini_set('display_errors',1);
session_start();
include_once("../../includes/head.php");
include_once("../../includes/authentication.php");
if ($role === 'learner') {
    header('Location: ../../no_access');
    exit;
}?>
</head>
<?php 
require '../../vendor/autoload.php';

use setasign\Fpdi\Fpdi;
use setasign\Fpdi\PdfReader;
// Initialize filter variables
$startDate = $_POST['start_date'] ?? '';
$endDate = $_POST['end_date'] ?? '';
$studentSearch = $_POST['student_search'] ?? '';
$courseFilter = $_POST['course_filter'] ?? '';

// Initialize the SQL query
$query = "SELECT
     u.name,u.learning_permit, u.registration_number, c.course_name, cc.created_at, cc.certificate_path 
    FROM completed_courses AS cc
    INNER JOIN users AS u ON cc.user_tab_id = u.tab_id
    INNER JOIN courses AS c ON cc.course_id = c.course_id
    WHERE cc.certificate_path IS NOT NULL";

// Add filter conditions to the query
if (!empty($startDate) && !empty($endDate)) {
    $query .= " AND cc.created_at BETWEEN '$startDate' AND '$endDate'";
}

if (!empty($studentSearch)) {
    $tabId = $_POST['user_id'];
    $query .= " AND (name LIKE '%$studentSearch%' OR u.registration_number LIKE '%$studentSearch%' OR u.learning_permit LIKE '%$studentSearch%' OR u.tab_id = '$tabId')";

}

if (!empty($courseFilter)) {
    $courseId = $_POST['course_id'];
    $query .= " AND (c.course_name LIKE '%$courseFilter%' OR c.course_id = '$courseId')";
}

$result = mysqli_query($conn, $query);
?>




<body>
    <?php include("../../includes/navbar.php"); ?>
    <div style="margin-top: 100px;" class="container-fluid">
        <div class="row p-3">
            <?php include_once("../../includes/admin_panel_sidebar.php"); ?>
            <main class="col-md-9 ms-sm-auto col-lg-9 px-md-3 container-fluid" id="content_wrapper">
                <div class="card">
                    <?php include('tab_bar.php'); ?>
                    <div class="card-body">
                        <!-- Add a form to submit filter criteria -->
                        <form method="POST" action="">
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
<input style="border-radius:0px 3px 3px 0px  !important;" type="date" class="form-control text-smooth " placeholder="Start Date" id="start_date" name="start_date">
</div>

<div class="col-md-3 mb-3 filter-input d-flex" id="end_date_input">
<span style="border-radius:3px 0px 0px 3px  !important;" class="badge d-flex align-items-center bg-secondary ">End Date</span>
<input style="border-radius:0px 3px 3px 0px  !important;" type="date" class="form-control text-smooth " placeholder="Till Date" id="end_date" name="end_date">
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

</div> <div class="row p-2">
                                <div class="col-md-12 text-end">
                                    <input type="hidden" id="user_id" name="user_id" value="">
                                    <input type="hidden" id="course_id" name="course_id" value="">
                                    <button type="submit" class="btn web-button text-white">Apply Filters</button>

                                </div>
                            </div>
                        </form>

                        <?php
                        if (isset($result)) {
                            echo '<div class="table-responsive">';
                            echo '<table class="table table-bordered table-striped">';
                            echo '<thead class="thead-dark">';
                            echo '<tr>';
                            echo '<th class="web-color text-white text-nowrap">LP #</th>';
                            echo '<th class="web-color text-white text-nowrap">Registration #</th>';
                            echo '<th class="web-color text-white text-nowrap">Full Name</th>';
                            echo '<th class="web-color text-white text-nowrap">Course</th>';
                            echo '<th class="web-color text-white text-nowrap">Achieved At</th>';
                            echo '<th class="web-color text-white text-nowrap">Certificate</th>';
                            echo '<th class="web-color text-white text-nowrap">Actions</th>'; // New column
                            echo '</tr>';
                            echo '</thead>';
                            echo '<tbody>';
                            while ($row = mysqli_fetch_assoc($result)) {
                                echo '<tr>';
                                echo '<td class="fw-bold text-secondary">' . ucwords($row['learning_permit']) . '</td>';
                                echo '<td class="fw-bold text-secondary">' . ucwords($row['registration_number']) . '</td>';
                                echo '<td class="fw-bold text-secondary">' . ucwords(strtolower($row['name'])) . '</td>';
                                echo '<td class="fw-bold text-secondary">' . ucwords($row['course_name']) . '</td>';
                                echo '<td class="fw-bold text-secondary">' . ucwords($row['created_at']) . '</td>';
                                echo '<td class="fw-bold text-secondary">' . 'Certificate of ' . ucwords($row['course_name']) . '</td>';
                                echo '<td class="fw-bold text-secondary text-nowrap">';
                                echo '<a href="../../' . $row['certificate_path'] . '" class="btn btn-view" target="_blank">
                                        <i class="far fa-eye"></i> View
                                      </a>';
                                echo ' <a href="reports/all_reports/convert_to_pdf.php?img='.'../../' . urlencode($row['certificate_path']) . '" class="btn btn-download" target="_blank">
                                        <i class="fas fa-download"></i> Download PDF
                                      </a>';
                                echo '</td>';
                                
                         // Link to PDF conversion script
                                echo '</tr>';
                            }
                            echo '</tbody>';
                            echo '</table>';
                            echo '</div>';
                        }
                        ?>
                    </div>
                </div>
            </main>
        </div>
    </div>
    <script src="reports/reports.js"></script>
</body>
</html>
