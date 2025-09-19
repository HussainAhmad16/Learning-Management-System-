<?php
// error_reporting(E_ALL);
// ini_set('display_errors', 1);
session_start();
include_once("../includes/head.php");
// include_once("../includes/disable_cache.php");
include_once("../includes/authentication.php");

?>
<link rel="stylesheet" href="assets/css/units.css">
<style>
    .cert:hover {
        color: #4477CE !important;
    }

    .unit-anchors:hover {
        text-decoration: underline !important;
    }
</style>
</head>
<?php
if (isset($_GET['course_id'])) {
    $course_id = $_GET['course_id'];
    $language = $_GET['language'];
} else {

    echo "Course ID or Language not specified.";
    exit;
}

// Fetching course name from the Courses table to show in the card header below
$course_name_sql = "SELECT course_name FROM courses WHERE course_id = ?";
$course_name_stmt = $conn->prepare($course_name_sql);
$course_name_stmt->bind_param("i", $course_id);
$course_name_stmt->execute();
$course_name_result = $course_name_stmt->get_result();

if ($course_name_result->num_rows > 0) {
    $course_name_row = $course_name_result->fetch_assoc();
    $course_name = $course_name_row['course_name'];
} else {

    echo "Course not found.";
    exit;
}
// .....................

// Fetching units in course

$sql = "SELECT * FROM units WHERE course_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $course_id);
$stmt->execute();
$result = $stmt->get_result();




//unit progress
include('../includes/functions/unit_progress.php');
// ...........................
?>
<html>

<body>
    <?php include_once("../includes/navbar.php"); ?>

    
        <div class="px-0 px-md-5 pb-5 px-lg-5 px-xl-5 mx-0 container-fluid resp-margin-top" >

            <?php

            // back according to role from the units page 
            
            $role = $_SESSION['role'];

            if ($role === 'admin' || $role === 'co-admin' || $role === 'super-admin') {
                if ($_SESSION['source'] === 'course_card') {
                    $_SESSION['back_to'] = 'courses/courses';
                } elseif ($_SESSION['source'] === 'edit_course') {
                    $_SESSION['back_to'] = 'courses/edit/' . $course_id . '/' . $_SESSION['selected_language'];

                }
            } elseif ($role === 'learner') {
                $_SESSION['back_to'] = 'home';

            } elseif ($role === 'enroller') {
                $_SESSION['back_to'] = 'courses/courses';
            }

            ?>


            <!-- ------------------------------------------------------------ -->
           <br>
            <div class="">
                <div class="card">
                    <div class="card-header web-color d-flex justify-content-between align-items-center text-white">
                        <div class="d-flex align-items-center">
                            <span class="resp-text-head fw-bold">
                                <?php echo $course_name; ?> - Units
                                </h1>
                            </span>
                        </div>
                        <?php if (hasPermission('Add Unit', $_SESSION['permissions'])) { ?>
                            <a href="courses/add_unit/<?php echo $course_id; ?>" class="add-course-link fs-6">
                                <i class="fas fa-plus-circle me-2"></i>Add Unit
                            </a>

                        <?php }
                        $_SESSION['source'] = 'course_card'; ?>
                    </div>
                    <div class="card-body pb-5 table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th class="text-dark resp-text text-nowrap"> <i class="fa-solid fa-list me-2"></i> Unit Name
                                    </th>
                                    <th class="text-dark resp-text text-nowrap"><i class="fa-solid fa-book me-2"></i>Lessons</th>
                                    <?php if ($role === 'learner') { ?>
                                        <th class="text-dark resp-text text-nowrap"><i class="fas fa-chart-bar me-2"></i>Progress</th>
                                    <?php } ?>
                                    <?php if (hasPermission('Add Lesson', $_SESSION['permissions']) || hasPermission('Delete Unit', $_SESSION['permissions'])) { ?>
                                        <th class="resp-text">Actions</th>
                                    <?php } ?>
                                </tr>

                            </thead>

                            <tbody>
                                <!-- sending unit completion status  -->
                                <?php
                                $number = 0;
                                $allUnitsCompleted = true;
                                $redirect = false;

                                while ($row = $result->fetch_assoc()) {
                                    $number++;
                                    $unitId = $row['unit_id'];
                                    $unitProgress = calculateUnitProgress($conn, $unitId, $_SESSION['user_tab_id']);

                                    if ($unitProgress < 100) {
                                        $allUnitsCompleted = false;
                                    }


                                    if ($unitProgress >= 100) {
                                        $checkSql = "SELECT * FROM completed_units WHERE user_tab_id = ? AND unit_id = ?";
                                        $checkStmt = $conn->prepare($checkSql);
                                        $checkStmt->bind_param("ii", $_SESSION['user_tab_id'], $unitId);
                                        $checkStmt->execute();
                                        $checkResult = $checkStmt->get_result();

                                        if ($checkResult->num_rows == 0) {

                                            $completionStatus = 'completed';
                                            $userId = $_SESSION['user_tab_id'];

                                            $insertSql = "INSERT INTO completed_units (user_tab_id, unit_id, completion_status, created_at)
                                            VALUES (?, ?, ?, NOW())";
                                            $insertStmt = $conn->prepare($insertSql);
                                            $insertStmt->bind_param("iis", $userId, $unitId, $completionStatus);

                                          $insertStmt->execute();
                                        }
                                        if (!isset($_SESSION['redirected_to_home'])) {
                                            $redirect = true;
                                            $_SESSION['redirected_to_home'] = true;
                                        }
                                    }
                                    ?>
                                    <tr id="unit_<?php echo $unitId; ?>">
                                        <td class="text-secondary fs-7 text-nowrap fw-bold">
                                            <?php
                                            if ($unitProgress < 100) {
                                                echo "<span class=' resp-text me-3'>" . $number . ".</span><a class='text-decoration-none resp-text unit-anchors text-secondary' href='courses/unit_content/{$row['unit_id']}/{$course_id}/" . urlencode($row['unit_name']) . "/{$language}' class='text-decoration-none resp-text'>" . $row['unit_name'] . "</a>";
                                            } else {
                                                echo "<span class='me-3 resp-text text-success'>" . $number . ".</span><a class='text-decoration-none unit-anchors resp-text text-success' href='courses/unit_content/{$row['unit_id']}/{$course_id}/" . urlencode($row['unit_name']) . "/{$language}' class='text-decoration-none resp-text'>" . $row['unit_name'] . "</a>";
                                            }
                                            ?>
                                        </td>
                                        <td>
                                            <a class="text-decoration-none resp-text text-center text-nowrap"
                                                href="courses/unit_content/<?php echo "{$row['unit_id']}/{$course_id}/" . urlencode($row['unit_name']) . "/{$language}"; ?>">
                                                <i class="fa-regular fa-eye me-2"></i>View Content
                                            </a>
                                        </td>

                                        <?php if ($role != 'learner') { ?>
                                            <td class='text-nowrap'>
                                                <?php if (hasPermission('Add Lesson', $_SESSION['permissions'])) { ?>
                                                    <a class="text-decoration-none"
                                                        href="courses/add_lesson/<?php echo $course_id; ?>/<?php echo $row['unit_id']; ?>/<?php echo $language; ?>">
                                                        <i class="fas fa-plus-circle"></i> Add Lesson
                                                    </a>
                                                <?php } ?>

                                                <?php if (hasPermission('Delete Unit', $_SESSION['permissions'])) { ?>
                                                    <button class="btn text-danger fs-6  btn-sm delete-button"
                                                        onclick="deleteUnit(<?php echo $unitId; ?>)">
                                                        <i class="fas fa-trash"></i> Delete Unit
                                                    </button>
                                                <?php } ?>
                                            </td>
                                        <?php } ?>
                                        <?php if ($_SESSION['role'] == 'learner'): ?>
                                            <td>
                                                <?php
                                                $percentage = round($unitProgress, 2);
                                                // Defining color based on percentage
                                                $colorClass = '';
                                                $textColorClass = '';

                                                if ($percentage <= 25) {
                                                    $colorClass = 'bg-danger';
                                                    $textColorClass = 'text-white';
                                                } elseif ($percentage <= 50) {
                                                    $colorClass = 'bg-warning';
                                                    $textColorClass = 'text-dark';
                                                } elseif ($percentage <= 75) {
                                                    $colorClass = 'bg-info';
                                                    $textColorClass = 'text-white';
                                                } else {
                                                    $colorClass = 'bg-success';
                                                    $textColorClass = 'text-white';
                                                }

                                                echo '<div class="progress">';
                                                echo '<div class="progress-bar resp-text progress-bar-striped progress-bar-animated ' . $colorClass . '" role="progressbar"';
                                                echo 'style="width: ' . $percentage . '%;"';
                                                echo 'aria-valuenow="' . $percentage . '"';
                                                echo 'aria-valuemin="0" aria-valuemax="100">';
                                                echo '<span class="' . $textColorClass . '">' . ($percentage > 100 ? '100' : $percentage) . '%</span>';

                                                echo '</div>';
                                                echo '</div>';
                                                ?>
                                            </td>
                                        <?php endif; ?>
                                    </tr>
                                    <?php
                                }

                                if ($allUnitsCompleted && $redirect) {
                                    echo '<script>window.location.href = "home?returnPage=' . urlencode($_SERVER['REQUEST_URI']) . '";</script>';
                                    exit;
                                }
                                ?>
                                <!-- Redirect to home if all units are completed because on home page we are sending record of course completion to db -->
                                <?php
                                if ($allUnitsCompleted) {
                                    if (!isset($_SESSION['redirected_to_home'])) {
                                        echo '<script>window.location.href = "home?returnPage=' . urlencode($_SERVER['REQUEST_URI']) . '";</script>';
                                        $_SESSION['redirected_to_home'] = true;
                                        exit;
                                    }
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    
    <script>



        function deleteUnit(unitId) {
            Swal.fire({
                title: 'Are you sure?',
                text: 'You will not be able to recover this unit!',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Yes, delete it!'
            }).then((result) => {
                if (result.isConfirmed) {
                    // Send AJAX request to delete the unit
                    $.ajax({
                        type: 'POST',
                        url: 'courses/delete_unit.php',
                        data: { unit_id: unitId },
                        success: function (response) {
                            if (response.trim() === 'success') {
                                // Remove the deleted unit from the table
                                $('#unit_' + unitId).remove();
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Deleted!',
                                    text: 'The unit has been deleted successfully.',
                                });
                            } else {
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Oops...',
                                    text: 'Error: ' + response,
                                });
                            }
                        },
                        error: function (jqXHR, textStatus, errorThrown) {
                            Swal.fire({
                                icon: 'error',
                                title: 'Oops...',
                                text: 'Error: ' + errorThrown,
                            });
                        }
                    });
                }
            });
        }

    </script>
    <?php include('../includes/footer.php'); ?>
</body>

</html>