<?php
session_start();
include_once("../includes/head.php");
include_once("../includes/authentication.php");
 $_SESSION['back_to']='courses/courses';
?>
<link rel="stylesheet" href="assets/css/add_course.css">
</head>

<style>   
.text-smooth {
    transition: color 0.3s ease !important;
    color: #666 !important;
}

.text-smooth:hover {
    color: #000 !important;
}
.form-control{
    outline: none!important;
}
/* Custom styling for input placeholders */
.form-control::placeholder {
    color: #999;
    opacity: 1;
    transition: opacity 0.3s ease, color 0.3s ease;
}

.form-control:focus::placeholder {
    opacity: 0.6;
    color: #666;
}

/* Custom styling for input fields on hover */
.form-control:hover {
    outline: none!important;
    box-shadow: 0 0 10px rgba(0, 123, 255, 0.3);
   
    /* Blue shadow on hover */
}

/* Custom styling for input fields when focused */
.form-control:focus {
    border-color: rgba(0, 123, 255, 0.5) !important;
    /* Blue border on focus */
    box-shadow: 0 0 10px rgba(0, 123, 255, 0.3);
    /* Blue shadow on focus */
}</style>
<body>
    <?php
function compressAndSaveImage($source_path, $target_path, $quality) {
    list($width, $height, $type) = getimagesize($source_path);
    switch ($type) {
        case IMAGETYPE_JPEG:
            $source_image = imagecreatefromjpeg($source_path);
            break;
        case IMAGETYPE_PNG:
            $source_image = imagecreatefrompng($source_path);
            break;
      
        default:
            return; // Invalid image type
    }

    $new_width = 512;
    $new_height = 180;

    // Calculate the aspect ratio of the original image
    $original_aspect_ratio = $width / $height;

    // Calculate the new width based on the desired height while maintaining aspect ratio
    $desired_width = $new_height * $original_aspect_ratio;

    if ($desired_width > $new_width) {
        // If the desired width exceeds the desired maximum width (512px), use the maximum width
        $new_width = $desired_width;
    } else {
        // If the desired width is within the maximum width limit (512px), use it and adjust the height
        $new_height = $new_width / $original_aspect_ratio;
    }

    $compressed_image = imagecreatetruecolor($new_width, $new_height);

    // Copy and resize the original image to the new image
    imagecopyresampled($compressed_image, $source_image, 0, 0, 0, 0, $new_width, $new_height, $width, $height);

    // Save the compressed image
    imagejpeg($compressed_image, $target_path, $quality);

    // Free up memory
    imagedestroy($source_image);
    imagedestroy($compressed_image);
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $course_name = $_POST["course_name"];
    $course_category = $_POST["course_category"];
    
    $course_description = $_POST["course_description"];
 echo '<script>
    Swal.fire({
        title: "Adding Course",
        allowOutsideClick: false,
        onBeforeOpen: () => {
            Swal.showLoading();
        }
    });
    </script>';
    // Handle course image upload
   // Handle course image upload
    $target_directory = "course_images/";
    $course_image = $_FILES["course_image"]["name"];
    $target_file = $target_directory . basename($course_image);

    // Compress and save the uploaded image
    compressAndSaveImage($_FILES["course_image"]["tmp_name"], $target_file, 80); // 80 is the image quality

    $sql = "INSERT INTO courses (course_name, course_description, course_image, course_category, created_at) VALUES (?, ?,  ?, ?, ?)";
$stmt = $conn->prepare($sql);

// Bind the current timestamp value
$current_timestamp = date("Y-m-d H:i:s");
$stmt->bind_param("sssss", $course_name, $course_description, $target_file, $course_category, $current_timestamp);



    if ($stmt->execute()) {
        // Image upload

         echo '<script>
        Swal.close();
        Swal.fire({
            icon: "success",
            title: "Success!",
            text: "Course Added Successfully!",
        }).then(function(result) {
            if (result.isConfirmed) {
                window.location.href = "courses/courses.php"; // Redirect to the appropriate page
            }
        });
        </script>';
    } else {
        // Handle error and close the Swal loader
        echo '<script>
        Swal.close();
        Swal.fire({
            icon: "error",
            title: "Error!",
            text: "Error occurred: ' . $stmt->error . '",
        });
        </script>';
    }

    $stmt->close();
    $conn->close();
}

 include_once("../includes/navbar.php");
    
    ?>

    <div style="margin-top: 100px;" class="container mb-5">
    <div class="card">
        <div class="card-header web-color text-white">
            <h2>Add a Course</h2>
        </div>
        <div class="card-body">
            <form class="course-form" method="post" enctype="multipart/form-data">
                <!-- File input for course image -->
                <div class="mb-3">
                    <label for="course_image" class="form-label">Course Image:</label>
                    <input type="file" id="course_image" name="course_image" class="form-control" required>
                </div>
                <!-- Input fields for course name, category, language, and description -->
                <div class="mb-3">
                    <label for="course_name" class="form-label">Course Name:</label>
                    <input type="text" id="course_name" placeholder="Enter Course Name" name="course_name" class="form-control" required>
                </div>
                <div class="mb-3">
    <label for="course_category" class="form-label">Course Category:</label>
    <select id="course_category" name="course_category" class="form-control" required>
        <option value="corporate_training">Corporate Training</option>
        <option value="fork_lift">Fork Lift</option>
        <option value="heavy_bus">Heavy Bus</option>
        <option value="light_bus">Light Bus</option>
        <option value="motor_cycle">Motor Cycle</option>
        <option value="light_motor_vehicle">Light Motor Vehicle</option>
        <option value="qhse">QHSE</option>
        <option value="road_and_transport">Road And Transport</option>
        <option value="theory_training">Theory Training</option>
        <option value="heavy_truck">Heavy Truck</option>
        <option value="heavy_motor_vehicle">Heavy Motor Vehicle (Combine)</option>
        <option value="heavy_motor_vehicle">Language Specific</option>
        <option value="heavy_motor_vehicle">Other</option>
        <!-- Add more options as needed -->
    </select>
</div>

                <div class="mb-3">
                    <label for="course_description" class="form-label">Course Description:</label>
                    <textarea id="course_description" name="course_description" placeholder="Maximum 250 words" class="form-control"></textarea>
                </div>
                <button type="submit" class="btn web-button text-white"><i class="fa fa-plus-circle"></i> Add Course</button>

            </form>
        </div>
    </div>
</div>

</body>
</html>
