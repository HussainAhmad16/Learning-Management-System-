<?php
// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);
session_start();
include_once("../includes/head.php"); ?>
<script>  if ( window.history.replaceState ) {
        window.history.replaceState( null, null, window.location.href);
    }
    </script>
</head>
<?php

function trigger_log_insert($user_id, $conn)
{
    $current_timestamp = date('Y-m-d H:i:s');
    $time = time() + 10;

   
    $check_query = "SELECT * FROM user_log_history WHERE user_tab_id = ?";
    $check_stmt = $conn->prepare($check_query);
    $check_stmt->bind_param("s", $user_id);
    $check_stmt->execute();
    $check_result = $check_stmt->get_result();

    if ($check_result->num_rows > 0) {
       
        $update_query = "UPDATE user_log_history SET login_time = ?, online_tracking_time = ? WHERE user_tab_id = ?";
        $update_stmt = $conn->prepare($update_query);
        $update_stmt->bind_param("sss", $current_timestamp, $time, $user_id);
        $update_stmt->execute();
    } else {
        
        $insert_query = "INSERT INTO user_log_history (user_tab_id, login_time, online_tracking_time) VALUES (?, ?, ?)";
        $insert_stmt = $conn->prepare($insert_query);
        $insert_stmt->bind_param("sss", $user_id, $current_timestamp, $time);
        $insert_stmt->execute();
    }
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
   echo '
<script>
    Swal.fire({
        html: `
            <div style="overflow: hidden; class="container-fluid d-flex align-items-center">
                <i class="fas fa-spinner fa-spin fs-2 fw-bold text-primary me-3"></i>
                <span class="fs-4 fw-semibold text-dark">Enrolling You In Course, please wait...</span>
            </div>
        `,
        allowOutsideClick: false,
        showConfirmButton: false,
        background: "#f8f9fa",  // Light background
        customClass: {
            popup: "border-0 shadow-lg rounded"
        },
    });
</script>';


            
   $reg_no = trim($_SESSION['reg_num_for_reg']);
    $newPassword = $_POST['newPassword'];
    $language = $_POST['language'];
    $error = "";


    $sql = "SELECT * FROM users WHERE registration_number = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $reg_no);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 0) {
        $error = "User not found.";
    } else {
         // Check if category exists
        $check_existing = "SELECT COUNT(*) FROM course_category_erp WHERE registration_number = ?";
        $checkStmt = $conn->prepare($check_existing);
        $checkStmt->bind_param("s", $reg_no);
        $checkStmt->execute();
        $checkStmt->bind_result($count);
        $checkStmt->fetch();
        $checkStmt->close();
        if ($count == 0) {
    // If the registration_number doesn't exist, proceed with the insertion
    $insert_user_cat = "INSERT INTO course_category_erp (registration_number, category) VALUES (?, ?)";
    $insertUserCatStmt = $conn->prepare($insert_user_cat);
    $insertUserCatStmt->bind_param("ss", $_SESSION['reg_num_for_reg'], $_SESSION['category']);
    $insertUserCatStmt->execute();
     if (!$insertUserCatStmt->execute()) {
            // If category insertion fails, show error and stop execution
            echo '<script>
                    Swal.fire({
                        icon: "error",
                         title: "Technical Error !",
                        text: "Failed to save the category. Please try again later.",
                    });
                  </script>';
            exit(); // Stop further execution
        }
} else {
    // Optionally, handle the case where the record already exists
    // For example, you could log a message or do nothing
    echo "Ignoring Category Tracking (Category For The Student Already Exist.....)";
}

// --------------------------end insertion of category
        
        $row = $result->fetch_assoc(); 

        
        $updateSql = "UPDATE users SET password = ?, language = ? WHERE registration_number = ?";
        $updateStmt = $conn->prepare($updateSql);
        $updateStmt->bind_param("sss", $newPassword, $language, $reg_no);

        if ($updateStmt->execute()) {
           
           
// inserting the course category of the user to use later in the auto updation of lectures
// because category is required same as erp while updating

// First, check if the registration_number already exists
$check_existing = "SELECT COUNT(*) FROM course_category_erp WHERE registration_number = ?";
$checkStmt = $conn->prepare($check_existing);
$checkStmt->bind_param("s", $_SESSION['reg_num_for_reg']);
$checkStmt->execute();
$checkStmt->bind_result($count);
$checkStmt->fetch();
$checkStmt->close();


           
            $_SESSION['loggedin'] = true;
            $_SESSION['name'] = $row['name'];
            $_SESSION['mob_num'] = $row['mob_num'];
            $_SESSION['user_tab_id'] = $row['tab_id'];
            $_SESSION['showLoginAlert'] = true;
            $_SESSION['role'] = $row['role'];
            $_SESSION['user_tab_language'] =$language ;








// mapping of session category names to database category names
$categoryMapping = array(
    'Manual - Light' => 'lmv',
    'Automatic - Light' => 'lmv',
    'Heavy Truck' => 'ht',
    'Heavy Bus' => 'hb',
    'Fork Lift' => 'fk',
    'Motor Cycle' => 'mc',
    'Heavy Forklift' => 'fk',
    'Light Bus' => 'lb'
);


$sessionCategory = $_SESSION['category'];
if (array_key_exists($sessionCategory, $categoryMapping)) {
   echo '
<script>
    Swal.fire({
        html: `
            <div style="overflow: hidden; class="container-fluid d-flex align-items-center">
                <i class="fas fa-spinner fa-spin fs-2 fw-bold text-primary me-3"></i>
                       <span class="fs-4 fw-semibold text-dark">Enrollment In Progress, please wait...</span>
            </div>
        `,
        allowOutsideClick: false,
        showConfirmButton: false,
        background: "#f8f9fa",  // Light background
        customClass: {
            popup: "border-0 shadow-lg rounded"
        },
    });
</script>';

    $databaseCategory = $categoryMapping[$sessionCategory];

    // array to store the database categories to assign
    $categoriesToAssign = array($databaseCategory);

    // Add "HPT" course to all categories except Forklift
    if ($databaseCategory !== 'fk') {
        $categoriesToAssign[] = 'hpt';
    }
    $registrationPlan = $_SESSION['registrationPlan'];


// if ($registrationPlan === 'Normal') {
//     // Enroll in lectures only
//     $courseCategoryToEnroll = $categoriesToAssign;
// } else {
//     // Check for the special cases of "hb" and "ht"
//     if (in_array($databaseCategory, ['hb', 'ht'])) {
//         // Assigning the shared test prep category 'hmv_test_prep'
//         $courseCategoryToEnroll = array($categoriesToAssign[0], 'hmv_test_prep');
//     } else {
//         // Enroll in both lectures and category-specific test prep
//         $courseCategoryToEnroll = array($categoriesToAssign[0], $categoriesToAssign[0] . '_test_prep');
//     }
// }
    
    
    
    
  
// Check for the special cases of "hb" and "ht"
if (in_array($databaseCategory, ['hb', 'ht'])) {
    // Assigning the shared test prep category 'hmv_test_prep'
    $lectureCategoryToEnroll = $categoriesToAssign[0];
    $testPrepCategoryToEnroll = 'hmv_test_prep';
} else {
    // Enroll in both lectures and category-specific test prep
    $lectureCategoryToEnroll = $categoriesToAssign[0];
    $testPrepCategoryToEnroll = $categoriesToAssign[0] . '_test_prep';
}

 function enrollUserInCategory($categoryToEnroll) {
        global $conn;

        // Querying the courses table to find all courses based on the database categories
        $sql = "SELECT * FROM courses WHERE course_category = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $categoryToEnroll);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            while ($course = $result->fetch_assoc()) {
                $user_tab_id = $_SESSION['user_tab_id'];
                $course_id = $course['course_id'];

                // Check if the user is already enrolled in the course
                $check_enrollment_sql = "SELECT * FROM assigned_courses WHERE user_tab_id = ? AND course_id = ?";
                $check_enrollment_stmt = $conn->prepare($check_enrollment_sql);
                $check_enrollment_stmt->bind_param("ss", $user_tab_id, $course_id);
                $check_enrollment_stmt->execute();
                $check_enrollment_result = $check_enrollment_stmt->get_result();

                if ($check_enrollment_result->num_rows == 0) {
                    $enroll_sql = "INSERT INTO assigned_courses (user_tab_id, course_id, created_at) VALUES (?, ?, NOW())";
                    $enroll_stmt = $conn->prepare($enroll_sql);
                    $enroll_stmt->bind_param("ss", $user_tab_id, $course_id);
                    $enroll_stmt->execute();

                    if ($enroll_stmt->affected_rows > 0) {
                        // User enrolled successfully
                        return true;
                    } else {
                        // Error in enrolling user
                        return false;
                    }
                }
            }
        }

        // No courses found for the specified category
        return false;
    
    
}

    // Enroll in the lecture category
    $lectureEnrolled = enrollUserInCategory($lectureCategoryToEnroll);
    
    // Enroll in the test prep category
    $testPrepEnrolled = enrollUserInCategory($testPrepCategoryToEnroll);

    // Additionally, enroll in HPT if it's included in categoriesToAssign
    if (in_array('hpt', $categoriesToAssign)) {
        $hptEnrolled = enrollUserInCategory('hpt');
    }



$lectureEnrolled = enrollUserInCategory($lectureCategoryToEnroll);
$testPrepEnrolled = enrollUserInCategory($testPrepCategoryToEnroll);

    $regNo= $_SESSION['reg_num_for_reg'] ;
  
    $api_url = 'https://portal.ddcibih.app/portal/api/theoryAttendance';

  $prefixToBranch = [
        "DP" => "DIP Main",
        "YDP" => "DIP Main",
        "YP" => "DIP Main",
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
        "N" => "Nakheel",
        "YSL" => "Al Khail",
        "YH" => "Qusais",
    ];

// Extract the prefix (if any) until the first digit
$matches = [];
preg_match('/^[A-Za-z]{1,3}/', $regNo, $matches);
$prefix = strtoupper($matches[0] ?? '');

// Check for empty prefix and assign Head Office
$_SESSION['branch'] = ($prefix !== '' ? $prefixToBranch[$prefix] : "Head Office") ?? "Unknown";

    

    $api_data = array(
        'regNo' => $reg_no,
        'category' => $_SESSION['category'],
        'empNo' => '1118',
        'branch' => $_SESSION['branch'], 
        'classDate' => date('Y-m-d H:i:s'), 
        'startTime' => '08:00',
        'endTime' => '09:00',
        'equalToClasses' => 1,
        'language' => 'English',
        'classTopic' => 'Lesson1',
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
    

   
    // Store API response in session
    // $_SESSION['api_response'] = $api_response;
    
    // Prepare the SQL query to insert into lecture_updated_erp
    $insert_sql = "INSERT INTO lecture_updated_erp (user_tab_id, lecture, api_response) 
                   VALUES ('{$_SESSION['user_tab_id']}', 'Lesson1', '{$api_response}')";
    
    // Execute the query
    if (mysqli_query($conn, $insert_sql)) {
        // Optional: Success message or further processing
        echo "Record inserted successfully into lecture_updated_erp.";
    } else {
        // Handle error for the second insert
        echo "Error in inserting into lecture_updated_erp: " . mysqli_error($conn);
    }

}


$smsText = "Dear {$_SESSION['name']},Below are your Credentials to Login to DDC-LMS\n
Username:{$_SESSION['reg_num_for_reg']}\n
Password:$newPassword\n
Click the link to start your learning: https://lmsddc.com";

$smsApiUrl = "https://smartsmsgateway.com/api/api_http.php";
$smsApiUrl .= "?username=ddcelearn";
$smsApiUrl .= "&password=XpjpQfV1MQ";
$smsApiUrl .= "&senderid=DDC";
$smsApiUrl .= "&to={$_SESSION['mob_num']}";
$smsApiUrl .= "&text=" . urlencode($smsText);
$smsApiUrl .= "&type=text";
$smsApiUrl .= "&datetime=" . urlencode(date("Y-m-d H:i:s"));

$curl = curl_init();
curl_setopt($curl, CURLOPT_URL, $smsApiUrl);
curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
$smsResponse = curl_exec($curl);
curl_close($curl);


            echo '<script>window.location = "home.php";</script>';
            exit(trigger_log_insert($row['tab_id'], $conn)); 
        } else {
          
            $error = "Password update failed, try again.";
        }
    }
}


?>


<html lang="en">
<style>
    .pass_show {
        position: relative
    }

    .pass_show .ptxt {
        position: absolute;
        top: 50%;
        right: 10px;
        z-index: 1;
        color: #f36c01;
        margin-top: -10px;
        cursor: pointer;
        transition: .3s ease all;
    }

    .pass_show .ptxt:hover {
        color: #333333;
    }
 

.text-smooth {
    transition: color 0.3s ease !important;
    color: #666 !important;
}

.text-smooth:hover {
    color: #000 !important;
}


.form-control::placeholder {
    color: #999;
    opacity: 1;
    transition: opacity 0.3s ease, color 0.3s ease;
}

.form-control:focus::placeholder {
    opacity: 0.6;
    color: #666;
}


.form-control:hover {

    box-shadow: 0 0 10px rgba(0, 123, 255, 0.3);
    
  
}

.form-control:focus {
    border-color: rgba(0, 123, 255, 0.5) !important;
    /* Blue border on focus */
    box-shadow: 0 0 10px rgba(0, 123, 255, 0.3);
 
}
</style>

<body>
    <?php include_once("../includes/navbar.php"); ?>
    <div style="margin-top: 100px;" class="container-fluid" id="wrapper">
        <div class="row p-3">

      
            <main class="col-md-9 ms-sm-auto col-lg-9 px-md-3 container-fluid" id="content_wrapper">
                <div class="m-0">
                    <div style="height: 100%;" class="card mb-4">
                        <div class="card-header  web-color text-white">
                            <div class="row align-items-center justify-content-center">
                                <div class="col text-lg-start text-md-start text-xl-start">
                                    <h2 style="color: #4477CE;" class=" fs-5 text-center  font-weight-bold text-white">Set Language and Password on first Login</h2>
                                </div>
                            </div>
                        </div>
                        <div class="card-body">
                          
                 <?php echo $_SESSION['branch']; ?>

                        
                            <div class="tab-content" id="profileSettingsTabContent">
                                <div class="tab-pane fade show active" id="changePassword" role="tabpanel" aria-labelledby="changePassword-tab">
                                    <div class="mt-5 container">
                                        <div class="row">
                                            <div class="col-sm-4">
                                            <form method="post" id="changePasswordForm">
    <div class="form-group mb-2 pass_show">
        <input type="password" class="form-control" id="newPassword" name="newPassword" placeholder="Set Password">
        <div id="newPasswordError" class="text-danger"></div>
    </div>
    <?php 
    // echo $_SESSION['category'] . '<br>'.  $registrationPlan = $_SESSION['registrationPlan']; 
    ?>
    <div class="form-group mb-2 pass_show">
        <input type="password" class="form-control" id="confirmNewPassword" name="confirmNewPassword" placeholder="Confirm Password">
    </div>
    <div id="confirmNewPasswordError" class="text-danger"></div>
    
   
    <div class="form-group mb-2">
        
        <select class="form-control" id="languageSelect" name="language" required>
            <option value="" disabled selected>Select Your Language</option>
            <option value="english">English</option>
            <option value="urdu">Urdu</option>
            <option value="arabic">Arabic</option>
          <!--<option value="malayalam">Malayalam (!Only Mock Test Is Available , Not Lectures)</option>-->
        </select>
    </div>
    
    <div class="mt-2 text-nowrap" id="responseContainer"></div>
    <button type="submit" name="set_password" id="changePasswordButton" class="btn web-button mb-5 mt-3">Set Password</button>
</form>

                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>
</body>
</html>


<?php    
            //   echo  $_SESSION['name'];
            //   echo  $_SESSION['language'];
            //   echo  $_SESSION['category'];
            //   echo  $_SESSION['email'];
            //   echo  $_SESSION['theoryTestResult'];
            //   echo  $_SESSION['nationality'];
            //   echo  $_SESSION['mob_num_for_reg'];
            //   echo  $_SESSION['reg_num_for_reg'];
            //   echo  $_SESSION['regDate'];
            //   echo  $_SESSION['lpNo'];
            //   echo  $_SESSION['branch'];
            //   echo  $_SESSION['payments'];
            // $_SESSION['category'] 
                 ?>