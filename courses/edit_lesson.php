<?php session_start();
include_once("../includes/head.php"); ?>

</head><body>
<?php



// Initializing variables
$lesson_id = "";
$unit_id = "";
$lesson_name = "";
$unit_language = "";
$authoring_tool = "";
$lesson_content = "";
$content_path = "";

// Check if lesson data needs to be prepopulated for editing
if (isset($_GET['lesson_id'])) {
    $lesson_id = $_GET['lesson_id'];
    $course_id = $_GET['course_id'];
    $unit_name = $_GET['unit_name'];
    $language = $_SESSION['selected_language'];
    $unit_id = $_GET['unit_id'];

   
    $sql = "SELECT * FROM lessons WHERE lesson_id = $lesson_id";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) > 0) {
       
        $row = mysqli_fetch_assoc($result);
        $lesson_name = $row['lesson_name'];
        $unit_language = $row['unit_language'];
        $authoring_tool = $row['authoring_tool'];
        $content_path = $row['lesson_content'];
        $date_time = $row['created_at'];

       
    } else {
        echo "No lesson found with lesson_id: $lesson_id";
    }
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $lesson_id_from_db = $_POST['lessonId']; 
    $lesson_name = $_POST['lesson_name']; 
    $unit_language = $_POST['unit_language']; 
    $authoring_tool = $_POST['authoring_tool']; 
    $date_time = date('Y-m-d H:i:s');
    $update_sql = "UPDATE lessons SET 
        lesson_name = '$lesson_name', 
        unit_language = '$unit_language', 
        authoring_tool = '$authoring_tool',
        created_at ='$date_time'";


    if (!empty($lesson_id_from_db)) {
        $update_sql .= ", lesson_content = '$lesson_url'";
    }

    $update_sql .= " WHERE lesson_id = $lesson_id";

 if (mysqli_query($conn, $update_sql)) {
    echo '<script>
        Swal.fire({
            icon: "success",
            title: "Lesson Updated!",
            text: "The lesson has been updated successfully.",
            timer: 1000,
            showConfirmButton: false, // Hide the "OK" button
        }).then(() => {
            window.history.back();
        });
        </script>';
}
 else {
        echo "Error updating lesson: " . mysqli_error($conn);
    }
}
$_SESSION['back_to'] = 'courses/unit_content/' . $unit_id . '/' . $course_id . '/' . $unit_name . '/' . $unit_language;
?>


    <?php include("../includes/navbar.php") ?>
<div style="margin-top:100px;" class="container-fluid">
   <center>
                <hr style="width: 88%;">
            </center>
            <div class="container">
    <div class="card">
       <div style="background-color:#4477CE; display: flex; align-items: center;" class="card-header text-white">
    <h2 class="fs-5 mt-2">Edit : <?php echo $lesson_name; ?></h2>
    <i class="bi bi-pencil fs-5 ms-auto text-white"></i>
</div>

        <div class="p-5 card-body">
        <form method="post" enctype="multipart/form-data" id="fileUploadForm">
                            <input type="hidden" name="unit_id" value="<?php echo $unit_id; ?>">
                            <input type="hidden" id="lesson_id_input" name="lesson_id" value="<?php echo $lesson_id; ?>">
                            

                            <?php if($content_path !=''){ ?>
                <div id="uploadContentSection" class="mb-3">
                    <label class="form-label text-smooth">Current Lesson Content:</label>
                    <div class="d-flex align-items-center">
                   <span> <?php echo $content_path ?> </span> <a  type="button" id="removeButton" class="ms-5 text-danger"
                                ><i class="bi bi-x"></i></a>
                    </div>
                </div><?php } ?>
              
        <div class="mb-3">
                    <label for="lesson_file" id="upload-file-btn" class="btn text-white web-button">
                        <span ><i class="bi bi-upload me-2"></i>Upload
                            Content</span>
                    </label>
                    <input type="file" id="lesson_file" name="lesson_file" accept=".pdf, .doc, .docx, .zip"
                        style="display: none;">
                </div></form>

            <form method="post" enctype="multipart/form-data">
                <input type="hidden" id="lessonIdInput" name="lessonId">
                <input type="hidden" name="unit_id" value="<?php echo $unit_id; ?>">
                <input type="hidden" name="course_id" value="<?php echo $course_id; ?>">
                <input type="hidden" name="unit_name" value="<?php echo $unit_name; ?>">
                <input type="hidden" name="language" value="<?php echo $language; ?>">

                <div class="mb-3">
                    <label for="lesson_name" class="form-label text-smooth">Lesson Name:</label>
                    <input type="text" id="lesson_name" placeholder="Enter Lesson Name" name="lesson_name"
                        class="form-control" required value="<?php echo $lesson_name; ?>">
                </div>
               

                <div class="mb-3 select-wrapper">
                    <label for="language" class="form-label text-smooth">Language:</label>
                    <select id="language" name="unit_language" class="form-control custom-select" required>
                        <option value="english" <?php echo ($unit_language == 'english') ? 'selected' : ''; ?>>English</option>
                        <option value="urdu" <?php echo ($unit_language == 'urdu') ? 'selected' : ''; ?>>Urdu</option>
                        <option value="arabic" <?php echo ($unit_language == 'arabic') ? 'selected' : ''; ?>>Arabic</option>
                        <option value="malayalam" <?php echo ($unit_language == 'malayalam') ? 'selected' : ''; ?>>Malayalam</option>
                    </select>
                    <div class="select-arrow"></div>
                </div>

                <div class="mb-3 select-wrapper">
                    <label for="authoring_tool" class="form-label text-smooth">Select Authoring Tool:</label>
                    <select id="authoring_tool" name="authoring_tool" class="form-control custom-select" required>
                        <option value="articulate" <?php echo ($authoring_tool == 'articulate') ? 'selected' : ''; ?>>Articulate</option>
                        <option value="ispring" <?php echo ($authoring_tool == 'ispring') ? 'selected' : ''; ?>>iSpring</option>
                        <option value="power_point" <?php echo ($authoring_tool == 'power_point') ? 'selected' : ''; ?>>Power Point</option>
                        <option value="pdf" <?php echo ($authoring_tool == 'pdf') ? 'selected' : ''; ?>>Created with Any Tool in PDF Format</option>
                    </select>
                    <div class="select-arrow"></div>
                </div>

                <div class="mb-3" id="url_input_div" style="display: none;">
                    <label for="lesson_url" class="form-label text-smooth">Lesson Content (URL):</label>
                    <input type="text" id="lesson_url" name="lesson_url" class="form-control"
                        value="<?php echo $content_path; ?>">
                </div>
                <div class="mb-3">
                    <label for="lesson_name" class="form-label fw-bold text-smooth">Last Updated:</label><br>
                    <span class="fw-bold">Date: <?php echo date('F j, Y', strtotime($date_time)); ?></span><br>
    <span class="fw-bold">Time: <?php echo date('g:i A', strtotime($date_time)); ?></span>
                </div>
                <button type="submit" class="btn text-white web-button" id="submitBtn">
                    <span><i class="bi bi-plus-circle me-2"></i> Update Lesson</span>
                </button>

            </form>
        </div>
    </div></div>
</div>
<script>
    $(window).on("load", function () {
    const contentPath = "<?php echo $content_path; ?>";

    if (contentPath === '') {
        $('#upload-file-btn').show();
    } else {
        $('#upload-file-btn').hide();
    }
});

     const fileInput = $("#lesson_file")[0];
     function hideContent() {
      
        $('#uploadContentSection').hide();
    }

    // Function to show content and remove button
    function showContent() {
     
        $('#uploadContentSection').show();
    }
    
$(document).ready(function () {
    
    // Define a click event handler for the remove button
    $('#removeButton').click(function () {
        // Confirm with the user before deleting
        Swal.fire({
            title: 'Are you sure?',
            text: 'You won\'t be able to revert this!',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
            if (result.isConfirmed) {
                // Get the content path
                var contentPath = "<?php echo $content_path; ?>";

                // Create a data object to send to delete.php
                var data = {
                    content_path: contentPath,
                    remove_trigger: true
                };

                // Display a loading message
                Swal.fire({
                    title: 'Deleting...',
                    allowOutsideClick: false,
                    onBeforeOpen: () => {
                        Swal.showLoading();
                    }
                });

                // Send an AJAX POST request to delete.php
                $.ajax({
                    type: 'POST',
                    url: 'courses/edit_lesson_db.php',
                    data: data,
                    dataType: 'json', // Expect JSON response
                    success: function (response) {
                        // Close the loading message
                        Swal.close();

                        // Handle the response from delete.php here
                        if (response.status === 'success') {
                            // Show a success toast
                            Swal.fire({
                                icon: 'success',
                                title: 'Deleted!',
                                text: 'The content has been deleted successfully.',
                                showConfirmButton: false,
                                timer: 1500 // Close the toast after 1.5 seconds
                            }).then(() => {
                                // You can add code here to redirect or perform any other actions after deletion.
                                // Hide the content and remove button
                                hideContent();
                                $('#upload-file-btn').show();
                            });
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Oops...',
                                text: 'Content deletion failed: ' + response.message,
                            });
                        }
                    },
                    error: function () {
                        Swal.fire({
                            icon: 'error',
                            title: 'Oops...',
                            text: 'An error occurred while processing your request.',
                        });
                    }
                });
            }
        });
    });
});

fileInput.addEventListener("change", function () {
            if (fileInput.files && fileInput.files[0]) {
                const uploadLoader = showLoader('Uploading...');
                const formData = new FormData();
                const lessonId = $("#lesson_id_input").val();
                formData.append("lesson_file", fileInput.files[0]);
                formData.append("lesson_id", lessonId);
                console.log(lessonId);
                $.ajax({
                    url: "courses/edit_lesson_db.php",
                    type: "POST",
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function (response) {
                        hideLoader(uploadLoader);
                        var parsedResponse = JSON.parse(response);
                        var lessonId = parsedResponse.lesson_id;
                        console.log("File uploaded successfully");
                        console.log(lessonId);
                        $("#lessonIdInput").val(lessonId);
                        window.location.reload();

                 
                    },
                    error: function () {
                        hideLoader(uploadLoader);
                        console.log("Error occurred during file upload");
                    },
                    complete: function () {
                        $("#submitBtn").prop("disabled", false);
                        // loadingSpinner.stop();
                    }
                });
            }
        });

        function showLoader(title) {
            return Swal.fire({
                title: title,
                allowOutsideClick: false,
                text: "Please Hang On , We are shrinking the file before uploading for better future Performance,Thank you !", 
                didOpen: () => {
                    Swal.showLoading();
                }
            });
        }

        function hideLoader(loader) {
            loader.close();
        }

      
</script>




</body>
</html>
