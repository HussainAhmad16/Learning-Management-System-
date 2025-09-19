<?php
session_start();
include_once("../includes/head.php");
include_once("../includes/authentication.php");
$_SESSION['back_to'] = 'js_back';
?>   
<!-- Disable caching -->
<meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate">
<meta http-equiv="Pragma" content="no-cache">
<meta http-equiv="Expires" content="0">
</head>
<script>
    // Disable caching
    window.onbeforeunload = function () {
        window.history.forward();
    };
</script>
<style>
    .toggle-icon {
        transition: transform 0.3s;

    }
    .collapsed .toggle-icon {
        transform: rotate(0deg);

    }
    .toggle-icon::before {
        content: "\f077";

    }
    .collapsed .toggle-icon::before {
        content: "\f078";
    }
    a:hover .list-group-item {

        color: grey !important;
    }
     
        .btn-custom {
            background-color: #007bff; /* Primary color */
            color: white;
            border-radius: 25px;
            font-size: 16px;
            font-weight: 500;
            border: none;
            transition: background-color 0.3s ease, transform 0.3s ease;
        }

        .btn-custom:hover {
            background-color: #0056b3; /* Darker shade for hover effect */
            transform: scale(1.05);
        }
.hidden {
    display: none;
}

</style>
<body>
    <?php
    $userId = isset($_GET['id']) ? intval($_GET['id']) : 0;
    $query = "
    SELECT u.*, p.pic_name AS profile_photo
    FROM users u
    LEFT JOIN profile_photos p ON u.tab_id = p.user_tab_id
    WHERE u.tab_id = $userId
";
    $result = mysqli_query($conn, $query);
    $user = mysqli_fetch_assoc($result);
    ?>
    <?php include_once("../includes/navbar.php"); ?>
    <div style="margin-top: 80px;" class="container-fluid px-5">

        <div class="main-body px-5">
            <!--
    <div class="alert alert-info alert-dismissible slide-alert position-fixed container" role="alert" style="display: none; z-index: 999;">
        You can edit the user profile by clicking the Edit Icon Button.
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    -->
            <br>
            <div class="row">
                <div class="col-12 col-md-6">
                  <div class="card mb-3">

                        <div class="card-head web-color p-3 text-white">


                            <?php
                            // Retrieving enrolled courses for the user from the database
                            $enrolledCoursesQuery = "SELECT courses.course_name, courses.course_id FROM courses
        INNER JOIN assigned_courses ON courses.course_id = assigned_courses.course_id
        WHERE assigned_courses.user_tab_id = $userId";
                            $enrolledCoursesResult = mysqli_query($conn, $enrolledCoursesQuery);

                            if ($enrolledCoursesResult && mysqli_num_rows($enrolledCoursesResult) > 0) {
                                while ($row = mysqli_fetch_assoc($enrolledCoursesResult)) {
                                    $courseName = $row['course_name'];
                                    $course_id = $row['course_id'];

                                    echo '<div style="border:1px #ffffff45 solid;" class="course-container px-3 py-2 mb-3">';
                                    echo '<div class="row align-items-center">'; // Start of row
                                    // Course name column
                                    echo '<div class="col-12 col-md-8">';
                                    echo '<span class="fs-6 fw-bold">' . htmlspecialchars($courseName) . '</span>';
                                    echo '</div>';
                                    // Buttons column (visible on large screens)
                                    echo '<div class="col-md-4 buttons-container d-none d-md-flex justify-content-end">';
                                    if (hasPermission('Discard Course', $_SESSION['permissions'])) {
                                        // Unassign button
                                        echo '<form id="discardForm_' . $course_id . '" class="d-inline-block" method="post" action="">';
                                        echo '<input type="hidden" name="course_id" value="' . $course_id . '">';
                                        echo '<input type="hidden" name="user_id" value="' . $userId . '">';
                                        echo '<button type="button" onclick="confirmDiscard(\'discardForm_' . $course_id . '\')" class="text-nowrap px-3 btn btn-danger btn-sm"><i class="fas fa-trash-alt"></i> Discard</button>';
                                        echo '<input type="submit" name="discard" style="display:none;">';
                                        echo '</form>';

                                    }
                                    if (hasPermission('Reset Course', $_SESSION['permissions'])) {
                                        // Reset button
                                        echo '<form id="resetForm_' . $course_id . '" class="d-inline-block" method="post" action="">';
                                        echo '<input type="hidden" name="course_id" value="' . $course_id . '">';
                                        echo '<input type="hidden" name="user_id" value="' . $userId . '">';
                                        echo '<button type="button" onclick="confirmReset(\'resetForm_' . $course_id . '\')" class="btn btn-warning text-nowrap px-3 ms-2 btn-sm"><i class="fas fa-sync-alt"></i> Reset</button>';
                                        echo '<input type="submit" name="reset" style="display:none;">';
                                        echo '</form>';

                                    }
                                    echo '</div>'; // End of buttons column
                            
                                    echo '</div>'; // End of row
                            
                                    // Buttons container for small screens (visible on small screens)
                                    echo '<div class="row buttons-container d-md-none">';
                                    if (hasPermission('Discard Course', $_SESSION['permissions'])) {
                                        // Unassign button
                                        echo '<div class="col-6">';
                                        echo '<form id="discardForm" class="d-inline-block" method="post" action="">';
                                        echo '<input type="hidden" name="course_id" value="' . $course_id . '">';
                                        echo '<input type="hidden" name="user_id" value="' . $userId . '">';
                                        echo '<button type="button" onclick="confirmDiscard(\'discardForm\')" class="text-nowrap px-3 btn btn-danger btn-sm"><i class="fas fa-trash-alt"></i> Discard</button>';
                                        echo '<input type="submit" name="discard" style="display:none;">';
                                        echo '</form>';
                                        echo '</div>';
                                    }

                                    if (hasPermission('Reset Course', $_SESSION['permissions'])) {
                                        // Reset button
                                        echo '<div class="col-6">';
                                        echo '<form id="resetForm" class="d-inline-block" method="post" action="">';
                                        echo '<input type="hidden" name="course_id" value="' . $course_id . '">';
                                        echo '<input type="hidden" name="user_id" value="' . $userId . '">';
                                        echo '<button type="button" onclick="confirmReset(\'resetForm\')" class="btn btn-warning text-nowrap px-3 ms-2 btn-sm"><i class="fas fa-sync-alt"></i> Reset</button>';
                                        echo '<input type="submit" name="reset" style="display:none;">';
                                        echo '</form>';
                                        echo '</div>';
                                    }
                                    echo '<script>
                                        function confirmDiscard(formId) {
                                            var form = document.getElementById(formId);
                                            Swal.fire({
                                                title: "Are you sure?",
                                                text: "This will unassign the course and You won\'t be able to revert this!",
                                                icon: "warning",
                                                showCancelButton: true,
                                                confirmButtonColor: "#d33",
                                                cancelButtonColor: "#3085d6",
                                                confirmButtonText: "Yes, discard it!"
                                            }).then((result) => {
                                                if (result.isConfirmed) {
                                            
                                                    form.querySelector(\'[name="discard"]\').click();
                                                }
                                            });
                                        }
                                        function confirmReset(formId) {
                                            var form = document.getElementById(formId);
                                            Swal.fire({
                                                title: "Are you sure?",
                                                text: "This will reset the course and you could not revert this action!",
                                                icon: "info",
                                                showCancelButton: true,
                                                confirmButtonColor: "#3085d6",
                                                cancelButtonColor: "#d33",
                                                confirmButtonText: "Yes, reset it!"
                                            }).then((result) => {
                                                if (result.isConfirmed) {
                                                
                                                    form.querySelector(\'[name="reset"]\').click();
                                                }
                                            });
                                        }
                                    </script>';

                                    echo '</div>'; // End of buttons container
                                    echo '</div>'; // End of course container
                                }
                            } else {
                                echo '<p>No courses enrolled yet.</p>';
                            }
                            if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                                if (isset($_POST['discard'])) {
                                    $courseIdToUnassign = $_POST['course_id'];
                                    $discarderUserId = $_SESSION['user_tab_id'];
                                    mysqli_query($conn, 'SET foreign_key_checks = 0');
                                    // check course in assigned courses and delete
                                    $deleteAssignmentQuery = "DELETE FROM assigned_courses WHERE user_tab_id = $userId AND course_id = $courseIdToUnassign";
                                    $deleteAssignmentResult = mysqli_query($conn, $deleteAssignmentQuery);
                                    // Check the course in the completed_courses table
                                    $checkCompletedCourseQuery = "SELECT * FROM completed_courses WHERE user_tab_id = $userId AND course_id = $courseIdToUnassign";
                                    $result = mysqli_query($conn, $checkCompletedCourseQuery);
                                    if ($result->num_rows > 0) {
                                        $status_before_discard = 'completed';
                                    } else {
                                        $status_before_discard = 'incomplete';
                                    }
                                    // Delete completed lessons
                                    $deleteCompletedLessonsQuery = "DELETE FROM lesson_completion WHERE user_tab_id = $userId AND lesson_id IN (SELECT lesson_id FROM lessons WHERE unit_id IN (SELECT unit_id FROM units WHERE course_id = $courseIdToUnassign))";
                                    $deleteCompletedLessonsResult = mysqli_query($conn, $deleteCompletedLessonsQuery);
                                    // Delete completed units
                                    $deleteCompletedUnitsQuery = "DELETE FROM completed_units WHERE user_tab_id = $userId AND unit_id IN (SELECT unit_id FROM units WHERE course_id = $courseIdToUnassign)";
                                    $deleteCompletedUnitsResult = mysqli_query($conn, $deleteCompletedUnitsQuery);
                                    // Delete completed courses
                                    $deleteCompletedCourseQuery = "DELETE FROM completed_courses WHERE user_tab_id = $userId AND course_id = $courseIdToUnassign";
                                    $deleteCompletedCourseResult = mysqli_query($conn, $deleteCompletedCourseQuery);
                                    if ($deleteCompletedLessonsResult && $deleteCompletedUnitsResult && $deleteCompletedCourseResult && $deleteAssignmentResult) {
                                        // Inserting a record into the discarded_courses table
                                        $insertDiscardRecordQuery = "INSERT INTO discarded_courses (user_tab_id, course_id, status_before_discard, discarded_by) VALUES ($userId, $courseIdToUnassign, '$status_before_discard', $discarderUserId)";
                                        $insertDiscardRecordResult = mysqli_query($conn, $insertDiscardRecordQuery);
                                        mysqli_query($conn, 'SET foreign_key_checks = 1');
                                        if ($insertDiscardRecordResult) {
                                            echo '<div class="alert fw-bold alert-success" role="alert">
                                            Course Unassigned !
                                          </div>';
                                            echo "<script>
                                          function goBack() {
                                              window.history.back();
                                          }
                                          goBack();
                                                                                  
                      </script>";
                                        } else {
                                            echo '<div class="alert alert-danger" role="alert">
                            Error inserting discard record.
                          </div>';
                                        }
                                    } else {
                                        echo '<div class="alert alert-danger" role="alert">
                        Error deleting related completions.
                      </div>';
                                    }
                                } elseif (isset($_POST['reset'])) {
                                    $courseIdToReset = $_POST['course_id'];
                                    $userId = $_POST['user_id'];

                                    mysqli_query($conn, 'SET foreign_key_checks = 0');

                                    // 1. Check the course in the completed_courses table
                                    $checkCompletedCourseQuery = "SELECT * FROM completed_courses WHERE user_tab_id = $userId AND course_id = $courseIdToReset";
                                    $result = mysqli_query($conn, $checkCompletedCourseQuery);

                                    if (!$result) {
                                        die("Query 1 failed: " . mysqli_error($conn));
                                    }

                                    if ($result->num_rows > 0) {
                                        $status_before_reset = 'completed';
                                    } else {
                                        $status_before_reset = 'incomplete';
                                    }

                                    // 2. Check and delete completed lessons from lesson_completion table
                                    $deleteCompletedLessonsQuery = "DELETE FROM lesson_completion WHERE user_tab_id = $userId AND lesson_id IN (SELECT lesson_id FROM lessons WHERE unit_id IN (SELECT unit_id FROM units WHERE course_id = $courseIdToReset))";
                                    $result = mysqli_query($conn, $deleteCompletedLessonsQuery);


                                    if (!$result) {
                                        die("Query 2 failed: " . mysqli_error($conn));
                                    }

                                    // 3. Check and delete completed units from completed_units table
                                    $deleteCompletedUnitsQuery = "DELETE FROM completed_units WHERE user_tab_id = $userId AND unit_id IN (SELECT unit_id FROM units WHERE course_id = $courseIdToReset)";
                                    $result = mysqli_query($conn, $deleteCompletedUnitsQuery);


                                    if (!$result) {
                                        die("Query 3 failed: " . mysqli_error($conn));
                                    }

                                    // 4. Send the record to the restart_courses table
                                    $resetBy = $_SESSION['user_tab_id'];
                                    $resetDate = date('Y-m-d');
                                    $insertRestartCourseQuery = "INSERT INTO restart_courses (user_tab_id, course_id, reset_by, status_before_reset, reset_date) VALUES ($userId, $courseIdToReset, '{$_SESSION['user_tab_id']}', '$status_before_reset', '$resetDate')";
                                    $result = mysqli_query($conn, $insertRestartCourseQuery);


                                    if (!$result) {
                                        die("Query 4 failed: " . mysqli_error($conn));
                                    }

                                    // 5. Delete the course for that $userId from the completed courses if available
                                    $deleteCompletedCourseQuery = "DELETE FROM completed_courses WHERE user_tab_id = $userId AND course_id = $courseIdToReset";
                                    $result = mysqli_query($conn, $deleteCompletedCourseQuery);


                                    if (!$result) {
                                        die("Query 5 failed: " . mysqli_error($conn));
                                    }

                                    mysqli_query($conn, 'SET foreign_key_checks = 1');

                                    $resetSuccess = $result;

                                    if ($resetSuccess) {
                                        echo '<div class="alert fw-bold alert-success" role="alert">
                        Completions Cleared !
                      </div>';
                                        echo "<script>
                                        function goBack() {
                                            window.history.back();
                                        }
                                    
                                        goBack();
                                                                                
                    </script>";


                                    } else {
                                        echo '<div class="alert alert-danger" role="alert">
                        Error clearing completions
                      </div>';
                                    }
                                }
                                exit;
                            }
                            ?>
                        </div>
                         
                        <div class="card-body">
                            <?php
                            function calculateUnitProgress($conn, $unitId, $userId, $language)
                            {
                                $sql = "SELECT COUNT(*) AS completed_lessons
                            FROM lesson_completion lc
                            INNER JOIN lessons l ON lc.lesson_id = l.lesson_id
                            WHERE l.unit_id = ? AND lc.user_tab_id = ? AND (lc.completion_status = 'completed' OR lc.completion_status = 'passed')";
                                $stmt = $conn->prepare($sql);
                                $stmt->bind_param("ii", $unitId, $userId);
                                $stmt->execute();
                                $result = $stmt->get_result();

                                if ($result->num_rows > 0) {
                                    $row = $result->fetch_assoc();
                                    $completedLessons = $row['completed_lessons'];
                                } else {
                                    $completedLessons = 0;
                                }
                                // total number of lessons in the unit
                                $sql = "SELECT COUNT(*) AS total_lessons
                            FROM lessons
                            WHERE unit_id = ? AND unit_language= ?";
                                $stmt = $conn->prepare($sql);
                                $stmt->bind_param("is", $unitId, $language);
                                $stmt->execute();
                                $result = $stmt->get_result();
                                if ($result->num_rows > 0) {
                                    $row = $result->fetch_assoc();
                                    $totalLessons = $row['total_lessons'];
                                } else {
                                    $totalLessons = 0;
                                }
                                if ($totalLessons > 0) {
                                    $progress = ($completedLessons / $totalLessons) * 100;
                                } else {
                                    $progress = 0;
                                }
                                return $progress;
                            }
                            // Fetching assigned courses for the user
                            $assignedCoursesQuery = "SELECT DISTINCT courses.course_id, courses.course_name FROM assigned_courses 
INNER JOIN courses ON assigned_courses.course_id = courses.course_id 
WHERE assigned_courses.user_tab_id = ?";
                            $assignedCoursesStmt = $conn->prepare($assignedCoursesQuery);
                            $assignedCoursesStmt->bind_param("i", $userId);
                            $assignedCoursesStmt->execute();
                            $assignedCoursesResult = $assignedCoursesStmt->get_result();
                            while ($assignedCourseRow = $assignedCoursesResult->fetch_assoc()) {
                                $course_id = $assignedCourseRow['course_id'];
                                $course_name = $assignedCourseRow['course_name'];

                                echo '<h6 class="mt-3 mb-5 bg-secondary p-2 text-center border border-2 fw-bold fs-5 fw-bold text-white align-items-center mb-3"> ' . htmlspecialchars($course_name) . '
</h6>';
                                // Fetching units in the course
                                $sql = "SELECT * FROM units WHERE course_id = ?";
                                $stmt = $conn->prepare($sql);
                                $stmt->bind_param("i", $course_id);
                                $stmt->execute();
                                $result = $stmt->get_result();
                                $number = 0;
                                $stmt->data_seek(0); // Reset the result set pointer
                                while ($row = $result->fetch_assoc()) {
                                    $number++;
                                    $unitId = $row['unit_id'];
                                    $unitProgress = calculateUnitProgress($conn, $unitId, $userId, $user['language']);
                                    ?>
<div class="d-flex justify-content-between">
        <strong>
            <?php echo $row['unit_name'];
            if ($role == 'super-admin') {
                echo " | Unit ID : ( " . $unitId . " )";
            }
            ?>
        </strong>
        <?php 
        if($_SESSION['user_tab_id']==1 || $_SESSION['user_tab_id']==73)
        if ($unitProgress >= 100) { ?>
            <!--<button class="btn btn-lg text-end text-success markComplete" data-unit-id="<?php echo $unitId; ?>">-->
            <!--    <i class="fas fa-check-circle"></i>-->
            <!--</button>-->
        <?php } else { ?>
            <!--<button class="btn btn-lg text-end text-secondary markComplete" data-unit-id="<?php echo $unitId; ?>">-->
                <!--<i class="fas fa-check-circle"></i>-->
            <!--</button>-->
        <?php } ?>
    </div>


                                    </strong>
                                    
                                    <div style="height: 10px;" class="progress mb-3">
                                        <div class="progress-bar bg-success unit-progress-bar"
                                            data-unit-id="<?php echo $unitId; ?>" role="progressbar"
                                            style="width: <?php echo $unitProgress; ?>%"
                                            aria-valuenow="<?php echo $unitProgress; ?>" aria-valuemin="0" aria-valuemax="100">
                                        </div>


                                    </div>
                                    
                                    <br>
                                    <hr>
                                    <br>
                                <?php } ?>
                            <?php } ?>
                        </div>
                       
                      
                    </div>
                </div>

                <div class="col-12 col-md-6">
                    
                    
  
                    
                      <div class="card mb-3">
                        <div class="card-head web-color py-3 text-white text-center">
                            <h4>
                                <?php echo $user['name'];
                                if ($role == 'super-admin') {
                                    echo " | Record ID : (" . $user['tab_id'] . ")";
                                } ?>

                            </h4>
                        </div>
                        <div class="card-body">
                            <div class="text-center">
                                  <img class="rounded-circle border border-3 img-fluid me-1"
     style="width: 150px; object-fit: cover;"
     alt="Profile Photo"
     src="<?php echo !empty($user['profile_photo']) ? 'assets/profile_photos/' . $user['profile_photo'] : 'https://bootdey.com/img/Content/avatar/avatar7.png'; ?>"
     alt="">

                                <p class="text-secondary mb-1" style="text-transform: uppercase;">
                                    <?php echo $user['role']; ?>
                                </p>
                                <p class="text-secondary mb-1" style="text-transform: uppercase;">
                                    <?php echo $user['registration_number']; ?>
                                </p>
                                <p class="text font-size-sm">
                                    <?php echo $user['email']; ?>
                                </p>
                                <!-- <button class="btn btn-outline-primary">Message</button> -->
                            </div>
                             <div class="text-center">
      <button class="btn text-white btn-sm resp-text btn-custom theory-attendance-btn" data-registration-number="<?php echo $user['registration_number']; ?>">
    <i class="bi bi-check-circle"></i> <!-- Bootstrap Icon -->
    ERP Theory Attendance
</button>
<p style="font-size:13px;" class="text-secondary mt-2">click to check the lecture update status sent to erp for this learner</p>
    </div>
                        </div>
                    </div>
                    <div class="container table-responsive card-body">
                        <table style="font-size:12px;" class="table text-secondary hidden   fw-bold table-bordered">
                            <thead>
                                <tr>
                                    <th>Registration</th>
                                    <th>Name</th>
                                    <th>LP No</th>
                                    <th>Category</th>
                                    <th>Lecture</th>
                                    <th>Success</th>
                                    <th>ERP Push</th>
                                    <th>Class Date</th>
                                    <th>S.Time</th>
                                    <th>E.Time</th>
                                    <th>Topic</th>
                                </tr>
                            </thead>
                            <tbody id="results_body">
                                <!-- Results will be inserted here -->
                            </tbody>
                        </table>
                    </div>
                   <div class="card mb-3">
    <div class="card-head web-color text-white">
        <h2 class="text-center fs-4 my-3">Achievements</h2>
    </div>
    <?php
    // Querying the completed courses for the current user
    $completedCoursesQuery = "SELECT c.course_name, cc.certificate_path
        FROM completed_courses cc
        INNER JOIN courses c ON cc.course_id = c.course_id
        WHERE cc.user_tab_id = ?";
    $stmt = $conn->prepare($completedCoursesQuery);
    $stmt->bind_param("i", $userId);
    $stmt->execute();
    $completedCoursesResult = $stmt->get_result();

    $hasAchievements = false; // Flag to check if there are any achievements with certificate paths

    while ($row = $completedCoursesResult->fetch_assoc()) {
        if (!empty($row['certificate_path'])) {
            $hasAchievements = true;
            $course_name = htmlspecialchars($row['course_name']);
            $certificate_path = $row['certificate_path'];
            ?>
            <div class="card-body">
                <a href="<?php echo $certificate_path; ?>" target="_blank" class="text-decoration-none web-color-text fw-bold">
                    <div class="list-group-item web-color-text fs-6 mb-3 d-flex align-items-center justify-content-center text-primary">
                        <i class="fas fa-award fs-4 me-2"></i>
                        Certificate of <?php echo $course_name; ?>
                    </div>
                </a>
                <div class="d-flex justify-content-center">
                    <a href="../<?php echo $row['certificate_path']; ?>" class="btn btn-view" target="_blank">
                        <i class="far fa-eye"></i> View
                    </a>
                    <a href="reports/all_reports/convert_to_pdf.php?img=<?php echo '../../' . urlencode($certificate_path); ?>" class="btn btn-download" target="_blank">
                        <i class="fas fa-download"></i> Download PDF
                    </a>
                </div>
                <hr>
            </div>
            <?php
        }
    }

    if (!$hasAchievements) {
        echo '<i class="fas fa-thumbs-down text-danger text-center fs-1 mt-5"></i><br><li class="list-group-item fs-4 mb-5 text-center">
        No Achievements Yet...
    </li>';
    }
    ?>
</div>

                    

                    
                </div>
            </div>
        </div>
    </div>
    <script src="assets/js/update_user.js"></script>
    <script>
$(document).ready(function () {
    $('.markComplete').click(function () {
       
        var unit_id = $(this).data('unit-id');
        var lesson_id = $(this).data('unit-id'); 
        console.log(unit_id);

        var learner_id = "<?php echo $user['tab_id']; ?>";

        $.ajax({
            type: 'POST',
            url: 'users/complete_unit_admin.php',
            data: { unit_id: unit_id, learner_id: learner_id },
            success: function (response) {
             
                handleSuccess(response, unit_id, lesson_id);
            },
            error: function (error) {
            
                handleError(error);
            }
        });
    });

    function handleSuccess(response, unitId, lessonId) {
        Swal.fire({
            title: 'Success!',
            text: response,
            icon: 'success',
            showConfirmButton: false,
            timer: 1000
        }).then((result) => {
            console.log(unitId);

           document.querySelector('.unit-progress-bar[data-unit-id="' + unitId + '"]').setAttribute('aria-valuenow', '100');
            document.querySelector('.unit-progress-bar[data-unit-id="' + unitId + '"]').style.width = '100%';

       
            document.querySelectorAll('.lesson-progress-bar[data-lesson-id="' + lessonId + '"]').forEach(function (lessonProgressBar) {
                lessonProgressBar.setAttribute('aria-valuenow', '100');
                lessonProgressBar.style.width = '100%';
            });
            var unitButton = $('.markComplete[data-unit-id="' + unitId + '"]');
        unitButton.removeClass('text-secondary').addClass('text-success');
        });
    }

    function handleError(error) {
        Swal.fire({
            title: 'Error!',
            text: 'An error occurred. Please try again.',
            icon: 'error',
            confirmButtonText: 'OK'
        });
        console.error(error);
    }
});
        // Clear history
        window.addEventListener('beforeunload', function () {
            history.pushState(null, null, document.URL);
        });
// theory attendance fetching ..............................................................
$('.theory-attendance-btn').on('click', function() {
    var registrationNumber = $(this).data('registration-number');

    $.ajax({
        url: 'reports/theory_attendance_server.php',
        type: 'GET',
        data: { search: registrationNumber },
        success: function(response) {
            console.log(response); // Debug response
            var data = JSON.parse(response);

            // Update table body with new data
            $('#results_body').html(data.data);

            // Show the table if it was hidden
            $('.table').removeClass('hidden');
        },
        error: function(xhr, status, error) {
            console.error('AJAX Error: ' + status + ' ' + error);
        }
    });
});




    </script>
    <?php include("../includes/footer.php") ?>
</body>