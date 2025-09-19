<?php
// error_reporting(E_ALL);
// ini_set('display_errors', 1);
session_start();
include_once("../includes/head.php");
include_once("../includes/authentication.php");
?>
</head>
<?php
$sql = "SELECT course_id, course_name, course_image FROM courses";
$result = $conn->query($sql);

$user_details = null;

if (isset($_GET['search'])) {
    $search = $_GET['search'];
    // user details based on the search input
    $query = "SELECT * FROM users WHERE registration_number = '$search' OR name LIKE '%$search%'";
    $user_result = mysqli_query($conn, $query);
} elseif (isset($_GET['id'])) {
    $id = $_GET['id'];
    // user details based on the received ID
    $query = "SELECT * FROM users WHERE tab_id = '$id'";
    $user_result = mysqli_query($conn, $query);

    if ($user_result && mysqli_num_rows($user_result) > 0) {
        $user_details = mysqli_fetch_assoc($user_result); // Store user details
    }
}
// Fetching assigned courses for the current user
// Define a function to fetch assigned courses
function getAssignedCourses($conn, $user_tab_id) {
    $assignedCourses = array();
    $assignedCoursesQuery = "SELECT course_id FROM assigned_courses WHERE user_tab_id = $user_tab_id";
    $assignedCoursesResult = $conn->query($assignedCoursesQuery);
    while ($row = $assignedCoursesResult->fetch_assoc()) {
        $assignedCourses[] = $row['course_id'];
    }
    return $assignedCourses;
}
?>
<html>
<body>
    <?php include_once("../includes/navbar.php");?>
    <div class="container-fluid ms-auto w-100" style="margin-top: 100px;">
 <a href="<?php
  echo isset($_SESSION['last_visited_page']) && ($_SESSION['last_visited_page'] === 'courses') 
    ? 'courses' 
    : 'users/users'; ?>"
  class="btn text-nowrap px-2 px-md-3 mx-2 mb-2">
  <i class="fa-solid fa-arrow-right-from-bracket me-1 fa-flip-horizontal"></i>Go Back
</a>


        <center>
            <hr style="width: 88%;">
        </center>
        <?php if (!$user_details) { ?>
            <div class="row justify-content-center">
                <div class="col-md-6">
                    <div class="col-md-12">
                        <form method="GET" class="mb-3" id="searchForm">
                            <?php
                            $users_for_suggestion = array();
                            $query_for_suggestion = "SELECT registration_number, name FROM users";
                            $result_for_suggestion = mysqli_query($conn, $query_for_suggestion);

                            while ($row_for_suggestion = mysqli_fetch_assoc($result_for_suggestion)) {
                                $users_for_suggestion[] = $row_for_suggestion;


                            }
                            ?>
                            <datalist id="userList">
                                <?php foreach ($users_for_suggestion as $user_for_suggestion): ?>
                                    <option
                                        value="<?php echo htmlspecialchars($user_for_suggestion['registration_number']); ?>">
                                        <?php echo htmlspecialchars($user_for_suggestion['name']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </datalist>
                            <div class="input-group mb-3">
                                <input type="text" class="form-control" name="search"
                                    placeholder="Type User Name or Registration Number To Assign Him/Her a course"
                                    aria-label="Search" id="searchInput" required
                                    value="<?php echo isset($_GET['search']) ? $_GET['search'] : ''; ?>" list="userList">
                                <div class="input-group-append">
                                    <button style="border-radius: 0px 3px 3px 0px; background-color: #4477CE !important;"
                                        class="btn text-white p-3" type="submit"><i class="fas fa-search"></i></button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

        <?php } ?>
        <?php if ($user_details) { 
             $user_tab_id = $user_details['tab_id'];
    $assignedCourses = getAssignedCourses($conn, $user_tab_id);?>
            <div class="row justify-content-center">
                <div class="col-md-6 col-12">
                    <div class="card mb-3">
                        <div class="card-header web-color text-white">
                            <h3 class="card-title">Assign Course - User Details</h3>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-4">
                                    <p class="font-weight-bold">Name:</p>
                                    <p class="font-weight-bold">Registration Number:</p>
                                       <p class="font-weight-bold">Learning Permit:</p>
                                  
                                    <p class="font-weight-bold">Mobile Number:</p>
                                    <!-- <p class="font-weight-bold">Status:</p> -->
                                    <p class="font-weight-bold">Sign In ID:</p>
                                </div>
                 
                                <div class="col-8">
                                    <p>
                                        <?php echo $user_details['name']; ?>
                                    </p>
                          
                                    <p>
                                        <?php echo $user_details['registration_number']; ?>
                                    </p>
                                    <p>
                                        <?php echo $user_details['learning_permit']; ?>
                                    </p>
                                    <p>
                                        <?php echo $user_details['mob_num']; ?>
                                    </p>
                                     <p>
                                  
                                    </p>
                                    <!-- <p>
                                        <?php echo $user_details['status']; ?>
                                    </p> -->
                                    <p>
                                    <?php echo $user_details['registration_number']; ?>
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="my-2 text-end">
                        <button id="confirmButton" type="submit" class="btn web-button text-white mt-3"><i
                                class="fas fa-check"></i>
                            Confirm</button>
                    </div>
                </div>
            </div>
        </div>
        <form method="POST" action="courses/assign_server.php" id="assignmentForm">
            <input type="hidden" name="user_id" value="<?php echo $user_details['tab_id']; ?>">
            <input type="hidden" name="assigned_courses" id="assignedCoursesInput">
            <!-- Hidden input for assigned course IDs -->
            <div class="card mx-2 mx-md-5">
                <div class="text-white p-2 card-header web-color">
                    <span>Select Course</span>
                </div>
                <div class="d-flex card-body p-2 p-md-5 flex-wrap">
                    <?php
                    // Fetch assigned course IDs to check their status
                    $assignedCourseIds = array_flip($assignedCourses);
                    while ($row = $result->fetch_assoc()) {
                        $course_id = $row['course_id'];
                        $courseName = $row['course_name'];
                        $courseImage = $row['course_image'];

                        // Check if the course is assigned
                        $isAssigned = isset($assignedCourseIds[$course_id]);
                        $badgeClass = $isAssigned ? 'badge bg-success' : 'badge bg-secondary';
                        $badgeText = $isAssigned ? 'Assigned' : 'Unassigned';
                        $badgeTextColor = $isAssigned ? 'text-white' : '';
                        ?>
                        <div class="col-12 col-md-6 col-lg-4 col-xl-3 mb-3">
                            <div class="card m-2 h-100" id="card-<?php echo $course_id; ?>">
                                <img src="courses/<?php echo $courseImage; ?>" alt="Course Image" class="card-img-top"
                                    style="height: 200px; object-fit: cover;">
                                <div class="card-body">
                                    <h5 class="card-title">
                                        <?php echo $courseName; ?>
                                    </h5>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="assigned_courses[]"
                                            value="<?php echo $course_id; ?>" id="course-<?php echo $course_id; ?>" <?php echo $isAssigned ? 'checked disabled' : ''; ?>>
                                        <label class="form-check-label" for="course-<?php echo $course_id; ?>">Assign
                                            Course</label>
                                    </div>
                                </div>
                                <div class="card-footer">
                                    <span id="course-<?php echo $course_id; ?>-Status"
                                        class="<?php echo $badgeClass . ' ' . $badgeTextColor; ?>">
                                        <?php echo $badgeText; ?>
                                    </span>
                                </div>
                            </div>
                        </div>

                        <script>
                            // click event listener to the card for unassigned courses
                            <?php if (!$isAssigned) { ?>
                                $(document).ready(function () {
                                    $('#card-<?php echo $course_id; ?>').click(function () {
                                        var checkbox = $(this).find('input[type="checkbox"]');
                                        checkbox.prop('checked', !checkbox.prop('checked'));
                                    });
                                });
                            <?php } ?>
                        </script>

                    <?php } ?>
                </div>
            </div>
        </form>
    <?php } else {
            ?>







        <div class="row justify-content-center">
            <?php if (isset($_GET['search']) && $user_result && mysqli_num_rows($user_result) > 0) {
                 $user_details = mysqli_fetch_assoc($user_result);
                 $user_tab_id = $user_details['tab_id'];
                 $assignedCourses = getAssignedCourses($conn, $user_tab_id);
                ?>
                <div class="col-md-6 col-12">
                    <div class="card mb-3">
                        <div class="card-header web-color text-white">
                            <h3 class="card-title">Assign Course - User Details</h3>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-4">
                                    <p class="font-weight-bold">Name:</p>
                                    <p class="font-weight-bold">Email:</p>
                                    <p class="font-weight-bold">Registration Number:</p>
                                    <p class="font-weight-bold">Learning Permit:</p>
                                    <p class="font-weight-bold">Nationality:</p>
                                    <p class="font-weight-bold">Status:</p>
                                    <p class="font-weight-bold">Sign In ID:</p>
                                </div>
                                <div class="col-8">
                                    <p>
                                        <?php echo $user_details['name']; ?>
                                    </p>
                                    <p>
                                        <?php echo $user_details['email']; ?>
                                    </p>
                                    <p>
                                        <?php echo $user_details['registration_number']; ?>
                                    </p>
                                    <p>
                                        <?php echo $user_details['learning_permit']; ?>
                                    </p>
                                    <p>
                                        <?php echo $user_details['nationality']; ?>
                                    </p>
                                    <p>
                                        <?php echo $user_details['status']; ?>
                                    </p>
                                    <p>
                                    <?php echo $user_details['registration_number']; ?>
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="my-2 text-end">
                        <button id="confirmButton" type="submit" class="btn web-button text-white mt-3"><i
                                class="fas fa-check"></i>
                            Confirm</button>
                    </div>
                </div>
            </div>

            </div>

            <form method="POST" action="courses/assign_server.php" id="assignmentForm">
            <input type="hidden" name="user_id" value="<?php echo $user_details['tab_id']; ?>">
            <input type="hidden" name="assigned_courses" id="assignedCoursesInput">
            <!-- Hidden input for assigned course IDs -->
            <div class="card mx-2 mx-md-5">
                <div class="text-white p-2 card-header web-color">
                    <span>Select Course</span>
                </div>
                <div class="d-flex card-body p-2 p-md-5 flex-wrap">
                    <?php
                    // Fetch assigned course IDs to check their status
                    $assignedCourseIds = array_flip($assignedCourses);
                    while ($row = $result->fetch_assoc()) {
                        $course_id = $row['course_id'];
                        $courseName = $row['course_name'];
                        $courseImage = $row['course_image'];

                        // Check if the course is assigned
                        $isAssigned = isset($assignedCourseIds[$course_id]);
                        $badgeClass = $isAssigned ? 'badge bg-success' : 'badge bg-secondary';
                        $badgeText = $isAssigned ? 'Assigned' : 'Unassigned';
                        $badgeTextColor = $isAssigned ? 'text-white' : '';
                        ?>
                        <div class="col-12 col-md-6 col-lg-4 col-xl-3 mb-3">
                            <div class="card m-2 h-100" id="card-<?php echo $course_id; ?>">
                                <img src="courses/<?php echo $courseImage; ?>" alt="Course Image" class="card-img-top"
                                    style="height: 200px; object-fit: cover;">
                                <div class="card-body">
                                    <h5 class="card-title">
                                        <?php echo $courseName; ?>
                                    </h5>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="assigned_courses[]"
                                            value="<?php echo $course_id; ?>" id="course-<?php echo $course_id; ?>" <?php echo $isAssigned ? 'checked disabled' : ''; ?>>
                                        <label class="form-check-label" for="course-<?php echo $course_id; ?>">Assign
                                            Course</label>
                                    </div>
                                </div>
                                <div class="card-footer">
                                    <span id="course-<?php echo $course_id; ?>-Status"
                                        class="<?php echo $badgeClass . ' ' . $badgeTextColor; ?>">
                                        <?php echo $badgeText; ?>
                                    </span>
                                </div>
                            </div>
                        </div>

                        <script>
                            // click event listener to the card for unassigned courses
                            <?php if (!$isAssigned) { ?>
                                $(document).ready(function () {
                                    $('#card-<?php echo $course_id; ?>').click(function () {
                                        var checkbox = $(this).find('input[type="checkbox"]');
                                        checkbox.prop('checked', !checkbox.prop('checked'));
                                    });
                                });
                            <?php } ?>
                        </script>

                    <?php } ?>
                </div>
            </div>
        </form>

    <?php } }?>






    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const confirmButton = document.getElementById("confirmButton");
            const assignmentForm = document.getElementById("assignmentForm");
            const assignedCoursesInput = document.getElementById("assignedCoursesInput");

            const selectedCourses = [];

            confirmButton.addEventListener("click", function () {
                assignedCoursesInput.value = JSON.stringify(selectedCourses);
                assignmentForm.submit();
            });

            <?php
            while ($row = $result->fetch_assoc()) {
                $course_id = $row['course_id'];
                echo "const courseCheckbox$course_id = document.getElementById('course-$course_id');\n";
                echo "courseCheckbox$course_id.addEventListener('change', function() {\n";
                echo "  if (this.checked) {\n";
                echo "    selectedCourses.push('$course_id');\n";
                echo "  } else {\n";
                echo "    const index = selectedCourses.indexOf('$course_id');\n";
                echo "    if (index !== -1) {\n";
                echo "      selectedCourses.splice(index, 1);\n";
                echo "    }\n";
                echo "  }\n";
                echo "});\n";
            }
            ?>
        });

        <?php
        if (isset($_SESSION['course_assigned']) && $_SESSION['course_assigned'] === "Assignment Success") {
            echo 'Swal.fire({
            icon: "success",
            title: "Course Assigned",
            text: "The courses have been successfully assigned!",
        });';
            unset($_SESSION['course_assigned']);
        }

        if (isset($_SESSION['course_assigned']) && $_SESSION['course_assigned'] === "Assignment Failed") {
            echo 'Swal.fire({
            icon: "error",
            title: "Assignment Failed",
            text: "Failed to assign the courses. Please try again.",
        });';
            unset($_SESSION['course_assigned']);
        }

        if (isset($_SESSION['course_assigned']) && strpos($_SESSION['course_assigned'], "Assignment Failed: Course") !== false) {
            $messageParts = explode("'", $_SESSION['course_assigned']);
            $courseName = $messageParts[1];
            echo 'Swal.fire({
            icon: "info",
            title: "Assignment Failed",
            text: "The course \'' . $courseName . '\' is already assigned.",
        });';
            unset($_SESSION['course_assigned']);
        }

        ?>
    </script>



</body>

</html>