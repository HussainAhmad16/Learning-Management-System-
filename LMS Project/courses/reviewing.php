<?php
session_start();
include_once("../includes/head.php");
?>
</head>
<?php
include_once("../includes/authentication.php");
if (isset($_GET['course_id'])) {
    $course_id = $_GET['course_id'];
} else {
   
    echo "Course ID not specified.";
    exit;
}
?>
<style>
   
    .btn.btn-primary {
        cursor: pointer;
        display: inline-block;
        padding: 8px 20px;
        background-color: #007bff;
        border: none;
        color: #fff;
        border-radius: 4px;
        transition: background-color 0.3s;
    }

    .btn.btn-primary:hover {
        background-color: #0056b3;
    }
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
    outline: none!important;
    box-shadow: 0 0 10px rgba(0, 123, 255, 0.3);
}
.form-control:focus {
    border-color: rgba(0, 123, 255, 0.5) !important;
   
    box-shadow: 0 0 10px rgba(0, 123, 255, 0.3);
}
</style>

<body>
    <?php
    include_once("../includes/navbar.php");
    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        $course_id = $_POST["course_id"];
        $unit_name = $_POST["unit_name"];
        $language = $_POST["course_language"];
        $unitId = $_POST["unitId"];
        $unit_url = $_POST["unit_url"];
        if (empty($unitId)) {
            $sql = "INSERT INTO Units (course_id, unit_name,course_language, unit_content) VALUES (?, ?, ?,?)";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("isss", $course_id, $unit_name,$language, $unit_url);

        } else {
            
            $sql = "UPDATE units SET course_id = ?, unit_name = ? , course_language = ? WHERE unit_id = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("issi", $course_id, $unit_name,$language, $unitId);
        }
        if ($stmt->execute()) {
            echo "<script>
            Swal.fire({
                icon: 'success',
                title: 'Success !',
                text: 'Lesson Added !',
            }).then(function(result) {
                if (result.isConfirmed) {
                    window.location.href = 'courses/add_unit.php?course_id=" . $course_id . "';
                }
            });
        </script>";
            exit;
        } else {
            echo "Error: " . $stmt->error;
            echo "<script>
            Swal.fire({
                icon: 'error',
                title: 'Error !',
                text: 'Error Occurred: " . $stmt->error . "',
            }).then(function(result) {
                if (result.isConfirmed) {
                    window.location.href = 'courses/add_unit.php?course_id=" . $course_id . "';
                }
            });
        </script>";
        }
        $stmt->close();
    }
    $conn->close();
?>
<div style="margin-top: 100px;" class="container-fluid">
                    <?php include_once("../includes/back.php"); ?>
                    <div class="container">
        <div class="card">
            <div style="background-color:#4477CE;" class="card-header  text-white">
                <h2 >Add a Course</h2>
            </div>
            <div class="p-5 card-body">
                <div id="fileUploadDiv" class="mb-3" style="display: block;">
                    <form method="post" enctype="multipart/form-data" id="fileUploadForm">
                        <input type="hidden" name="course_id" value="<?php echo $course_id; ?>">
                        <label for="unit_file"  class="btn text-white web-button">
                            <span><i class="fas me-2 fa-file-upload"></i>Upload Content</span>
                            <input type="file" id="unit_file" name="unit_file" accept=".pdf, .doc, .docx, .zip"
                                style="display: none;">
                        </label>
                        <progress id="file_upload_progress" value="0" max="100" style="display: none;"></progress>
                    </form>
                </div>
                <form method="post" enctype="multipart/form-data">
                <div class="mb-3">
                        <label for="content_type" class="form-label text-smooth">Content Type:</label>
                        <select id="content_type" name="content_type" class="form-control" required>
                            <option value="file">File</option>
                            <option value="url">URL</option>
                        </select>
                    </div>
                    <input type="hidden" id="unitIdInput" name="unitId">
                    <input type="hidden" name="course_id" value="<?php echo $course_id; ?>">
                    <div class="mb-3">
                        <label for="unit_name" class="form-label text-smooth">Unit Name:</label>
                        <input type="text" id="unit_name" placeholder="Enter Unit Name" name="unit_name" class="form-control" required>
                    </div>
                    <div class="mb-3">
    <label for="language" class="form-label text-smooth">Language:</label>
    <select id="language" name="course_language" class="form-control" required>
        <option value="english">English</option>
        <option value="urdu">Urdu</option>
        <option value="arabic">Arabic</option>
    </select>
</div>

                    <div class="mb-3" id="url_input_div" style="display: none;">
                        <!-- URL input section -->
                        <label for="unit_url" class="form-label text-smooth">Unit Content (URL):</label>
                        <input type="url" id="unit_url" name="unit_url" class="form-control">
                    </div>
                    <button type="submit" class="btn text-white web-button" id="submitBtn">
    <div id="loadingSpinner"></div> <!-- Container for the loading spinner -->
    <span><i class="fas me-2 fa-plus-circle"></i> Add Unit</span>
</button>
                </form>
            </div>
            </div>
        </div>
    </div>
    <script>
    const contentSelect = document.getElementById("content_type");
    const fileUploadDiv = document.getElementById("fileUploadDiv");
    const url_input_div = document.getElementById("url_input_div");
    contentSelect.addEventListener("change", function () {
        if (contentSelect.value === "file") {
            fileUploadDiv.style.display = "block";
            url_input_div.style.display = "none";
        } else if (contentSelect.value === "url") {
            fileUploadDiv.style.display = "none";
            url_input_div.style.display = "block";
        }
    });
    $(document).ready(function () {
        const fileInput = $("#unit_file")[0];
        const fileUploadProgress = $("#file_upload_progress");
        const loadingSpinner = new Spinner({
            lines: 12,
            length: 8,
            width: 4,
            radius: 10,
            color: "#000",
            speed: 1,
            trail: 60,
            className: "spinner"
        });
        fileInput.addEventListener("change", function () {
            if (fileInput.files && fileInput.files[0]) {
                const formData = new FormData();
                formData.append("unit_file", fileInput.files[0]);
                $.ajax({
                    url: "courses/upload_file.php",
                    type: "POST",
                    data: formData,
                    processData: false,
                    contentType: false,
                    xhr: function () {
                        const xhr = $.ajaxSettings.xhr();
                        if (xhr.upload) {
                            xhr.upload.addEventListener("progress", function (event) {
                                if (event.lengthComputable) {
                                    const percent = (event.loaded / event.total) * 100;
                                    fileUploadProgress.show();
                                    fileUploadProgress.val(percent);
                                }
                            });
                        }
                        return xhr;
                    },
                    success: function (response) {
                        var parsedResponse = JSON.parse(response);
                        var unitId = parsedResponse.unit_id;
                        console.log("File uploaded successfully");
                        console.log(unitId);
                        $("#unitIdInput").val(unitId);
                    },
                    error: function () {
                        console.log("Error occurred during file upload");
                    },
                    complete: function () {
                        $("#submitBtn").prop("disabled", false);
                        loadingSpinner.stop();
                    }
                });

                $("#submitBtn").prop("disabled", true);
                loadingSpinner.spin(document.getElementById("loadingSpinner"));
            }
        });
    });
</script>
</body>
</html>

<?php
include_once("../includes/config.php");
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $unit_file = $_FILES["unit_file"]["name"];
    $target_directory = "unit_files/";
    $target_file = $target_directory . basename($unit_file);
    if (move_uploaded_file($_FILES["unit_file"]["tmp_name"], $target_file)) {
        if (pathinfo($unit_file, PATHINFO_EXTENSION) === "zip") {
            $extracted_folder = uniqid("extracted_", true);
            $extracted_path = $target_directory . $extracted_folder . "/";
            mkdir($extracted_path);
            $zip = new ZipArchive;
            if ($zip->open($target_file) === true) {
                $zip->extractTo($extracted_path);
                $zip->close();
                $unit_content = $target_directory . $extracted_folder;
                $sql = "INSERT INTO units (unit_content) VALUES (?)";
                $stmt = $conn->prepare($sql);
                $stmt->bind_param("s", $unit_content);
                if ($stmt->execute()) {
                    // Fetch the unit_id of the inserted row
                    $unit_id = $stmt->insert_id;
                  
                    $response = array(
                        "status" => "success",
                        "unit_id" => $unit_id
                    );
                    echo json_encode($response); 
                } else {
                    echo "error"; 
                }
                $stmt->close();
            } else {
                echo "error"; 
            }
        } else {
            $unit_content = $target_file;
            $sql = "INSERT INTO units (unit_content) VALUES (?)";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("s", $unit_content);
            if ($stmt->execute()) {
                // Fetch the unit_id of the inserted row
                $u_id = $stmt->insert_id;
                $response = array(
                    "status" => "success",
                    "unit_id" => $u_id
                );
                echo json_encode($response); 
            } else {
                echo "error"; 
            }
            $stmt->close();
        }
    } else {
        echo "error"; 
    }
}
?>

