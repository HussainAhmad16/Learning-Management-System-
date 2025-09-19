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

    <div id="content">
        <div class="container-fluid" style="margin-top: 100px;">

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
            <center>
                <hr style="width: 88%;">
            </center>
            <div class="container">
                <div class="card">
                    <div class="card-header web-color d-flex justify-content-between align-items-center text-white">
                        <div class="d-flex align-items-center">
                            <span class="fs-5 fw-bold">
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
                                    <th class="text-dark text-nowrap"> <i class="fa-solid fa-list me-4"></i> Unit Name
                                    </th>
                                    <th class="text-dark text-nowrap"><i class="fa-solid fa-book me-4"></i> Lessons</th>
                                    <?php if ($role === 'learner') { ?>
                                        <th class="text-dark"> <i class="fas fa-chart-bar me-2"></i> Progress</th>
                                    <?php } ?>
                                    <?php if (hasPermission('Add Lesson', $_SESSION['permissions']) || hasPermission('Delete Unit', $_SESSION['permissions'])) { ?>
                                        <th>Actions</th>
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

                                            if ($insertStmt->execute()) {
                                                // Completion record inserted successfully
                                                // echo '<script>alert("Unit completion recorded successfully!");</script>';                             
                                                $regNo = $_SESSION['registration_number'];
                                                $api_url = 'https://portal.ddcibih.app/portal/api/theoryAttendance';
                                                $prefixToBranch = [
                                                    "DP" => "DIP Main",
                                                    "YDP" => "DIP Main",
                                                    "I" => "Qusais",
                                                    "YI" => "Qusais",
                                                    "B" => "Barsha",
                                                    "YB" => "Barsha",
                                                    "Y" => "Head Office",
                                                    "YMD" => "Head Office",
                                                    "M" => "Head Office",
                                                    "YE" => "Al Khail",
                                                    "E" => "Al Khail",
                                                    "T" => "Barsha",
                                                    "U" => "Qusais",
                                                    "YQ" => "Qusais",
                                                    "Q" => "Qusais",
                                                    "YSL" => "Al Khail"
                                                ];

                                                // Extract the prefix (if any) until the first digit
                                                $matches = [];
                                                preg_match('/^[A-Za-z]{1,3}/', $regNo, $matches);
                                                $prefix = strtoupper($matches[0] ?? '');

                                                // Check for empty prefix and assign Head Office
                                                $_SESSION['branch'] = ($prefix !== '' ? $prefixToBranch[$prefix] : "Head Office") ?? "";

$currentUnitName = $row['unit_name'];

// Extracting the lecture number using regular expression
if (preg_match('/^Lecture (\d+)/', $currentUnitName, $matches)) {
    // Extracted lecture number
    $lectureNumber = $matches[1];

    // Creating a new name in the format 'Lesson' + number for the erp acceptance
    $newUnitName = 'Lesson'.$lectureNumber;
} else {
//  echo "<div class='alert alert-danger' role='alert'>
//                 Lesson name did not match the ERP name. The lecture might be updated without a name. Inform IT.
//               </div>";
}

// Now $newUnitName contains the updated unit name
// echo $newUnitName;
$sql = "SELECT * FROM lecture_updated_erp WHERE user_tab_id = ? AND lecture = ?";


$stmt = $conn->prepare($sql);
$stmt->bind_param("is", $userId,$newUnitName);
$stmt->execute();
$result = $stmt->get_result();
//check for the same lecture charged or not if not charged then run the below code
if ($result->num_rows == 0) {
    // if unit name is changed to Lesson according to ERP then run below code
if(strpos($newUnitName, "Lesson") !== false) {
     echo "<script>
     Swal.fire({
        html: `
            <div class='container-fluid'>
                <i class='fas fs-3 fw-bold fw-bold fa-spinner fa-spin me-2 mt-3'></i>
                <span>Lecture Charging is Processing. Please wait...</span>
                <button id='closeButton' class='btn btn-sm btn-secondary'>Close</button>
            </div>
        `,
        allowOutsideClick: false,
        showConfirmButton: false
    });
    
    document.getElementById('closeButton').addEventListener('click', () => {
        Swal.close(); // Close the Swal modal when the button is clicked
    });
</script>";
       if ($lectureNumber == 1) {
        // check if lecture 1 is already charged in ERP or not
        $check_1st_lec_query = $conn->prepare("SELECT registration_number FROM 1st_lecture_erp WHERE registration_number = ?");
        $check_1st_lec_query->bind_param("s", $_SESSION['registration_number']);
        $check_1st_lec_query->execute();
        $result = $check_1st_lec_query->get_result();
    // if yes then charge in the LMS also
        if ($result->num_rows > 0) {
            // echo "<div class='alert alert-info' role='alert'>
            //         Lesson 1 already charged for the 1st lecture.
            //       </div>";
           
        
            // Attempt to insert into the database
            try {
                // SQL query to insert lecture charging track
                $track_charge_lec_sql = "INSERT INTO lecture_updated_erp (user_tab_id, lecture) VALUES (?, ?)";
        
                // Prepare the SQL statement
                $stmt = $conn->prepare($track_charge_lec_sql);
        
                // Bind the parameters
                $stmt->bind_param("is", $userId, $newUnitName);
        
                // Execute the statement
                $stmt->execute();
        
                // Insertion successful
                // echo "Completion Recorded successfully";
                echo "<script>window.location.reload();</script>";
            } catch (Exception $e) {
                // Handle exceptions
                echo "Error: " . $e->getMessage();
            }
        
            echo "<script>window.location.reload();</script>";
          
        }
        // if not then first charge in the ERP then in the LMS
        else{
     
 
                                                
$currentDateTime = date('Y-m-d H:i:s');
$startTime = date('H:i', strtotime('-1 hour', strtotime($currentDateTime)));

$endTime = date('H:i', strtotime($currentDateTime));

                                                $api_data = array(
                                                    'regNo' => $_SESSION['registration_number'],
                                                    'category' => $_SESSION['category'],
                                                    'empNo' => '1118',
                                                    'branch' => $_SESSION['branch'],
                                                    'classDate' => date('Y-m-d H:i:s'),
                                                    'startTime' => $startTime,
                                                    'endTime' => $endTime,
                                                    'equalToClasses' => 1,
                                                    'language' => 'English',
                                                    'classTopic' => $newUnitName,
                                                    'trainingType' => 'Online'
                                                );


                                                $headers = array(
                                                    'x-secret-key: gDKJGFhhggsdgfff',
                                                    'Content-Type: application/json' // Set Content-Type header for JSON
                                                );

                                                // Initialize cURL session
                                                $ch = curl_init($api_url);

                                                // Set cURL options
                                                curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($api_data));
                                                curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
                                                curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                                                curl_setopt($ch, CURLOPT_POST, true);

                                                // Execute cURL session
                                                $api_response = curl_exec($ch);

                                                // Check for cURL errors
                                                if (curl_errno($ch)) {
                                                    // Handle error gracefully
                                                    echo 'Curl error: ' . curl_error($ch);
                                                }

                                                // Close cURL session
                                                curl_close($ch);

                                                // Store API response in session
                                                 $_SESSION['api_response'] = $api_response;
                                            //  echo  "<h1>". $_SESSION['api_response'].$_SESSION['category']."</h1>";
                                         
                                              // Check if the API response contains "success:false", means if false is true in api
if (strpos($api_response, 'success":false') !== false) {
    // API failed, display API message
   
    echo '<script>
    Swal.fire({
        title: "Lecture Charging is taking longer than usual",
        text: "API Failed: ' . $api_response . ', Please log in again.",        
        icon: "warning",
        allowOutsideClick: false,
        showConfirmButton: true,
        confirmButtonText: "OK"
    }).then((result) => {
        // Perform logout functionality here if needed
        if (result.isConfirmed) {
            window.location.href = "auth/logout"; // Redirect to logout page
        }
    });
</script>';

} else {
    // Check if the API response contains "success:true"
    if (strpos($api_response, 'success":true') !== false) {
        // SQL query to insert lecture charging track
        $track_charge_lec_sql = "INSERT INTO lecture_updated_erp (user_tab_id, lecture) VALUES (?, ?)";

        // Prepare the SQL statement
        $stmt = $conn->prepare($track_charge_lec_sql);

        // Bind the parameters
        $stmt->bind_param("is", $userId, $newUnitName);

        // Execute the statement
        $stmt->execute();

        // Check for errors
        if ($stmt->error) {
            echo "Error: " . $stmt->error;
        } else {
            // Insertion successful
            // echo "Completion Recorded successfully";
            echo "<script>window.location.reload();</script>";
        }
    } else {
        // Handle other cases
        echo "Unexpected API response: " . $api_response;
    }
}

                                            
                                               

}

}
else{
//     if ($newUnitName === 'Lesson8' && $_SESSION['category'] == 'Manual - Light') {

//     echo 'Last Lecture will be charge after completing the Mock Practice';
//     }
//     elseif($newUnitName === 'Lesson9' && $_SESSION['category'] == 'Heavy Truck'){
//  echo 'Last Lecture will be charge after completing the Mock Practice';
//     }
//     elseif($newUnitName === 'Lesson5' && $_SESSION['category'] == 'Heavy Fork Lift' ){
//  echo 'Last Lecture will be charge after completing the Mock Practice';
//     }
//     elseif($newUnitName === 'Lesson8' && $_SESSION['category'] == 'Automatic - Light'){
//  echo 'Last Lecture will be charge after completing the Mock Practice';
//     }
//     elseif($newUnitName === 'Lesson8' && $_SESSION['category'] == 'Motor Cycle'){
//  echo 'Last Lecture will be charge after completing the Mock Practice';
//     }
//     elseif($newUnitName === 'Lesson8' && $_SESSION['category'] == 'Heavy Bus'){
//  echo 'Last Lecture will be charge after completing the Mock Practice';
//     }
    
$currentDateTime = date('Y-m-d H:i:s');
$startTime = date('H:i', strtotime('-1 hour', strtotime($currentDateTime)));

$endTime = date('H:i', strtotime($currentDateTime));

                                                $api_data = array(
                                                    'regNo' => $_SESSION['registration_number'],
                                                    'category' => $_SESSION['category'],
                                                    'empNo' => '1118',
                                                    'branch' => $_SESSION['branch'],
                                                    'classDate' => date('Y-m-d H:i:s'),
                                                    'startTime' => $startTime,
                                                    'endTime' => $endTime,
                                                    'equalToClasses' => 1,
                                                    'language' => 'English',
                                                    'classTopic' => $newUnitName,
                                                    'trainingType' => 'Online'
                                                );


                                                $headers = array(
                                                    'x-secret-key: gDKJGFhhggsdgfff',
                                                    'Content-Type: application/json' // Set Content-Type header for JSON
                                                );

                                                // Initialize cURL session
                                                $ch = curl_init($api_url);

                                                // Set cURL options
                                                curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($api_data));
                                                curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
                                                curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                                                curl_setopt($ch, CURLOPT_POST, true);

                                                // Execute cURL session
                                                $api_response = curl_exec($ch);

                                                // Check for cURL errors
                                                if (curl_errno($ch)) {
                                                    // Handle error gracefully
                                                    echo 'Curl error: ' . curl_error($ch);
                                                }

                                                // Close cURL session
                                                curl_close($ch);

                                                // Store API response in session
                                                 $_SESSION['api_response'] = $api_response;
                                         // Check if the API response contains "success:false"
if (strpos($api_response, 'success":false') !== false) {
    // API failed, display API message
    echo "API Failed: " . $api_response;
} else {
    // Check if the API response contains "success:true"
    if (strpos($api_response, 'success":true') !== false) {
        // SQL query to insert lecture charging track
        $track_charge_lec_sql = "INSERT INTO lecture_updated_erp (user_tab_id, lecture) VALUES (?, ?)";

        // Prepare the SQL statement
        $stmt = $conn->prepare($track_charge_lec_sql);

        // Bind the parameters
        $stmt->bind_param("is", $userId, $newUnitName);

        // Execute the statement
        $stmt->execute();

        // Check for errors
        if ($stmt->error) {
            echo "Error: " . $stmt->error;
        } else {
            // Insertion successful
            // echo "Completion Recorded successfully";
            echo "<script>window.location.reload();</script>";
        }
    } else {
        // Handle other cases
        echo "Unexpected API response: " . $api_response;
    }
}

                                        
                                             
    
}
    }
    
} 




                                            } else {

                                                echo '<script>alert("Error recording unit completion. Please try again later.");</script>';
                                            }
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
                                                echo "<span class='me-3'>" . $number . ".</span><a class='text-decoration-none unit-anchors text-secondary' href='courses/unit_content/{$row['unit_id']}/{$course_id}/" . urlencode($row['unit_name']) . "/{$language}' class='text-decoration-none'>" . $row['unit_name'] . "</a>";
                                            } else {
                                                echo "<span class='me-3 text-success'>" . $number . ".</span><a class='text-decoration-none unit-anchors text-success' href='courses/unit_content/{$row['unit_id']}/{$course_id}/" . urlencode($row['unit_name']) . "/{$language}' class='text-decoration-none'>" . $row['unit_name'] . "</a>";
                                            }
                                            ?>
                                        </td>
                                        <td>
                                            <a class="text-decoration-none text-center text-nowrap"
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
                                                echo '<div class="progress-bar progress-bar-striped progress-bar-animated ' . $colorClass . '" role="progressbar"';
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