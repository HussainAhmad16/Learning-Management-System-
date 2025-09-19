<?php
session_start();
include_once("../includes/head.php");
include_once("../includes/authentication.php");
?>
<link rel="stylesheet" href="assets/css/unit_content.css">
</head>
<style>
    .add-course-link {
    display: inline-block;

    color: white;
    padding: 10px 20px;
    border-radius: 4px;
    font-size: 18px;
    text-decoration: none;
    transition: background-color 0.2s;
    cursor: pointer;
    text-shadow: 1px 1px 5px black;
}

.add-course-link:hover {
    text-shadow: none;
}
</style>
<?php
if (isset($_GET['unit_id']) && isset($_GET['course_id']) && isset($_GET['language'])) {
    $unit_id = $_GET['unit_id'];
    $course_id = $_GET['course_id'];
    $language = $_GET['language'];


    $unitContentQuery = "
        SELECT lessons.lesson_id, lessons.unit_id, lessons.lesson_name,lessons.created_at,
               lessons.lesson_content, units.unit_name
        FROM lessons
        JOIN units ON lessons.unit_id = units.unit_id
        WHERE lessons.unit_id = ? AND lessons.unit_language = ?
    ";
    $stmt = $conn->prepare($unitContentQuery);
    if ($stmt) {
        $stmt->bind_param("ss", $unit_id, $language);
        $stmt->execute();
        $unitContentResult = $stmt->get_result();
        $sql_unit_name = "SELECT unit_name FROM units WHERE unit_id = ?";
        $stmt = $conn->prepare($sql_unit_name);
        if ($stmt) {
            $stmt->bind_param("i", $unit_id);
            $stmt->execute();
            $exe = $stmt->get_result();
            if ($exe && $exe->num_rows > 0) {
                $res = $exe->fetch_assoc();
                $unit_name = $res['unit_name'];
            } else {
                $unit_name = "Unit";
            }
        } else {
            echo "Error: " . $conn->error;
        }
    } else {
        echo "Error: " . $conn->error;
    }
}
// resume Functionality 
if (isset($_POST['resume'])) {
    $unit_id = $_POST['unit_id'];
    $userTabId = $_SESSION['user_tab_id'];
    $getLastLessonQuery = "SELECT last_lesson_id FROM last_played_lesson WHERE user_tab_id = ? AND unit_id = ?";
    $getLastLessonStmt = $conn->prepare($getLastLessonQuery);
    $getLastLessonStmt->bind_param("ii", $userTabId, $unit_id);
    $getLastLessonStmt->execute();
    $getLastLessonResult = $getLastLessonStmt->get_result();
    if ($getLastLessonResult && mysqli_num_rows($getLastLessonResult) > 0) {
        $lastLessonRow = mysqli_fetch_assoc($getLastLessonResult);
        $lastLessonId = $lastLessonRow['last_lesson_id'];

        echo '<script>window.location.href = "/courses/lesson_content/' . $lastLessonId . '/' . $unit_id . '/' . urlencode($unit_name) . '/' . $language . '/' . $course_id . '";</script>';

        exit;
    }
}
// Function to get completion status for a lesson
function getCompletionStatus($lesson_id, $user_tab_id, $conn)
{
    $completion_status = "";
    $query = "SELECT completion_status FROM lesson_completion WHERE lesson_id = ? AND user_tab_id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("ii", $lesson_id, $user_tab_id);
    $stmt->execute();
    $stmt->bind_result($completion_status);

    if ($stmt->fetch()) {
        return $completion_status;
    }
    return null;
}





//unit progress
// Updated unit progress function to consider both "completed" and "passed" statuses
include('../includes/functions/unit_progress.php');
// otp 
include('check_otp_status.php');
$otpExists = isOtpExists($unit_id, $_SESSION['user_tab_id'], $conn);

$sql = "SELECT course_id, otp_status FROM courses WHERE course_id=$course_id";


$result = mysqli_query($conn, $sql);

if ($result) {

    if (mysqli_num_rows($result) > 0) {

        while ($row = mysqli_fetch_assoc($result)) {
            $otp_status = $row['otp_status'];

        }
    } else {
        echo "No courses found.";
    }
} else {
    echo "Error: " . mysqli_error($conn);
}
   $_SESSION['back_to'] = 'courses/units/' . $course_id . '/' . $language;
?>
<body>
    <?php include_once("../includes/navbar.php"); ?>
    
       
            <div  class="resp-margin-top px-0 px-md-5  px-lg-0 px-xl-5
           <?php if ($role != 'learner') {
               echo 'container-fluid';
           } else {
               echo 'container';
           } ?>">
                <div class="card">
                    <div class="card-header card-head web-color text-white">
                        <div class="container-fluid">
                            <div class="row align-items-center">
                                <div class="col-md-9 mb-lg-0 mb-xl-0 col-12">
                                    <div class="d-flex align-items-center">
                                        <span class="resp-text-head fw-bold">
                                            <?php
                                            echo $unit_name;
                                            ?> - Lessons
                                        </span>
                                    </div>
                                </div>
    <div class="col-12 col-xl-3 col-lg-3 col-md-3">
    <?php
    if ($otp_status === "1") {
        // Check if the user is a learner (not admin, co-admin, enroller, super-admin or receptionist)
        if ($role === 'learner') {
            if ($otpExists) {
                ?>
                           <!--<div class="d-flex  align-items-center justify-content-md-end">-->
                           <!--     <form id="resume" method="POST" >-->
                           <!--         <input type="hidden" value="<?php echo $unit_id; ?>" name="unit_id">-->
                        
                           <!--     <button name="resume" class="text-nowrap  submit_otp btn-outline btn-sm btn text-light">-->
                           <!--            Click to Resume-->
                           <!--             <i class="fa-solid fa-angles-right" style="vertical-align: middle;"></i>-->
                           <!--         </button>-->
                           <!--     </form>-->
                           <!-- </div>-->
                            <?php
            } else {
                ?>
                            <div class="d-flex resp-text align-items-center justify-content-md-end">
                                <button id="otp" class="text-nowrap resp-text submit_otp border border-1 text-white btn-sm btn ms-auto ">
                                    <span style="vertical-align: middle;" class="me-2">Click To Submit OTP</span>
                                    <i class="fa-solid fa-key" style="vertical-align: middle;"></i>
                                </button>
                            </div>
                            <?php
            }
        }
    } else {
        if ($role === 'learner') {

            ?>
                <!--<div class="d-flex align-items-center justify-content-md-end">-->
                <!--    <form id="resume" method="POST">-->
                <!--        <input type="hidden" value="<?php echo $unit_id; ?>" name="unit_id">-->
                <!--        <button type="submit" name="resume" value="true" class="text-nowrap text-decoration-underline ms-auto btn-sm btn text-white ">-->
                <!--           Click to Resume-->
                <!--            <i class="fa-solid fa-angles-right" style="vertical-align: middle;"></i>-->
                <!--        </button>-->
                <!--    </form>-->
                <!--</div>-->
            <?php }
    }
    ?>

<?php if (hasPermission('Add Lesson', $_SESSION['permissions'])) { ?>
            <div class="d-flex align-items-center justify-content-center w-100">
                <a class="text-decoration-none fs-6 ms-auto text-white add-course-link"
                   href="courses/add_lesson/<?php echo $course_id; ?>/<?php echo $unit_id; ?>/<?php echo $language; ?>">
                    <i class="fas fa-plus-circle"></i> Add Lesson
                </a>
            </div>
    <?php } ?>
</div>


                            </div>
                          
                        </div>
                    </div>
                        <?php
                            $unitProgress = calculateUnitProgress($conn, $unit_id, $_SESSION['user_tab_id']);
                            $percentage = round($unitProgress, 2);
                            if ($_SESSION['role'] == 'learner') {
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
                                echo '<div class="progress m-3">';
echo '<div class="progress-bar resp-text fw-bold progress-bar-striped progress-bar-animated ' . $colorClass . '" role="progressbar"';

// Check if progress is 100% or above
if ($percentage >= 100) {
    echo 'style="width: 100%;"'; // Set the width to 100% for completed progress
    echo 'aria-valuenow="100"'; // Set aria-valuenow to 100 for completed progress
    echo 'aria-valuemin="0" aria-valuemax="100">';
    echo '<span class="' . $textColorClass . '">Completed</span>';
} else {
    // Display the regular progress bar
    echo 'style="width: ' . $percentage . '%;"';
    echo 'aria-valuenow="' . $percentage . '"';
    echo 'aria-valuemin="0" aria-valuemax="100">';
    echo '<span class="' . $textColorClass . '">' . $percentage . '%</span>';
}

echo '</div>';
echo '</div>';

                            }
                            ?>
                    <div class="card-body pb-5 px-1 table-responsive">
                        <?php
                        if ($unitContentResult && mysqli_num_rows($unitContentResult) > 0) {
                            ?>
                                <table class="responsive-table table">
                                    
                                    <thead>
                                        <tr>
                                        <th class="text-dark resp-text"><i class="fa-solid fa-book ms-2  me-4"></i> Lesson Name</th>
                                            <th class="text-dark resp-text">Status</th>
                                            <th class="text-dark resp-text"class="resp-text">Play</th>
                                            <?php if (hasPermission('Edit Lesson', $_SESSION['permissions']) || hasPermission('Delete Lesson', $_SESSION['permissions'])) { ?>
                                                    <th class="text-dark resp-text">Actions</th>
                                           
                                                <th class="text-dark resp-text">Last Updated</th> <?php } ?>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php

                                        mysqli_data_seek($unitContentResult, 0);
                                        $lessonCounter = 1;
                                        while ($contentRow = mysqli_fetch_assoc($unitContentResult)) {
                                            $lesson_id_comp = $contentRow['lesson_id'];
                                            $completion_status = getCompletionStatus($lesson_id_comp, $_SESSION['user_tab_id'], $conn);
                                            $lessonClass = '';
                                            if ($completion_status === "completed" || $completion_status === "passed") {
                                                // Adding appropriate class based on completion status
                                                $lessonClass = 'lesson-done';
                                            }
                                            ?>
                                                <tr id="lesson_<?php echo $contentRow['lesson_id']; ?>">
                                                    <td class="text-secondary resp-text py-3 fw-bold text-nowrap w-50 <?php echo $lessonClass; ?>">
                                                        <?php if ($completion_status === "completed" || $completion_status === "passed"): ?>
                                                                <span class="text-secondary resp-text fw-bold me-3"><?php echo sprintf('%02d', $lessonCounter) ?>. </span>   <i class="fas fa-check-circle text-success me-2 fa-lg fa-xl fa-md fa-sm fa-xxl""></i>
                                            <?php else: ?>
                                                <span class="text-secondary resp-text fw-bold me-3"><?php echo sprintf('%02d', $lessonCounter) ?>. </span> 
                                                        <?php endif; ?>
                                                       <?php echo htmlspecialchars($contentRow['lesson_name']); ?>
                                                    </td>
                                                    <td class="fw-bold resp-text <?php echo $lessonClass; ?>">
                                                        <?php echo ucfirst($completion_status);

                                                        ?>
                                                    </td>
                                                    <td>
                                                    <?php if ($otp_status === "1") {
                                                        if ($role === 'learner') {
                                                            if ($otpExists) {
                                                                ?>
                        <a href="courses/lesson_content/<?php echo $contentRow['lesson_id']; ?>/<?php echo $unit_id; ?>/<?php echo urlencode($unit_name); ?>/<?php echo $language; ?>/<?php echo $course_id; ?>">
                         <i class="bi bi-play-btn fs-4"></i>
                        </a>
                <?php } else { ?>
                        <a><i class="fas fa-lock"></i></a>
                <?php }
                                                        } else {
                                                            ?>
                <a class="text-decoration-none d-flex align-items-center" href="courses/lesson_content/<?php echo $contentRow['lesson_id']; ?>/<?php echo $unit_id; ?>/<?php echo urlencode($unit_name); ?>/<?php echo $language; ?>/<?php echo $course_id; ?>">
                        <i class="bi bi-play-btn fs-4"></i>Play
                    </a><?php }
                                                    } else { ?><a class="text-decoration-none d-flex align-items-center" href="courses/lesson_content/<?php echo $contentRow['lesson_id']; ?>/<?php echo $unit_id; ?>/<?php echo urlencode($unit_name); ?>/<?php echo $language; ?>/<?php echo $course_id; ?>">
                 <i class="bi bi-play-btn fs-4"></i>Play
                </a><?php } ?>

                                                    </td>
                                                    <td>
                                                    <?php if (hasPermission('Edit Lesson', $_SESSION['permissions'])) { ?>
                                                                <a href="courses/edit_lesson/<?php echo $contentRow['lesson_id']; ?>/<?php echo $unit_id; ?>/<?php echo urlencode($unit_name); ?>/<?php echo $language; ?>/<?php echo $course_id; ?>"
                                                                    class="text-decoration-none">
                                                                    <i class="fas fa-pencil-alt"></i> Edit Lesson
                                                                </a> <?php } ?>
                                                            <?php if (hasPermission('Delete Lesson', $_SESSION['permissions'])) { ?>
                                                                <button class="btn text-danger fs-6  btn-sm delete-button" onclick="deleteLesson(<?php echo $contentRow['lesson_id']; ?>)">
                <i class="fas fa-trash"></i> Delete Lesson
            </button><?php } ?>

                                                
                                                    </td>
                                                    <?php if (hasPermission('Edit Lesson', $_SESSION['permissions']) || hasPermission('Delete Lesson', $_SESSION['permissions'])) { ?>
                                                        <td class="fw-bold text-dark">
                <span>Date: <?php echo date('F j, Y', strtotime($contentRow['created_at'])); ?></span><br>
                <span>Time: <?php echo date('g:i A', strtotime($contentRow['created_at'])); ?></span>
            </td><?php } ?>

                                                </tr>
                                                <?php
                                                $lessonCounter++;
                                        }
                                        ?>
                                      
                                    </tbody>
                                    
                                </table>
                                <?php
                        } else {
                            $sql_unit_name = "SELECT unit_name FROM units WHERE unit_id = $unit_id";
                            $exe = mysqli_query($conn, $sql_unit_name);
                            if ($exe && mysqli_num_rows($exe) > 0) {
                                $res = mysqli_fetch_assoc($exe);
                                $unit_name = $res['unit_name'];
                            } else {
                                $unit_name = "Unit";
                            }
                            echo '<div class="container">
                            <div class="alert alert-primary d-flex align-items-center" role="alert">
                                <div class="row">
                                    <div class="col-12 col-md-3 text-center mb-3 mb-md-0">
                                        <img src="assets/images/info.svg" alt="Favicon" class="img-fluid" width="100">
                                    </div>
                                    <div class="col-12 col-md-9">
                                        <div class="fs-5 fw-bold text-muted">
                                            No Lessons in ' . $unit_name . '<br><br>
                                            <span class="text-muted">Please verify your selected language on the home page. If you have chosen a language for which no lessons have been uploaded, you will not find any content here.</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>';



                        }
                        ?>
                    </div></div>
                </div>
            </div>
        </div>
    </div>
   
<!-- Modal for otp -->
<div class="modal fade" id="otpModal" tabindex="-1" role="dialog" aria-labelledby="otpModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="otpModalLabel">OTP Verification</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
              <div class="modal-body">
                <p>Please click on the Generate OTP to send the OTP to your registered mobile
                </p>
               
                <input  type="text" id="otpInput" class="form-control" placeholder="Enter OTP" required>

                <!-- <div class="mb-3" id="email_otp">
        <label for="useSessionEmail" class="form-label">Use Existing Email:</label>
        <input type="radio" id="otp_method" name="otp_method" value="session" checked>
        <label for="otp_method" class="form-label">Use New Email:</label>
        <input type="radio" id="otp_method" name="otp_method" value="new">
        <label for="otp_method" class="form-label">Use Phone Number:</label>
        <input type="radio" id="otp_method" name="otp_method" value="mob_num">

    <div id="email_input">
        <input type="email" id="emailInput" class="form-control" placeholder="Enter email to use for OTP">
    </div>
       
    </div> -->
                <button id="generateOtpButton" class="btn btn-primary mt-2">
                    Generate OTP
                    <span id="timer"></span>
                </button>     
        <button class="btn mt-2 btn-info text-white" id="instructionsButton">
    Help <i class="fa-solid ms-1 fa-question"></i>
</button>
                <div id="otpSentMessage" style="margin-top: 10px;"></div>
                 <!-- Email input -->
    

    <!-- Radio buttons for email selection -->
   
            </div>
            <div class="modal-footer">
            <button type="button" id="verify" class="btn btn-success">Verify</button>
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="instructionsModal" tabindex="-1" role="dialog" aria-labelledby="instructionsModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
               
                <ol>
                      <li>Click on the Generate OTP.</li>
                    <br>
                    <li>Check your Message Inbox on your Mobile.</li>
                    <br>
                    <li>Note the OTP number, which is a 6-digit code.</li>
                    <br>
                    <li>Type the OTP number into the input box and click the "Verify" button.</li>
                </ol>
            </div>
            <div class="modal-footer">
           
               <button type="button" id="instructionsModalClose" class="btn btn-secondary">Ok</button>
            </div>
        </div>
    </div>
</div>


<script>

$(document).ready(function () {
    // const otp_method = $('input[name=otp_method]:checked').val();
    // $('#email_input').show();
    // $('input[name=otp_method]').change(function () {
       
    //     if (otp_method === 'new' && otp_method !== 'mob_num') {
    //         $('#email_input').show(); 
    //     } else {
    //         $('#email_input').hide(); 
    //     }
    // });

    // $('#email_otp').show();
            
    <?php if ($role === 'learner' && !$otpExists && $otp_status === "1") { ?>
        showOtpInputPopup();
    <?php } ?>
    // Event listener for the "Instructions" button click
    $('#instructionsButton').on('click', function () {
        // Show the instructions modal
        $('#instructionsModal').modal('show');

        $('#otpModal').modal('hide');
    });

    // Event listener for the instruction modal being hidden
    $('#instructionsModalClose').on('click', function () {
        // Show the OTP modal when the instruction modal is closed
        $('#otpModal').modal('show');
        $('#instructionsModal').modal('hide');

    });
    
   $('.fa-lock').click(function () {
        Swal.fire({
            title: 'OTP Verification',
            text: 'Please Complete the OTP Verification to unlock Lessons !',
            icon: 'warning'
        });
    });
    $('#otp').click(function () {
        $('#otpModal').modal('show');
    });

// Initialize countdownInterval outside the function
let countdownInterval;

// Function to show the OTP input modal
function showOtpInputPopup() {
    // Show the modal
    $('#otpModal').modal('show');

    // Handle the custom button click
    $('#generateOtpButton').on('click', function () {
        const timerElement = $('#timer');
        const otpSentMessage = $('#otpSentMessage');

        $(this).prop('disabled', true);
        otpSentMessage.text('OTP Sent'); // Display OTP sent message
        otpSentMessage.css('color', 'green');

        // Start the countdown timer
        let secondsLeft = 120;
        countdownInterval = setInterval(function () {
            const minutes = Math.floor(secondsLeft / 60);
            const seconds = secondsLeft % 60;
            timerElement.text(` ${minutes}:${seconds < 10 ? '0' : ''}${seconds}`);

            if (secondsLeft <= 0) {
                clearInterval(countdownInterval);
                timerElement.text('');
                $('#generateOtpButton').prop('disabled', false);
                otpSentMessage.text('');
                $('#generateOtpButton').text('Generate OTP');
            }
            secondsLeft--;
        }, 1000);

   
     
            sendOTP();
        
    });
}

$('#verify').on('click', function () {
        const otp = $('#otpInput').val(); 
        sendOTPToServer(otp); 
    });

    function sendOTPToServer(otp) {
        $.ajax({
            url: 'courses/validate_otp.php',
            type: 'POST',
            dataType: 'json',
            data: JSON.stringify({ otp: otp, unit_id: '<?php echo $unit_id ?>' }),
            contentType: 'application/json',
            success: function (data) {
                // Handle the success response
                if (data.valid) {
                    // OTP is valid, change the button to play icon
                    const lessonId = data.lesson_id;
                    Swal.fire('Success!', 'OTP is valid. You can now access the lessons.', 'success').then(function () {
                        // Refresh the page
                        window.location.reload();
                    });
                    insertDataIntoTable(<?php echo $unit_id; ?>);
                } else {
                    // Invalid OTP, show an error message
                    Swal.fire('Error', 'Invalid OTP. Please try again.', 'error');

                    // Display the error message received from the server (if available)
                    if (data.error) {
                        console.error("Server Error:", data.error);
                    }
                }
            },
            error: function (xhr, status, error) {
                // Handle AJAX request errors here
                console.error("AJAX Error:", error);
                Swal.fire('Error', 'An error occurred while processing your request. Please try again later.', 'error');
            }
        });
    }

    function sendOTP() {
        $.ajax({
            type: 'POST',
            url: 'courses/send_otp.php',
            data: { mob_num: '<?php echo $_SESSION['mob_num']; ?>' },
            success: function (response) {
                // Your success handling code
            },
            error: function (xhr, status, error) {
                console.error(xhr.responseText);
                $('#error-message').text('Failed to send OTP. Please try again later.');

                clearInterval(countdownInterval); // Clear the interval on error
                $('#timer').text('');
                $('#otpSentMessage').text('');
                $('#generateOtpButton').prop('disabled', false);
                $('#generateOtpButton').text('Generate OTP');
                $('#generateOtpButton').css('background-color', '');
                $('#generateOtpButton').css('color', '');
            }
        });
    }

    function sendOTPViaEmail(email) {
    $.ajax({
        type: 'POST',
        url: 'courses/send_otp.php',
        data: { email: email }, // Send email as part of an object
        success: function (response) {
            if (response === 'OTP Sent') {
                // Handle success
                console.log('OTP sent successfully');
            } else {
                // Handle unexpected response
                console.error('Unexpected response: ' + response);
            }
        },
        error: function (xhr, status, error) {
            console.error('AJAX Error: ' + xhr.responseText);
            $('#error-message').text('Failed to send OTP. Please try again later.');

            clearInterval(countdownInterval); // Clear the interval on error
            $('#timer').text('');
            $('#otpSentMessage').text('');
            $('#generateOtpButton').prop('disabled', false);
            $('#generateOtpButton').text('Generate OTP');
            $('#generateOtpButton').css('background-color', '');
            $('#generateOtpButton').css('color', '');
        }
    });
}


    function insertDataIntoTable(unit_id) {
        $.ajax({
            url: 'courses/insert_otp_db.php',
            type: 'POST',
            data: {
                unit_id: unit_id,
            },
            success: function (response) {
                // Handle the success response from the server if needed
                console.log("Data inserted successfully:", response);
                // checkOtpExistence(<?php echo $unit_id; ?>, <?php echo $_SESSION['user_tab_id']; ?>);
                // Check if the server indicated success
                if (response.success) {
                    // Handle success
                } else {
                    // Data insertion failed, you can handle the error
                    // For example, display an error message to the user
                    // alert("Data insertion failed: " + response.message);
                }
            },
            error: function (xhr, status, error) {
                // Handle AJAX request errors here
                console.error("AJAX Error:", error);
                // Display an error message to the user if desired
                alert("An error occurred while inserting data.");
            }
        });
    }
});
function deleteLesson(lessonId) {

    Swal.fire({
        title: 'Are you sure?',
        text: 'You will not be able to recover this Lesson!',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Yes, delete it!'
    }).then((result) => {
        if (result.isConfirmed) {
            // Send AJAX request to delete the lesson
            $.ajax({
                type: 'POST',
                url: 'courses/delete_lesson.php',
                data: { lesson_id: lessonId }, // Use 'lesson_id' to match the parameter in your PHP script
                success: function (response) {
                    if (response.trim() === 'success') {
                     
                        $('#lesson_' + lessonId).remove();
                        Swal.fire({
                            icon: 'success',
                            title: 'Deleted!',
                            text: 'The lesson has been deleted successfully.',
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