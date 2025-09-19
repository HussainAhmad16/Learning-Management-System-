<?php
session_start();
include_once("../includes/head.php");
include_once("../includes/authentication.php");
if($role === 'learner'){
    header('Location: ../no_access');
    exit;
    }
?>
<link rel="stylesheet" href="assets/css/courses.css">
</head>
<?php
// if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['selected_language'])) {
//     $selectedLanguage = $_POST['selected_language'];
//     $_SESSION['selected_language'] = $_POST['selected_language'];
//     // if ($selectedLanguage==='urdu') {
//     // }
// } else {
//     $selectedLanguage = 'english';
//     $_SESSION['selected_language'] = 'english';
// }
function getEnrollmentCount($course_id)
{
    global $conn;
    $query = "SELECT COUNT(*) as enrollment_count FROM assigned_courses WHERE course_id = '$course_id'";
    $result = mysqli_query($conn, $query);
    $row = mysqli_fetch_assoc($result);
    return $row['enrollment_count'];
}
$sql = "SELECT * FROM courses";
$result = $conn->query($sql);
?>

<body>
    <?php include_once("../includes/navbar.php"); ?>
    <div id="content">
        <div id="contentToTranslate" style="margin-top:100px;scale:0.9;" class="container-fluid">
            <div class="d-flex flex-wrap align-items-center justify-content-center">
                <a href="admin_home" class="btn text-nowrap px-2 px-md-3 mx-2 mb-2">
                    <i class="fa-solid fa-arrow-right-from-bracket me-1 fa-flip-horizontal"></i>Go Back
                </a>
                <span class="ms-auto me-2 me-lg-0 me-xl-0 ms-lg-2 ms-xl-2">
                    <?php include('../includes/language.php'); ?>
                </span>
                <div class="d-flex ms-lg-auto ms-xl-auto">

                <?php if (hasPermission('Add Course', $_SESSION['permissions'])) {?>
                        <a href="courses/add_course.php" class="btn btn-add-course px-2 px-md-3 mx-2 mb-2 text-nowrap"
                            data-toggle="tooltip" title="Add a New Course">
                            <i class="fas fa-plus-circle me-2"></i>Add Course
                        </a>
                    <?php } ?>

                    <?php if (hasPermission('Assign Course', $_SESSION['permissions'])) {?>
                    <a href="courses/assign_course" class="btn btn-assign-course px-2 px-md-3 mx-2 mb-2 text-nowrap"
                        data-toggle="tooltip" title="Assign a Course To Learner">
                        <i class="fas fa-check-circle me-2"></i>Assign Course
                    </a><?php } ?>

                </div>
            </div>
        </div>

        <center>
            <hr style="width: 88%;">
        </center>
        
    <div class="row p-3">
    <?php include_once("../includes/admin_panel_sidebar.php"); ?>
    <main class="col-md-9 ms-sm-auto col-lg-9 px-md-3 container-fluid" id="content_wrapper">
            <div class="card border-0 mb-4">
                <h3 class="card-header web-color text-white text-center">
                    <i class="fas fa-book-open me-2"></i>Courses
                </h3>
                <div style="background: lightgrey;" class="card-body container-fluid">
                    <div class="row justify-content-start">
                        <?php
                        // Loop through the fetched courses and generate cards
                        while ($row = $result->fetch_assoc()) {
                            ?>
                            <div class="col-md-6 col-lg-4 col-xl-4 mb-4">
                                <a href="courses/units/<?php echo $row['course_id']; ?>/<?php echo $selectedLanguage ?>"
                                    class="card-link text-decoration-none text-primary">
                                    <?php

                                    $_SESSION['source'] = 'course_card';
                                    ?>
                                    <div class="card">
                                   

                                        <div class="card-img-container" style="height: 200px; position: relative;">
                                         
                                            <img src="courses/<?php echo $row['course_image']; ?>"
                                                class="img-fluid card-img-top" alt="Course Image"
                                                style="object-fit: fit; height: 100%; width: 100%;"
                                                >
                                        </div>

                                        <div class="card-body">
                                            <h5 class="card-title fw-bold fs-5 web-color-text"
                                                style="height: 2.5em; overflow: hidden;">
                                                <?php echo $row['course_name']; ?>
                                            </h5>
                                            <div style="height: 1.5em; overflow: hidden;"
                                                class="text-secondary fw-bold fs-6 description">
                                                <?php echo $row['course_description']; ?>
                                            </div>
                                        </div>
                                </a>
                                <!--<p class="card-text ms-3">-->
                                <!--    <span class="show-more-button">Read More</span>-->
                                <!--</p>-->
                                <div class="card-footer d-flex justify-content-between">
                                    <small class="text-muted fs-6">Last Updated:
                                        <?php echo $row['created_at']; ?>
                                    </small>
                                    <?php
                                    $status = $row['status'];
                                    $statusText = $status == 1 ? "Active" : "Deactive";
                                    $statusClass = $status == 1 ? "btn-success" : "btn-secondary";
                                    ?>
                                    <button class="btn btn-sm <?php echo $statusClass; ?>">
                                        <?php echo $statusText; ?>
                                    </button>
                                </div>
                                <div class="card-footer p-3 d-flex justify-content-between">
                                        
    <div class="d-flex container-fluid px-0">

    <?php if (hasPermission('Edit Course', $_SESSION['permissions'])) {?>
        <a href="courses/edit/<?php echo $row['course_id']; ?>/<?php echo $selectedLanguage ?>"
            class="btn text-nowrap me-1 ms-0  btn-sm btn-primary">
            <i class="fas fa-edit me-1"></i>
            <span class="d-none d-md-inline">Edit</span>
        </a> <?php } ?>

        <?php if (hasPermission('Delete Course', $_SESSION['permissions'])) {?>
            <button type="submit" class="btn text-nowrap btn-sm m btn-danger delete-course-button"
                onclick="showDeleteConfirmation('<?php echo $row['course_id']; ?>')">
                <i class="fas fa-trash-alt me-1"></i>
                <span class="d-none d-md-inline">Delete</span>
            </button>
            <?php } ?>
    </div>

                                    <span id="course-<?php echo $row['course_id']; ?>-Status"
                                        class="badge pt-2 w-50 fs-6 bg-secondary">
                                        Enrolled:
                                        <?php echo getEnrollmentCount($row['course_id']); ?>
                                    </span>
                                </div>
                            </div>
                        </div>
                        <?php
                        }
                        ?>
                </div>
            </div> </main>
        </div>
    </div>

    <script>

        $(document).ready(function () { $('[data-toggle="tooltip"]').tooltip(); });

        // function imageLoaded(img) {
        //     var container = img.parentNode;

        //     var loader = container.querySelector('.image-loader');
        //     if (loader) {
        //         loader.style.display = 'none';
        //     }
        //     img.style.display = 'block';
        // }
        $(document).ready(function () {
            $('[data-toggle="tooltip"]').tooltip();
        });

        function showDeleteConfirmation(course_id) {

            Swal.fire({
                title: 'Confirm Deletion',
                text: 'Are you sure you want to delete this course?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, delete it!',
                showLoaderOnConfirm: true,
            }).then((result) => {
                if (result.isConfirmed) {

                    deleteCourse(course_id);
                }
            });

            return false; // Prevent form submission
        }

        function deleteCourse(course_id) {
            $.ajax({
                url: 'courses/delete_course.php',
                method: 'POST',
                data: { course_id: course_id },
                success: function (response) {
                    if (response === 'success') {
                        // Reload the page or update the course list
                        Swal.fire('Deleted!', 'The course has been deleted.', 'success');
                        window.location.reload();
                    } else {
                        Swal.fire('Error!', 'Failed to delete the course.', 'error');
                    }
                },
                error: function () {
                    Swal.fire('Error!', 'An error occurred while deleting the course.', 'error');
                }
            });
        }

        $(document).ready(function () {
            $(".show-more-button").click(function () {
                var description = $(this).closest(".card-body").find(".description");
                if (description.hasClass("expanded")) {
                    description.removeClass("expanded");
                    $(this).text("Read More");
                } else {
                    description.addClass("expanded");
                    $(this).text("Read Less");
                }
            });
        });


    </script>
<?php include('../includes/footer.php')?>
</body>

</html>