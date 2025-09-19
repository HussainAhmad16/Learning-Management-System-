<?php 
require_once('config.php');
include('functions/permissions.php');
if (isset($_SESSION['role'])) {

  $role=$_SESSION['role'];
 
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <base href="/">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="mobile-web-app-capable" content="yes">
<meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">

  <!--<script src="https://kit.fontawesome.com/c54da6d521.js" crossorigin="anonymous"></script>-->
  <!--<script src="https://kit.fontawesome.com/f7976bd20e.js" crossorigin="anonymous"></script>-->
  <!--<script src="https://kit.fontawesome.com/e498309b65.js" crossorigin="anonymous"></script>-->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Rubik:wght@500&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
<link rel="icon" href="assets/images/icons8-car-96.png" type="image/png" sizes="96x96">
<link rel="shortcut icon" href="assets/images/icons8-car-96.png" type="image/png" sizes="96x96">
<!--manifest updates -->
<link rel="manifest" href="/manifest.webmanifest">
  <!-- custom css  -->
  <link rel="stylesheet" href="assets/css/body.css">
  <!-- SweetAlert  -->
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.7.22/dist/sweetalert2.all.min.js"></script>
  <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11.7.22/dist/sweetalert2.min.css" rel="stylesheet">
 <!--  jQuery  -->
 <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
 <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>
  <link rel="stylesheet" href="https://code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">
  <script src="https://cdn.jsdelivr.net/npm/jszip@3.10.1/dist/jszip.min.js"></script>
  <title>DDC-LMS</title>
  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet"
    integrity="sha384-4bw+/aepP/YC94hEpVNVgiZdgIC5+VKNBQNGCHeKRQN+PtmoHDEXuppvnDJzQIu9" crossorigin="anonymous">
    <!-- spin.js -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/spin.js/2.3.2/spin.min.js"></script>
    <script type="text/javascript" src="//translate.google.com/translate_a/element.js?cb=googleTranslateElementInit"></script>
<!-- progress bar js -->
    <script src="https://cdn.jsdelivr.net/npm/progressbar.js@1.1.0/dist/progressbar.min.js"></script>
 <!-- material icons  -->
 <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
 <!-- excel report js  -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.17.3/xlsx.full.min.js"></script>

 <!--progressive web app -->

<link rel="manifest" href="/manifest.webmanifest?v=2">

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


<!-- ........................ -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Raleway&display=swap" rel="stylesheet">
<style>
 /* Custom alert styles */
    #connectionAlert {
        position: fixed;
        bottom: 20px;
        right: 20px;
        background-color: #f0f0f0;
        color: #333;
        padding: 15px;
        border-radius: 5px;
        box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        font-size: 14px;
        z-index: 9999;
        display: none;
        
    }

    /* Success */
    #connectionAlert.success {
        background-color: #d4edda;
        color: #155724;
    }

    /* Warning */
    #connectionAlert.warning {
        background-color: #fff3cd;
        color: #856404;
    }

    /* Info */
    #connectionAlert.info {
        background-color: #cce5ff;
        color: #004085;
    }
     @media (max-width: 768px) {
        #connectionAlert {
            top: 100px;
            right: 10px;
            left: 10px; /* Make it more centered horizontally */
            bottom: unset; /* Remove bottom positioning */
          
             position: absolute;
        }
    }
  body{
       /* font-family:'Gill Sans', 'Gill Sans MT', Calibri, 'Trebuchet MS', sans-serif !important; */
       font-family:  'Lato','Open Sans', 'Source Sans Pro', 'Noto Sans', sans-serif !important;
       margin:0px;
       padding:0px;
  }
  *{
        margin:0px;
       padding:0px;
  }
  .web-color{
    background-color: #4477CE  !important;
  }
  .web-color-text{
    color: #4477CE  !important;
  }
 .web-button {
    display: inline-block;
    color: white !important;
    padding: 10px 20px;
    
    text-decoration: none;
    transition: none !important;
    cursor: pointer;
    font-weight:bold;
    box-shadow: rgba(0, 0, 0, 0.15) 1.95px 1.95px 2.6px;
    background-color: #4477CE;
    border-bottom:  4px transparent solid !important;
  
  }

  .web-button:hover {
    color: white;
    background-color:#4477CE ;
    box-shadow: none;
    border-bottom: #F8DE22 4px solid !important;
  }

    .resp-text-head{
        font-size: 20px;
    }
    .resp-text-sub-head{
        font-size: 14px;
    }
    .resp-text{
        font-size: 14px;
    }
      .resp-margin-top{
        margin-top:100px;
    }
    @media (max-width: 600px) {
      
        .resp-text-head{
            font-size:14px;
        }
        .resp-text-sub-head{
            font-size:12px;
        }
          .resp-text{
        font-size: 10px;
    }
  .resp-margin-top {
    margin-top: 10px !important;
    margin-bottom: 50px !important;
    height: 80vh !important; /* Set the height to 60% of the viewport height */
    overflow: auto; /* Add scrollbars when content overflows */
}

    .loader-wrapper {
  top: 50px;
 
}
        }
       
               .VIpgJd-ZVi9od-ORHb {
  display: none !important;
  overflow: none !important;
}
.VIpgJd-ZVi9od-ORHb-OEVmcd {
    display: none !important;
}
.goog-te-gadget img {
    display: none !important;
}
.VIpgJd-ZVi9od-l4eHX-hSRGPd, .VIpgJd-ZVi9od-l4eHX-hSRGPd:link, .VIpgJd-ZVi9od-l4eHX-hSRGPd:visited, .VIpgJd-ZVi9od-l4eHX-hSRGPd:hover, .VIpgJd-ZVi9od-l4eHX-hSRGPd:active {
 display: none !important;
}
</style>
<!--prevent multi login code -->
 <script type="text/javascript"> 
function check_session_id(){
            let session_id = "<?php echo $_SESSION['user_session_id'];?>"
            fetch('auth/check_login.php').then(function(response){
                return response.json();
            }).then(function(responseData){

                // if(responseData.output == 'logout'){
                //     window.location.href="auth/logout";
                // }

            });

              }
            //   user online code 
        check_session_id();
       setInterval(check_session_id, 150000); // 2.5 minutes



		function updateUserStatus(){
			jQuery.ajax({
				url:'users/update_user_status.php',
				success:function(){
					
				}
			});
		}
		setInterval(function(){
			updateUserStatus();
		},60000);
		

    
//  prevent resubmission by renewing browser page session 
    if (window.history.replaceState) {
        window.history.replaceState(null, null, window.location.href);
    }


	  </script>
	  
<body>
    <!-- Add this element in your HTML body to display the alerts -->
<div id="connectionAlert"></div>
<script>  
// Function to show custom alert
function showCustomAlert(message, connection_status) {
    const alertDiv = document.getElementById('connectionAlert');
    alertDiv.innerHTML = message; // Set the message
    alertDiv.className = connection_status; // Apply class based on connection status

    alertDiv.style.display = 'block'; // Show the alert

    if (connection_status === 'success') {
        setTimeout(() => {
            alertDiv.style.display = 'none'; // Hide after 3 seconds if success
        }, 3000);
    }
}

// Function to check connection speed
function checkConnectionSpeed() {
    if (navigator.connection) {
        const connectionType = navigator.connection.effectiveType;

        // Check for slow connection types
        if (connectionType === 'slow-2g' || connectionType === '2g') {
            showCustomAlert("Slow connection detected. Your experience may be affected.", 'info');
        } else {
            console.log("Connection speed is good: " + connectionType);
        }
    } else {
        console.warn("Connection API is not supported in this browser.");
    }
}

// Call the function initially
checkConnectionSpeed();

// Add an event listener for connection changes
if (navigator.connection) {
    navigator.connection.addEventListener('change', checkConnectionSpeed);
} else {
    console.warn("Connection API is not supported in this browser.");
}

// Event listener for offline event
window.addEventListener('offline', function() {
    showCustomAlert("Connection Lost ! Attempting to Reconnect...", 'warning');
});

// Event listener for online event
window.addEventListener('online', function() {
    showCustomAlert("You are back online !", 'success');
});

// Optional: Check connection speed periodically
setInterval(checkConnectionSpeed, 10000); // Check every 10 seconds

</script>
<link rel="icon" href="assets/images/logo.png" type="image/png">
<link rel="shortcut icon" href="assets/images/logo.png" type="image/png">

<!--disabling user when passed -->
<?php

// Get the user's special training status from the database
$user_id = $_SESSION['user_tab_id'];
$specialTrainingQuery = "SELECT payment_status FROM special_training_payments WHERE user_tab_id = ?";
$stmt = $conn->prepare($specialTrainingQuery);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$specialTrainingResult = $stmt->get_result();
$specialTrainingCompleted = false;

if ($specialTrainingResult->num_rows > 0) {
    $row = $specialTrainingResult->fetch_assoc();
    if ($row['payment_status'] == '1') {
        $specialTrainingCompleted = true;
    }
}

// if ($role == "learner" && !$specialTrainingCompleted) {
//     // Ensure session contains registration number
//     if (isset($_SESSION['registration_number'])) {
//         $regNo = $_SESSION['registration_number'];

//         // API credentials
//         $authToken = "gDKJGFhhggsdgfff";
//         $requestData = [
//             'regNo' => $regNo,
//             'authenticationToken' => $authToken,
//         ];

//         $jsonData = json_encode($requestData);
//         $apiUrl = 'https://ddcibih.ae/ddcws/rest/elearning/checkRegistrationNew';

//         // cURL request to API
//         $ch = curl_init($apiUrl);
//         curl_setopt($ch, CURLOPT_POST, 1);
//         curl_setopt($ch, CURLOPT_POSTFIELDS, $jsonData);
//         curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
//         curl_setopt($ch, CURLOPT_HTTPHEADER, [
//             'Content-Type: application/json',
//         ]);

//         $response = curl_exec($ch);
//         if (curl_errno($ch)) {
//             echo 'cURL Error: ' . curl_error($ch);
//         } else {
//             $responseData = json_decode($response, true);
//             if (!empty($responseData) && !empty($responseData['theoryTestResult'])) {
//                 $userId = $conn->real_escape_string($_SESSION['user_tab_id']);
//                 if ($userId !== null) {
//                     $conn->query("SET foreign_key_checks = 0");
//                     $conn->begin_transaction();

//                     $resultInsert = true;

//                     // Archive user data
//                     $queries = [
//                         "INSERT INTO archive_time_tracking (user_tab_id, course_id, total_time_spent) SELECT user_tab_id, course_id, total_time_spent FROM time_tracking WHERE user_tab_id = '$userId';",
//                         "INSERT INTO archive_assigned_courses (user_tab_id, course_id, assigned_at, assigned_by) SELECT user_tab_id, course_id, created_at, assigned_by FROM assigned_courses WHERE user_tab_id = '$userId';",
//                         "INSERT INTO archive_lesson_completion (user_tab_id, lesson_id, unit_id, completion_status, completion_date) SELECT user_tab_id, lesson_id, unit_id, completion_status, created_at FROM lesson_completion WHERE user_tab_id = '$userId';",
//                         "INSERT INTO archive_completed_units (user_tab_id, unit_id, completion_date) SELECT user_tab_id, unit_id, created_at FROM completed_units WHERE user_tab_id = '$userId';",
//                         "INSERT INTO archive_completed_courses (user_tab_id, course_id, completion_date) SELECT user_tab_id, course_id, created_at FROM completed_courses WHERE user_tab_id = '$userId';",
//                         "INSERT INTO archive_users (user_tab_id, learning_permit, name, password, email, mob_num, registration_number, language, role, registered_at, archived_at, created_by, archived_by) SELECT tab_id, learning_permit, name, password, email, mob_num, registration_number, language, role, created_at, NOW(), created_by, $userId FROM users WHERE tab_id = '$userId';"
//                     ];

//                     foreach ($queries as $query) {
//                         $resultInsert = $resultInsert && $conn->query($query);
//                     }

//                     $deleteQueries = [
//                         "DELETE FROM time_tracking WHERE user_tab_id = '$userId';",
//                         "DELETE FROM assigned_courses WHERE user_tab_id = '$userId';",
//                         "DELETE FROM lesson_completion WHERE user_tab_id = '$userId';",
//                         "DELETE FROM completed_units WHERE user_tab_id = '$userId';",
//                         "DELETE FROM completed_courses WHERE user_tab_id = '$userId';",
//                         "DELETE FROM users WHERE tab_id = '$userId';",
//                         "DELETE FROM success_otp WHERE user_tab_id = '$userId';",
//                         "DELETE FROM last_played_lesson WHERE user_tab_id = '$userId';"
//                     ];

//                     $resultDelete = true;
//                     foreach ($deleteQueries as $deleteQuery) {
//                         $resultDelete = $resultDelete && $conn->query($deleteQuery);
//                     }

//                     if ($resultInsert && $resultDelete) {
//                         // Insert into theory_passed_users after all other operations
//                         $theoryPassedQuery = "INSERT INTO theory_passed_users (user_tab_id, reg_num, deactivation_date, status) 
//                                               VALUES ('$userId', '$regNo', NOW(), 0)";

//                         if ($conn->query($theoryPassedQuery)) {
//                             $conn->commit();
//                             $conn->query("SET foreign_key_checks = 1");

//                             echo "<script>
//                                     Swal.fire({
//                                         icon: 'warning',
//                                         title: 'Account Deactivated',
//                                         text: 'Your account has been deactivated because you have already taken the theory level test.',
//                                         confirmButtonText: 'OK'
//                                     }).then(() => {
//                                         window.location.href='auth/logout';
//                                     });
//                                   </script>";
//                         } else {
//                             $conn->rollback();
//                             echo "Error inserting into theory_passed_users: " . $conn->error;
//                         }
//                     } else {
//                         $conn->rollback();
//                         echo "Error archiving or deleting user data.";
//                     }
//                     $conn->close();
//                 } else {
//                     echo "Invalid user ID.";
//                 }
//             }
//         }
//         curl_close($ch);
//     } else {
//         echo "Session data not available.";
//     }
// }




// logic with passed only archiving 

if ($role == "learner" && !$specialTrainingCompleted)
{
    // Ensure session contains registration number
    if (isset($_SESSION['registration_number'])) {
        $regNo = $_SESSION['registration_number'];

        // API credentials
        $authToken = "gDKJGFhhggsdgfff";
        $requestData = [
            'regNo' => $regNo,
            'authenticationToken' => $authToken,
        ];

        $jsonData = json_encode($requestData);
        $apiUrl = 'https://ddcibih.ae/ddcws/rest/elearning/checkRegistrationNew';

        // cURL request to API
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
                $theoryTestResult = trim($responseData['theoryTestResult']);
                if (strcasecmp($theoryTestResult, 'Pass') === 0) {
                    $userId = $conn->real_escape_string($_SESSION['user_tab_id']);
                    if ($userId !== null) {
                        $conn->query("SET foreign_key_checks = 0");
                        $conn->begin_transaction();

                        $resultInsert = true;

                        // Archive user data
                        $queries = [
                            "INSERT INTO archive_time_tracking (user_tab_id, course_id, total_time_spent) SELECT user_tab_id, course_id, total_time_spent FROM time_tracking WHERE user_tab_id = '$userId';",
                            "INSERT INTO archive_assigned_courses (user_tab_id, course_id, assigned_at, assigned_by) SELECT user_tab_id, course_id, created_at, assigned_by FROM assigned_courses WHERE user_tab_id = '$userId';",
                            "INSERT INTO archive_lesson_completion (user_tab_id, lesson_id, unit_id, completion_status, completion_date) SELECT user_tab_id, lesson_id, unit_id, completion_status, created_at FROM lesson_completion WHERE user_tab_id = '$userId';",
                            "INSERT INTO archive_completed_units (user_tab_id, unit_id, completion_date) SELECT user_tab_id, unit_id, created_at FROM completed_units WHERE user_tab_id = '$userId';",
                            "INSERT INTO archive_completed_courses (user_tab_id, course_id, completion_date) SELECT user_tab_id, course_id, created_at FROM completed_courses WHERE user_tab_id = '$userId';",
                            "INSERT INTO archive_users (user_tab_id, learning_permit, name, password, email, mob_num, registration_number, language, role, registered_at, archived_at, created_by, archived_by) SELECT tab_id, learning_permit, name, password, email, mob_num, registration_number, language, role, created_at, NOW(), created_by, $userId FROM users WHERE tab_id = '$userId';"
                        ];

                        foreach ($queries as $query) {
                            $resultInsert = $resultInsert && $conn->query($query);
                        }

                        $deleteQueries = [
                            "DELETE FROM time_tracking WHERE user_tab_id = '$userId';",
                            "DELETE FROM assigned_courses WHERE user_tab_id = '$userId';",
                            "DELETE FROM lesson_completion WHERE user_tab_id = '$userId';",
                            "DELETE FROM completed_units WHERE user_tab_id = '$userId';",
                            "DELETE FROM completed_courses WHERE user_tab_id = '$userId';",
                            "DELETE FROM users WHERE tab_id = '$userId';",
                            "DELETE FROM success_otp WHERE user_tab_id = '$userId';",
                            "DELETE FROM last_played_lesson WHERE user_tab_id = '$userId';"
                        ];

                        $resultDelete = true;
                        foreach ($deleteQueries as $deleteQuery) {
                            $resultDelete = $resultDelete && $conn->query($deleteQuery);
                        }

                        if ($resultInsert && $resultDelete) {
                            // Insert into theory_passed_users after all other operations
                            $theoryPassedQuery = "INSERT INTO theory_passed_users (user_tab_id, reg_num, deactivation_date, status) 
                                                  VALUES ('$userId', '$regNo', NOW(), 0)";

                            if ($conn->query($theoryPassedQuery)) {
                                $conn->commit();
                                $conn->query("SET foreign_key_checks = 1");

                                echo "<script>
                                        Swal.fire({
                                            icon: 'warning',
                                            title: 'Account Deactivated',
                                            text: 'Your account has been deactivated because you have already cleared the theory level training and test.',
                                            confirmButtonText: 'OK'
                                        }).then(() => {
                                            window.location.href='auth/logout';
                                        });
                                      </script>";
                            } else {
                                $conn->rollback();
                                echo "Error inserting into theory_passed_users: " . $conn->error;
                            }
                        } else {
                            $conn->rollback();
                            echo "Error archiving or deleting user data.";
                        }
                        $conn->close();
                    } else {
                        echo "Invalid user ID.";
                    }
                }
            }
        }
        curl_close($ch);
    } else {
        echo "Session data not available.";
    }
}
?>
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


