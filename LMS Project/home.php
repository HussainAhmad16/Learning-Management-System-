<?php
// error_reporting(E_ALL);
// ini_set('display_errors', 1);
session_start();
include_once ("includes/head.php");
include_once ("includes/authentication.php");
?>
<link rel="stylesheet" href="assets/css/home.css">
<link rel="stylesheet" href="certificates/achievement_hover.css">
</head>
<?php
// here the user is being redirected from units page when the units progress is 100% so the code of progress update is written here and then redirect back to the units page
if (isset($_GET['returnPage']) && !isset($_SESSION['redirected_from_home'])) {
    $returnPage = $_GET['returnPage'];
    if (!empty($returnPage) && $returnPage !== 'home') {
        echo '<script>window.location.href = "' . htmlspecialchars($returnPage) . '";</script>';
        $_SESSION['redirected_from_home'] = true;
        exit;
    }
}
?>

<style>
    .enrolled-courses {
        list-style: none;
        padding: 0;
    }

    .enrolled-courses li {
        margin-bottom: 10px;
    }

    .enrolled-courses li a {
        display: block;
        padding: 10px;
        background-color: #f8f9fa;
        border-radius: 5px;
        text-decoration: none;
        color: #333;
        transition: background-color 0.3s ease, color 0.3s ease;
    }

    .enrolled-courses li a:hover {
        background-color: lightgrey;
     
    }


    .achievements-button {
        background-color: #007bff;
        /* Button background color */
        color: #fff;
        /* Text color */
        border: none;
        /* Remove border */
        padding: 10px 20px;
        /* Adjust padding as needed */
        border-radius: 5px;
        
        text-decoration: none;
        transition: background-color 0.3s ease, color 0.3s ease;
        z-index: 999;
    }

    .achievements-button:hover {
        background-color: #0056b3;
        /* Background color on hover */
        color: #fff;
        /* Text color on hover */
    }

    .no-courses-message {
        text-align: center;
        background-color: #f7f7f7;
        padding: 20px;
        border: 1px solid #ccc;
        border-radius: 5px;
    }

    .no-courses-message p {
        font-size: 18px;
        color: #333;
    }
    .course-item {
    padding: 10px;
    border-bottom: 1px solid #ccc;
}

.course-link {
    display: flex;
    align-items: center;
    cursor: pointer;
}

.course-name {
    flex-grow: 1;
    margin-right: 10px;
}

.start-button {
    background-color: #007bff; /* Adjust button color */
    color: #fff;
    padding: 8px 12px;
    border-radius: 5px;
    cursor: pointer;
}
</style>

<body>
    <?php
    include ("includes/navbar.php"); ?>


    <div  id="user-content-main" class="resp-margin-top container-fluid">
        <div class="confetti">
            <div class="confetti-piece"></div>
            <div class="confetti-piece"></div>
            <div class="confetti-piece"></div>
            <div class="confetti-piece"></div>
            <div class="confetti-piece"></div>
            <div class="confetti-piece"></div>
            <div class="confetti-piece"></div>
            <div class="confetti-piece"></div>
            <div class="confetti-piece"></div>
            <div class="confetti-piece"></div>
            <div class="confetti-piece"></div>
            <div class="confetti-piece"></div>
            <div class="confetti-piece"></div>
        </div>
        <div class="mb-2 d-flex justify-content-between">
            <?php include ('includes/language.php');  ?>
            <div class="text-center my-3">
                <a href="certificates/certificate_page" class="btn resp-text-sub-head btn-primary achievements-button" type="button">
                    <i class="fas fa-trophy"></i> Achievements
                </a>
            </div>


        </div>

        <div class="row">
            <div class="col-md-5">
                <!-- Enrolled Courses Section -->
                <div class="card">
                    <div class="card-head web-color p-3 text-white">
                        <span class="card-title resp-text-head"><i class="fas  me-2  fa-book-open"></i> Enrolled
                            Courses</span>
                        <?php
                        // echo '<pre>';
// print_r($_SESSION['api_response'].$_SESSION['branch']);
// echo '</pre>';
                        ?>
                    </div>
                   <div class="card-body">
    <ul class="enrolled-courses">
        <?php
        // Fetch enrolled courses for the user
        $user_tab_id = $_SESSION['user_tab_id'];
        $enrolledCoursesQuery = "SELECT courses.course_id, courses.course_name FROM assigned_courses
        INNER JOIN courses ON assigned_courses.course_id = courses.course_id
        WHERE assigned_courses.user_tab_id = '$user_tab_id'";
        $enrolledCoursesResult = mysqli_query($conn, $enrolledCoursesQuery);

        if (mysqli_num_rows($enrolledCoursesResult) > 0) {
            while ($row = mysqli_fetch_assoc($enrolledCoursesResult)) {
                $course_id = $row['course_id'];
                $_SESSION['course_id']=$course_id;
                $course_name = htmlspecialchars($row['course_name']);
                echo '<li class="course-item">
                    <a href="courses/units/' . $row['course_id'] . '/' . $selectedLanguage . '" class="card-link text-decoration-none text-nowrap fw-bold d-flex align-items-center resp-text justify-content-between course-link">
                        <span class="course-name">' . $row['course_name'] . '</span>
                        <span class="start-button">Start <i class="fas ms-1 fa-play"></i></span>
                    </a>
                </li>';
            }
        } else {
            // No enrolled courses, display a styled message
            echo '<div class="no-courses-message">
                <p class="fw-bold">Oops! It seems you haven\'t enrolled in any courses yet.</p>
                <p class="fw-bold text-secondary ">If you are not in a contract, please contact management to enroll you in a course.</p>
            </div>';
        }
        ?>
    </ul>
</div>
                </div>
            </div>
            <div class="col-md-7 mt-4 mt-lg-0 mt-xl-0 mt-md-0">
                <!-- Course Progress Section -->
                <div class="card">
                    <div class="card-head web-color p-3 text-white">
                        <span class="card-title resp-text-head"><i class="fas fa-chart-line"></i> Overall Progress</span>
                    </div>
                    <div class="card-body">
                        <?php
                        
                        // Calculate and display overall course progress
                        $user_tab_id = $_SESSION['user_tab_id'];
                        $enrolledCoursesQuery = "SELECT courses.course_id,courses.certificate_status, courses.course_name FROM assigned_courses
                                INNER JOIN courses ON assigned_courses.course_id = courses.course_id
                                WHERE assigned_courses.user_tab_id = ?";
                        $stmt = $conn->prepare($enrolledCoursesQuery);
                        $stmt->bind_param("i", $user_tab_id);
                        $stmt->execute();
                        $enrolledCoursesResult = $stmt->get_result();

                        function calculateCourseProgress($conn, $courseId, $userId)
                        {
                            $sql = "SELECT COUNT(*) AS total_units FROM units WHERE course_id = ?";
                            $stmt = $conn->prepare($sql);
                            $stmt->bind_param("i", $courseId);
                            $stmt->execute();
                            $result = $stmt->get_result();

                            if ($result->num_rows > 0) {
                                $row = $result->fetch_assoc();
                                $totalUnits = $row['total_units'];
                            } else {
                                $totalUnits = 0;
                            }

                            $sql = "SELECT COUNT(*) AS completed_units FROM completed_units WHERE user_tab_id = ? AND unit_id IN (SELECT unit_id FROM units WHERE course_id = ?)";
                            $stmt = $conn->prepare($sql);
                            $stmt->bind_param("ii", $userId, $courseId);
                            $stmt->execute();
                            $result = $stmt->get_result();

                            if ($result->num_rows > 0) {
                                $row = $result->fetch_assoc();
                                $completedUnits = $row['completed_units'];
                            } else {
                                $completedUnits = 0;
                            }


                            if ($totalUnits > 0) {
                                $courseProgress = ($completedUnits / $totalUnits) * 100;
                            } else {
                                $courseProgress = 0;
                            }

                            return $courseProgress;
                        }
                        

                        $overallProgress = 0;
                        $numCourses = 0;

                        while ($row = $enrolledCoursesResult->fetch_assoc()) {
                            $course_id = $row['course_id'];
                            $certificate_status = $row['certificate_status'];
                            global $certifate_status;
                            $courseProgress = calculateCourseProgress($conn, $course_id, $user_tab_id);
                            $overallProgress += $courseProgress;
                            $numCourses++;
                            if ($courseProgress == 100) {
                                $completedCourses[] = $course_id;
                            }
                        }

                        if ($numCourses > 0) {
                            $overallProgress = $overallProgress / $numCourses;
                        } else {
                            $overallProgress = 0;
                        }

                        if ($overallProgress == 100) {

                            // function for last lecture update 
                          include('courses/lecture_update_server.php');
                
update_lectures($conn);
                        

                            // Certificate Section---------------------------------------
                            $user_id = $_SESSION['user_tab_id'];

                            foreach ($completedCourses as $completedCourse) {
                                $checkCompletionQuery = "SELECT certificate_path FROM completed_courses WHERE user_tab_id = ? AND course_id = ?";
                                $stmt = $conn->prepare($checkCompletionQuery);
                                $stmt->bind_param("ii", $user_id, $completedCourse);
                                $stmt->execute();
                                $result = $stmt->get_result();

                                if ($result->num_rows == 0) {


                                    if ($certificate_status === 1) {
                                        include ('certificates/certificate_generate.php');
                                    }

                                    $insertCompletionQuery = "INSERT INTO completed_courses (user_tab_id, course_id, created_at, certificate_path) VALUES (?, ?, NOW(), ?)";
                                    $stmt = $conn->prepare($insertCompletionQuery);
                                    $stmt->bind_param("iis", $user_id, $completedCourse, $certificate_path);
                                    $stmt->execute();
                                } elseif ($certificate_status != 0 && $certificate_status === 1) {
                                    $row = $result->fetch_assoc();
                                    if (empty($row['certificate_path'])) {
                                        include ('certificates/certificate_generate.php'); // Ensure $certificate_path is defined in certificate_generate.php
                        
                                        $updateCompletionQuery = "UPDATE completed_courses SET certificate_path = ? WHERE user_tab_id = ? AND course_id = ?";
                                        $stmt = $conn->prepare($updateCompletionQuery);
                                        $stmt->bind_param("sii", $certificate_path, $user_id, $completedCourse);
                                        $stmt->execute();
                                    }
                                }
                            }

                        }

                        if ($overallProgress < 25) {
                            $progressClass = 'bg-danger';
                        } elseif ($overallProgress < 50) {
                            $progressClass = 'bg-warning';
                        } elseif ($overallProgress < 75) {
                            $progressClass = 'bg-info';
                        } else {
                            $progressClass = 'bg-success';
                        }
                        echo '<span class="resp-text-sub-head">'.$_SESSION['category'].'</span>';
                        ?>

                        <div class="progress resp-text-sub-head">
                            <div class="progress-bar resp-text-sub-head <?php echo $progressClass; ?> progress-bar-striped progress-bar-animated"
                                role="progressbar" style="width: <?php echo $overallProgress; ?>%;"
                                aria-valuenow="<?php echo $overallProgress; ?>" aria-valuemin="0" aria-valuemax="100">
                                <span class=" resp-text-sub-head  progress-text">
                                    <?php echo number_format($overallProgress, 2); ?>%
                                </span>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
    </div>


    <script>
        document.addEventListener('DOMContentLoaded', function () {
            <?php
            if (isset($_SESSION['showLoginAlert']) && $_SESSION['showLoginAlert'] === true) {
                echo "showLoggedInAlert();";
                unset($_SESSION['showLoginAlert']); // Unset the alert flag
            }
            ?>
        });


        function showLoggedInAlert() {
            const Toast = Swal.mixin({
                toast: true,
                position: 'bottom-end',
                background: '#4477CE',
                color: 'white',
                showConfirmButton: false,
                timer: 3000,
                timerProgressBar: true,
                didOpen: (toast) => {
                    toast.addEventListener('mouseenter', Swal.stopTimer)
                    toast.addEventListener('mouseleave', Swal.resumeTimer)
                }
            })

            Toast.fire({
                icon: 'success',
                title: 'Signed in successfully'
            })
        }

        // Get the button and the confetti container
        const button = document.querySelector('.achievements-button');
        const confettiContainer = document.querySelector('.confetti');

        // Function to show the confetti animation
        function showConfetti() {
            confettiContainer.style.display = 'flex'; // Display the confetti container

            // Add a class to start the animation (you can define this class in your CSS)
            confettiContainer.classList.add('start-confetti');
        }

        // Function to hide the confetti animation
        function hideConfetti() {
            // Remove the class to stop the animation
            confettiContainer.classList.remove('start-confetti');

            // Delay hiding the container to allow the animation to finish
            setTimeout(() => {
                confettiContainer.style.display = 'none'; // Hide the confetti container
            }, 3000); // Adjust the time to match your animation duration
        }

        // Add event listeners for hovering over the button
        button.addEventListener('mouseenter', showConfetti);
        button.addEventListener('mouseleave', hideConfetti);





    </script>
    <?php include_once ('includes/footer.php') ?>
</body>



</html>