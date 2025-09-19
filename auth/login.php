<?php
// error_reporting(E_ALL);
// ini_set('display_errors', 1);
include("../includes/disable_cache.php");
session_start();


// this is the part of preventing multi login , not working below
//  because of the output sent before header thats why placed here before all outputs 
if (isset($_POST['login'])) {
    session_regenerate_id();
}
?>
<?php
require_once('../includes/config.php');
include('../includes/functions/permissions.php');
if (isset($_SESSION['role'])) {
    $role = $_SESSION['role'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <base href="/">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
<!--<script src="https://kit.fontawesome.com/c54da6d521.js" crossorigin="anonymous"></script>-->
  <!--<script src="https://kit.fontawesome.com/f7976bd20e.js" crossorigin="anonymous"></script>-->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

  <script src="https://kit.fontawesome.com/e498309b65.js" crossorigin="anonymous"></script>
    <link href="https://fonts.googleapis.com/css2?family=Rubik:wght@500&display=swap" rel="stylesheet">
    <link rel="icon" href="assets/images/icons8-car-96.png" type="image/png" sizes="96x96">
    <link rel="shortcut icon" href="assets/images/icons8-car-96.png" type="image/png" sizes="96x96">
    
    <!-- custom css  -->
    <link rel="stylesheet" href="assets/css/body.css">
    <!-- SweetAlert  -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.7.22/dist/sweetalert2.all.min.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11.7.22/dist/sweetalert2.min.css" rel="stylesheet">
    <!--  jQuery  -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <title>DDC-LMS</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-4bw+/aepP/YC94hEpVNVgiZdgIC5+VKNBQNGCHeKRQN+PtmoHDEXuppvnDJzQIu9" crossorigin="anonymous">

    <link rel="icon" href="assets/images/logo.png" type="image/png">
    <link rel="shortcut icon" href="assets/images/logo.png" type="image/png">

    <link rel="stylesheet" href="assets/css/login.css">
    <!--progressive web app -->

<!--manifest updates -->
<link rel="manifest" href="/manifest.webmanifest">

  <!--regestring service file for PWA-->
 <script>
    if ('serviceWorker' in navigator) {
      window.addEventListener('load', () => {
        navigator.serviceWorker.register('service-worker.js')
          .then(registration => {
            console.log('Service Worker registered with scope:', registration.scope);
          })
          .catch(error => {
            console.error('Service Worker registration failed:', error);
          });
      });
    }
  </script>
  <!---------------------->
    <script>
        if (window.history.replaceState) {
            window.history.replaceState(null, null, window.location.href);
        }
    </script>
    </head>
    
    <style>
    body {
        /* font-family:'Gill Sans', 'Gill Sans MT', Calibri, 'Trebuchet MS', sans-serif !important; */
        font-family: 'Lato', 'Open Sans', 'Source Sans Pro', 'Noto Sans', sans-serif !important;
    }

    .web-color {
        background-color: #4477CE !important;
    }

    .web-color-text {
        color: #4477CE !important;
    }

    .web-button {
        display: inline-block;
        color: white !important;
        padding: 10px 20px;

        text-decoration: none;
        transition: none !important;
        cursor: pointer;
        font-weight: bold;
        box-shadow: rgba(0, 0, 0, 0.15) 1.95px 1.95px 2.6px;
        background-color: #4477CE;
        border-bottom: 4px transparent solid !important;

    }

    .web-button:hover {
        color: white;
        background-color: #4477CE;
        box-shadow: none;
        border-bottom: #F8DE22 4px solid !important;
    }

    .resp-text-head {
        font-size: 25px;
    }

    .resp-text-sub-head {
        font-size: 25px;
    }

    @media (max-width: 600px) {

        .resp-text-head {
            font-size: 18px;
        }

        .resp-text-sub-head {
            font-size: 18px;
        }
    }
</style>


    <body class="bg-light">
      
        <?php

        // Login Process...........................................................................
        
        // Store last login time in user_log_history table
        function trigger_log_insert($user_id, $conn)
        {
            $current_timestamp = date('Y-m-d H:i:s');
            $time = time() + 10;

            // Check if the user already exists in user_log_history
            $check_query = "SELECT * FROM user_log_history WHERE user_tab_id = ?";
            $check_stmt = $conn->prepare($check_query);
            $check_stmt->bind_param("s", $user_id);
            $check_stmt->execute();
            $check_result = $check_stmt->get_result();

            if ($check_result->num_rows > 0) {
                // User log already exists, update their login time
                $update_query = "UPDATE user_log_history SET login_time = ?, online_tracking_time = ? WHERE user_tab_id = ?";
                $update_stmt = $conn->prepare($update_query);
                $update_stmt->bind_param("sss", $current_timestamp, $time, $user_id);
                $update_stmt->execute();
            } else {
                // User doesn't exist, insert a new record
                $insert_query = "INSERT INTO user_log_history (user_tab_id, login_time, online_tracking_time) VALUES (?, ?, ?)";
                $insert_stmt = $conn->prepare($insert_query);
                $insert_stmt->bind_param("sss", $user_id, $current_timestamp, $time);
                $insert_stmt->execute();
            }
        }
        // Function to fetch user permissions based on their role
        function fetchUserPermissions($role, $conn)
        {
            $permissions = array();


            $sql = "SELECT p.source_id, s.source_name, p.permission
                FROM permissions AS p
                JOIN roles AS r ON p.role_id = r.role_id
                JOIN application_sources AS s ON p.source_id = s.source_id
                WHERE r.role_name = ?";

            $stmt = $conn->prepare($sql);
            $stmt->bind_param("s", $role);
            $stmt->execute();
            $result = $stmt->get_result();

            while ($row = $result->fetch_assoc()) {
                $permissions[] = array(
                    'source_id' => $row['source_id'],
                    'source_name' => $row['source_name'],
                    'permission' => $row['permission']
                );
            }

            return $permissions;
        }

        $password = "";

        if (isset($_POST['login'])) {
             echo '
<script>
    Swal.fire({
        html: `
            <div class="container-fluid d-flex align-items-center">
                <div class="spinner-border text-primary me-3" role="status">
                    <span class="visually-hidden">Loading...</span>
                </div>
                <span class="fs-4 fw-semibold text-dark">Authenticating...</span>
            </div>
        `,
        allowOutsideClick: false,
        showConfirmButton: false,
        background: "#f8f9fa",  // Light background
        customClass: {
            popup: "border-0 shadow-lg rounded"
        },
    });
</script>
';
             $user = trim($_POST['user']);
            $password = $_POST['password'];
            $sql = "SELECT u.*, 
            (SELECT c.category 
             FROM course_category_erp c 
             WHERE u.registration_number = c.registration_number
             LIMIT 1) AS category,
            p.pic_name
     FROM users u 
     LEFT JOIN profile_photos p ON u.tab_id = p.user_tab_id
     WHERE u.registration_number = ?;";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $user);
$stmt->execute();
            $result = $stmt->get_result();
            if ($result->num_rows == 1) {
                $row = $result->fetch_assoc();
                if ($password == $row['password']) {
                    $_SESSION['loggedin'] = true;

                    $_SESSION['name'] = $row['name'];
                    $_SESSION['mob_num'] = $row['mob_num'];
                    $_SESSION['registration_number'] = $row['registration_number'];
                    $_SESSION['user_tab_id'] = $row['tab_id'];
                    $_SESSION['profile_photo'] = $row['pic_name'];
                    $_SESSION['showLoginAlert'] = true;
                    $_SESSION['user_tab_language'] = $row['language'];
                    $_SESSION['role'] = $row['role'];
                    $_SESSION['category'] = $row['category'];
                    $permissions = fetchUserPermissions($row['role'], $conn);
                    $_SESSION['permissions'] = $permissions;

                    $password = True;
                    // preventing multi login .........................................
        

                    $user_session_id = session_id();


                    $check_query = "SELECT user_tab_id FROM prevent_multi_login WHERE user_tab_id = ?";
                    $check_stmt = mysqli_prepare($conn, $check_query);

                    if ($check_stmt) {
                        mysqli_stmt_bind_param($check_stmt, "i", $_SESSION['user_tab_id']);
                        mysqli_stmt_execute($check_stmt);
                        $check_result = mysqli_stmt_get_result($check_stmt);

                        if ($check_result->num_rows > 0) {
                            // Update the existing record
                            $update_query = "UPDATE prevent_multi_login SET unique_session_id = '$user_session_id' WHERE user_tab_id = " . $_SESSION['user_tab_id'];
                            $_SESSION['user_session_id'] = $user_session_id;
                            if (mysqli_query($conn, $update_query)) {

                            } else {
                                echo "Error in update query: " . mysqli_error($conn);
                                exit;
                            }
                        } else {

                            $insert_query = "INSERT INTO prevent_multi_login (user_tab_id, unique_session_id) VALUES (?, ?)";
                            $insert_stmt = mysqli_prepare($conn, $insert_query);
                            $_SESSION['user_session_id'] = $user_session_id;
                            if ($insert_stmt) {
                                mysqli_stmt_bind_param($insert_stmt, "is", $_SESSION['user_tab_id'], $user_session_id);
                                mysqli_stmt_execute($insert_stmt);
                                mysqli_stmt_close($insert_stmt);

                            } else {

                                echo "Error in insert statement: " . mysqli_error($conn);
                                exit;
                            }
                        }


                        mysqli_stmt_close($check_stmt);
                    } else {

                        echo "Error in check statement: " . mysqli_error($conn);
                        exit;
                    }

                    // end of Prevention multi login ............................
        
                    if ($row['role'] == 'learner') {
                        echo '<script>window.location.href = "home"</script>';

                        exit(trigger_log_insert($row['tab_id'], $conn));

                    } elseif ($row['role'] != 'learner') {


                        echo '<script>window.location.href = "admin_home"</script>';

                        exit(trigger_log_insert($row['tab_id'], $conn));
                    }



                } else {
                    echo "<script>
                        Swal.fire({
                            icon: 'error',
                            title: 'Incorrect Credentials',
                            text: 'Please check your ID and password.'
                        }).then(function () {
                            window.history.back();
                        });
                    </script>";

                }
            } else {
        // User not found in users table, check archive_users table
        $archive_sql = "SELECT registration_number FROM archive_users WHERE registration_number = ?";
        $archive_stmt = $conn->prepare($archive_sql);
        $archive_stmt->bind_param("s", $user);
        $archive_stmt->execute();
        $archive_result = $archive_stmt->get_result();

        if ($archive_result->num_rows > 0) {
            // User is archived
            echo "<script>
                Swal.fire({
                    icon: 'warning',
                    title: 'Account Deactivated!',
                    text: 'Your account has been deactivated due to inactivity either you have cleared your theory phase. Please contact IT to reactivate your account.'
                });
            </script>";
        } else {
            // User not found in both tables
            echo "<script>
                Swal.fire({
                    icon: 'warning',
                    title: 'User Not Found',
                    text: 'Please check your ID and password.',
                    showConfirmButton: true
                }).then(function () {
                    window.history.back();
                });
            </script>";
        }
    }


        }
        // Login Process Ends Here...........................................................................
        

        // Registration Process ..............................................................................
        
        if (isset($_POST['register'])) {
          
echo '
<script>
    Swal.fire({
        html: `
            <div class="container-fluid d-flex align-items-center">
                <div class="spinner-border text-primary me-3" role="status">
                    <span class="visually-hidden">Loading...</span>
                </div>
                <span class="fs-4 fw-semibold text-dark">Processing, please wait...</span>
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
             $regNo = trim($_POST['reg']);
            $authToken = "gDKJGFhhggsdgfff";
            $requestData = [
                'regNo' => $regNo,
                'authenticationToken' => $authToken,
            ];
            // var_dump($regNo);
        



            $jsonData = json_encode($requestData);


            $apiUrl = 'https://ddcibih.ae/ddcws/rest/elearning/checkRegistrationNew';

            $ch = curl_init($apiUrl);

            curl_setopt($ch, CURLOPT_POST, 1);
            curl_setopt($ch, CURLOPT_POSTFIELDS, $jsonData);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);


            curl_setopt($ch, CURLOPT_HTTPHEADER, [
                'Content-Type: application/json',
            ]);

            $response = curl_exec($ch);

            if (curl_errno($ch)) {
                echo 'cURL Error: ' . curl_error($ch);
            } else {

                $responseData = json_decode($response, true);

                if (!empty($responseData)) {




                    $name = $responseData['name'];
                    $language = $responseData['language'];
                    $category = $responseData['category'];
                    $registrationPlan = $responseData['registrationPlan'];
                    $email = $responseData['email'];
                    $theoryTestResult = $responseData['theoryTestResult'];
                    $nationality = $responseData['nationality'];
                    $mob_num = $responseData['phone'];
                  $regNo = trim($responseData['regNo']);
                    $regDate = $responseData['regDate'];
                    $lpNo = $responseData['lpNo'];
                    $branch = $responseData['branch'];
                    $payments = $responseData['payments'];

                    // stored in sessions because they are using in runtime multiple places 
        
                  $_SESSION['name'] = trim($name);
$_SESSION['language'] = trim($language);
$_SESSION['category'] = trim($category);
$_SESSION['registrationPlan'] = trim($registrationPlan);
$_SESSION['email'] = trim($email);
$_SESSION['theoryTestResult'] = trim($theoryTestResult);
$_SESSION['nationality'] = trim($nationality);
$_SESSION['mob_num_for_reg'] = trim($mob_num);
$_SESSION['reg_num_for_reg'] = trim($regNo);
$_SESSION['regDate'] = trim($regDate);
$_SESSION['lpNo'] = trim($lpNo);
$_SESSION['branch'] = trim($branch);
$_SESSION['payments'] = trim($payments);


include_once('insertDetailsOps.php');


                    if (empty($lpNo)) {
                        echo '<script>
                            Swal.fire({
                                icon: "warning",
                                title: "Warning!",
                                text: "Registration cannot proceed. Learning permit is not available in ERP. Kindly reach management."
                            });
                        </script>';
                        exit();
                    }
                    
                       // if (isset($responseData['theoryTest'])) {
                    //     echo 'Theory Test Result: ' . $responseData['theoryTest']['result'] . '<br>';
                    //     echo 'Theory Test Date: ' . $responseData['theoryTest']['date'] . '<br>';
                    //     echo 'Theory Test Taken: ' . $responseData['theoryTest']['taken'] . '<br>';
                    //     echo 'Theory Test Language: ' . $responseData['theoryTest']['language'] . '<br>';
                    // }
                
              $checkUserQuery = "SELECT registration_number, password FROM users WHERE registration_number = ?";
$checkUserStmt = $conn->prepare($checkUserQuery);
$checkUserStmt->bind_param("s", $regNo);
$checkUserStmt->execute();
$checkUserResult = $checkUserStmt->get_result();

if ($checkUserResult->num_rows > 0) {
    $userData = $checkUserResult->fetch_assoc();

    if ($userData['password'] == NULL) {
        $names = explode(' ', $_SESSION['name']);
        $firstTwoNames = implode(' ', array_slice($names, 0, 2));

        echo '<script>
            Swal.fire({
                icon: "info",
                title: "Dear ' . $firstTwoNames . '",
                text: "It looks like you have left the registration process incomplete. We will let you complete the process....",
                showConfirmButton: true,
                confirmButtonText: "OK"
            }).then(function(result) {
                if (result.isConfirmed) {
                    window.location.href = "auth/login_otp";
                }
            });
        </script>';
    } else {
        echo '<script>
            Swal.fire({
                icon: "info",
                title: "Alert!",
                text: "It looks like you are already registered. Please login using your credentials."
            });
        </script>';
    }
} else {
    
        // Check if the user is in the archive_users table
        $checkArchiveUserQuery = "SELECT registration_number FROM archive_users WHERE registration_number = ?";
        $checkArchiveUserStmt = $conn->prepare($checkArchiveUserQuery);
        $checkArchiveUserStmt->bind_param("s", $regNo);
        $checkArchiveUserStmt->execute();
        $checkArchiveUserResult = $checkArchiveUserStmt->get_result();

        if ($checkArchiveUserResult->num_rows > 0) {
      echo '<script>
                Swal.fire({
                    icon: "warning",
                    title: "Deactivated Account Exist!",
                    text: "You have an existing account which has been deactivated due to inactivity either you have cleared your theory phase. Please contact IT to reactivate your account."
                });
            </script>';
}
else{
    echo '<script>
        window.location.href = "auth/login_otp";
    </script>';
    exit();
}  }

                } else {
                    echo '<script>
                        Swal.fire({
                            icon: "error",
                            title: "Error!",
                            text: "Error: ' . addslashes($response) . '"
                        });
                    </script>';
                    }}

            curl_close($ch);
        }
        ?>


        <div class="container-fluid p-0">
            <nav class="navbar container-fluid w-100 bg-white">
                <div class="row container-fluid justify-content-between align-items-center">
                    <div class="col-6 col-md-2 ">
                        <img class="img-fluid" src="https://www.dubaidrivingcenter.net/images/footer_logo.png" alt="">
                    </div>

                    <div class="col text-center d-md-block d-none">
                        <h3 class="login-heading login-text">
                            <span class="highlight-text">Welcome To</span><br><span
                                class="text-nowrap text-secondary">Your
                                Learning Portal</span>
                        </h3>
                    </div>
                    <div class="col-2  d-md-block d-none"></div>
                </div>
            </nav>
            <div class="row py-0  form-div-main">
                <!-- Image container (visible on large screens) -->
                <div class="col-md-4 d-none d-md-block">
                    <div class="d-flex align-items-center justify-content-center h-100">
                        <img src="assets/images/login_bg2.png" alt="E-Learning Image" class="img-fluid">
                    </div>
                </div>
                <div style="height:55vh;" class="col-12 col-sm-12 col-md-4">
                    <div class="text-center  mt-0 p-0">
                        <h3 class="mb-4 d-block d-md-none login-heading login-text">
                            <span class="highlight-text">Welcome To</span><br><span
                                class="text-nowrap text-secondary">Your
                                Learning Portal</span>
                        </h3>
                 <form method="POST" id="login-form" class="bg-white mx-auto" style="max-width: 30rem; border: 1px solid #ccc; border-radius: 5px;" onsubmit="return validateForm">
    <div class="text-center mb-4">
     <i class="bi bi-person-fill fs-1 p-3 rounded-circle web-color text-white"></i>

        <h3 class="mt-4 login-text">
            <span class="text-secondary sign-in-text">Sign in To Your Account</span>
        </h3>
    </div>
    <div class="form-outline mb-4">
        <div class="input-group">
          <i style="border-radius: 4px 0 0 4px;" class="bi bi-person-fill web-color p-2 px-3 text-white"></i>

            <input type="text" name="user" placeholder="User ID / Registration ID / Emp ID" id="user" class="form-control" required />
        </div>
    </div>
    <div class="form-outline mb-4">
        <div class="input-group">
         <i style="border-radius: 4px 0 0 4px;" class="bi bi-lock-fill web-color p-2 px-3 text-white"></i>

            <input type="password" name="password" placeholder="Password" id="password" class="form-control" required />
            <span class="input-group-text">
               <i class="bi bi-eye-fill" id="togglePassword" style="cursor: pointer;"></i>

            </span>
        </div>
    </div>
    <div class="pt-1 mb-3 d-flex">
        <button class="btn text-white w-100 btn btn-block p-2 text-nowrap web-button" name="login" type="submit">
            Login
        </button>
    </div>
    <a href="auth/forgot_password" class="btn btn-link text-secondary mt-2 ms-2">
        Forgot Password?
    </a>
    <div class="col-12 mt-3">
        <div class="pt-1 mt-3 d-flex">
            <a id="reg-show" class="btn btn-secondary text-white w-100 btn btn-block p-2 text-nowrap" style="border-radius: 5px;" onclick="showRegForm()">
               <i class="bi bi-pencil me-2"></i>
Get Register
            </a>
        </div>
        
    </div>

</form>


             <form method="POST" id="reg-form"
    style="display:none; max-width: 30rem; border: 1px solid #ccc; border-radius: 5px;"
    class="bg-white p-5 mx-auto">

    <div class="text-center mb-4">
        <i class="bi bi-person-badge fs-1 p-3 rounded-circle web-color text-white"></i>
        <h3 class="mt-4 login-text">
            <span class="text-secondary fs-5">Register to login</span>
        </h3>
    </div>
    <div class="form-outline mb-4">
        <div class="input-group">
            <i style="border-radius:4px 0px 0px 4px" class="bi bi-hash web-color p-2 px-3 text-white"></i>
            <input type="text" name="reg" placeholder="Enter your Registration Number" id="reg"
                class="form-control" required />
        </div>
    </div>
    <div class="form-outline mb-4">

    </div>

    <div class="pt-1 mb-4 d-flex">
        <button class="btn text-white w-100 btn p-2 btn-block w-50 text-nowrap web-button" name="register" type="submit">
            Submit
        </button>
    </div>
    <span class="">Already have an account?</span>
    <div class="pt-1 mt-3 d-flex">
        <a id="login-show" class="btn btn-secondary text-white w-100 btn btn-block p-2 text-nowrap "
            style="border-radius: 5px;" onclick="showLoginForm()">
            <i class="bi bi-person me-2"></i>Sign In
        </a>
    </div>
    <div class="pt-1 mt-3 d-flex">
        <a id="employee-access" class="btn btn-info text-white w-100 btn btn-block p-2 text-nowrap"
            style="border-radius: 5px;" href="auth/request_employee_access">
            <i class="bi bi-shield-lock me-2"></i>Request Employee Access
        </a>
    </div>
</form>

                          <p class="text-secondary mt-5">Employees can request account in the section of <br> <span class="fw-bold text-dark text-decoration-underline">Get Register</span></p>

                    </div>
                </div>
                <!-- Image container (visible on small screens) -->
                <div class="col-12 col-sm-12 col-md-4 d-none d-md-block">
                    <div class="d-flex align-items-center justify-content-center h-100">
                        <img src="assets/images/license.jpg" alt="E-Learning Image" class="img-fluid w-50">
                    </div>
                    
                </div>
                
            </div>
          
        </div>





        <script src="assets/js/login.js"></script>

        <script>
            const passwordInput = document.getElementById('password');
            const togglePasswordIcon = document.getElementById('togglePassword');

            togglePasswordIcon.addEventListener('click', function () {
                if (passwordInput.type === 'password') {
                    passwordInput.type = 'text';
                } else {
                    passwordInput.type = 'password';
                }
            });
        </script>

        <script>
            function showLoginForm() {
                document.getElementById("login-form").style.display = "block";
                document.getElementById("reg-form").style.display = "none";
            }

            function showRegForm() {
                document.getElementById("login-form").style.display = "none";
                document.getElementById("reg-form").style.display = "block";
            }

            // Initially, show the login form and hide the registration form
            window.onload = function () {
                showLoginForm();
            };
        </script>
        </head>
        <!-- Maintenance Notice -->
<!--<div id="maint-notice" role="status" aria-live="polite" style="-->
<!--  position: fixed; left: 0; right: 0; bottom: 0; z-index: 9999;-->
<!--  background: #111; color: #fff; padding: 12px 16px;-->
<!--  font: 14px/1.4 system-ui, -apple-system, Segoe UI, Roboto, Arial, sans-serif;-->
<!--  display: flex; gap: 12px; align-items: center; justify-content: center; flex-wrap: wrap;-->
<!--  box-shadow: 0 -2px 10px rgba(0,0,0,.2);-->
<!--">-->
<!--  <span>⚙️ The server will undergo performance maintenance from <strong>8:00 PM</strong> to <strong>12:00 AM (midnight)</strong>. Please be informed of the outage.</span>-->
<!--  <button type="button" aria-label="Dismiss maintenance notice" onclick="this.parentElement.remove()" style="-->
<!--    margin-left: 8px; border: 0; padding: 6px 10px; border-radius: 6px;-->
<!--    background: #fff; color: #111; cursor: pointer;-->
<!--  ">Dismiss</button>-->
<!--</div>-->

    </body>

</html>

