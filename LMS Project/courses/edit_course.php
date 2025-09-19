<?php
session_start();
include_once("../includes/head.php");
include_once("../includes/authentication.php");
?>
<link rel="stylesheet" href="assets/css/edit_course.css">
</head>
<?php
if (isset($_GET['course_id'])) {
    $course_id = $_GET['course_id'];

    // Fetch course details from the database based on the course_id
    $sql = "SELECT * FROM courses WHERE course_id = $course_id";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $course = $result->fetch_assoc();
    } else {
        // Course not found
        echo "Course not found.";
        exit;
    }
} else {
    // Course ID not specified
    echo "Course ID not specified.";
    exit;
}
$_SESSION['back_to'] = 'courses/courses';
?>



<body>
    <?php include_once("../includes/navbar.php"); ?>
<div id="content">
    <div style="margin-top: 100px;" class="container-fluid mb-5">
        <center>
<hr style="width: 88%;">
</center>
<div class="container">


</div>
        <div class="container">

            <div class="card">
                <div style="background-color:#4477CE;"
                    class="card-header  text-white d-flex justify-content-between align-items-center">
                    <h2 class="fs-6">Edit Course</h2>
                     <a href="courses/units/<?php echo $course_id ?>/<?php echo $_SESSION['selected_language']; ?>"
   class="add-course-link fs-6">
    <i class="fas fa-book me-2"></i>Units
</a>

<?php   $_SESSION['source'] = 'edit_course'; ?>
<?php if (hasPermission('Add Unit', $_SESSION['permissions'])) { ?>
                    <a href="courses/add_unit/<?php echo $course_id; ?>" class="add-course-link fs-6">
    <i class="fas fa-plus-circle me-2"></i>Add Unit <?php } ?>
</a>

                </div>
                <div class="p-5 card-body">
                    <form action="update_course.php" method="post">
                        <!-- Input fields with course details -->
                        <input type="hidden" name="course_id" value="<?php echo $course['course_id']; ?>">

                        <div class="mb-3">
                            <label for="course_image" class="form-label">Course Image:</label>
                            <img src="courses/<?php echo $course['course_image']; ?>" type="text" id="course_image"
                                name="course_image" class="form-control w-25" required>
                        </div>
                        <div class="mb-3">
                            <label for="course_name" class="form-label">Course Name:</label>
                            <input type="text" id="course_name" name="course_name" class="form-control"
                                value="<?php echo $course['course_name']; ?>" required>
                        </div>
                        <div class="mb-3">
                            <label for="category" class="form-label">Category:</label>
                            <select class="form-control muted" id="category" name="category">
                                <?php
                                $categories = array(
                                    'corporate_training',
                                    'fork_lift',
                                    'heavy_bus',
                                    'motor_cycle',
                                    'light_motor_vehicle',
                                    'qhse',
                                    'road_and_transport',
                                    'theory_training',
                                    'heavy_truck'
                                );

                                foreach ($categories as $category) {
                                    $selected = ($course['course_category'] === $category) ? 'selected' : '';
                                    echo "<option value=\"$category\" $selected>" . ucwords(str_replace('_', ' ', $category)) . "</option>";
                                }
                                ?>
                            </select>
                        </div>


                        <div class="mb-3">
                            <label for="course_description" class="form-label">Course Description:</label>
                            <textarea id="course_description" name="course_description" class="form-control"
                                required><?php echo $course['course_description']; ?></textarea>
                        </div>
                        <!-- Add more input fields for other course details as needed -->

                        <button type="submit" class="btn web-button text-white ">Update Course</button>
                    </form>
                </div>
            </div>
        </div>
        </div>
        <?php include('../includes/footer.php')?>
</body>

</html>