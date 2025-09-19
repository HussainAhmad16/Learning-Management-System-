<?php
error_reporting(E_ALL); // Enable error reporting for all errors
ini_set('display_errors', 1);
session_start();
include_once("../includes/head.php");
include_once("../includes/authentication.php");
?>
   <script src="https://cdnjs.cloudflare.com/ajax/libs/plupload/3.1.5/plupload.full.min.js"></script>
</head>
<?php
if (isset($_GET['unit_id']) && isset($_GET['course_id'])) {
    $unit_id = $_GET['unit_id'];
    $course_id = $_GET['course_id'];
    $language = $_GET['language'];
} else {
    echo "unit ID or course ID not specified.";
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

    .form-control {
        outline: none !important;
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
        outline: none !important;
        box-shadow: 0 0 10px rgba(0, 123, 255, 0.3);
    }

    .form-control:focus {
        border-color: rgba(0, 123, 255, 0.5) !important;

        box-shadow: 0 0 10px rgba(0, 123, 255, 0.3);
    }

    /* Style for the arrow icon */
    .select-wrapper {
        position: relative;
    }

    .select-arrow {
        position: absolute;
        top: 70%;
        right: 10px;
        transform: translateY(-50%);
        pointer-events: none;
    }

    /* Closed state arrow */
    .select-arrow::before {
        content: "\25BC";
        /* Unicode character for down arrow */
    }

    /* Open state arrow */
    .open .select-arrow::before {
        content: "\25B2";
        /* Unicode character for up arrow */
    }

    #progress-bar {
        width: 100%;
        height: 20px;
        border: 1px solid #ccc;
        margin-top: 10px;
        position: relative;
        display:none;
    }

    #progress-bar-inner {
        height: 100%;
        width: 0;
        background-color: #4CAF50;
    }
    #ready-message{
        display: none;
    }
</style>

<body>
    <?php
    include_once("../includes/navbar.php");

    if ($_SERVER["REQUEST_METHOD"] === "POST") {

        $unit_id = $_POST["unit_id"];
        $lesson_name = $_POST["lesson_name"];
        $language = $_POST["unit_language"];
        $authoring_tool = $_POST["authoring_tool"];
        $lessonContent = $_POST["lessonContent"];
        $lesson_url = $_POST["lesson_url"];

        if (empty($lessonContent)) {

            $sql = "INSERT INTO lessons (unit_id, lesson_name,unit_language,authoring_tool, lesson_content) VALUES (?, ?, ?, ?,?)";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("issss", $unit_id, $lesson_name, $language, $authoring_tool, $lesson_url);

        } else {

            $sql = "UPDATE lessons SET unit_id = ?, lesson_name = ? , unit_language = ? , authoring_tool = ? WHERE lesson_content = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("issss", $unit_id, $lesson_name, $language, $authoring_tool, $lessonContent);
        }

        if ($stmt->execute()) {
            echo "<script>
            Swal.fire({
                icon: 'success',
                title: 'Success !',
                text: 'Lesson Added !',
            }).then(function(result) {
                if (result.isConfirmed) {
                    window.location.href = 'courses/units/" . $course_id . "/" . $language . "';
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
                        window.location.href = 'courses/units/" . $course_id . "/" . $language . "';
                    }
                });
            </script>";

        }
        $stmt->close();
    }
    $conn->close();

    ?>

    <div style="margin-top: 100px;scale:0.9;" class="container-fluid mb-5">
        <a href="courses/units/<?php echo $course_id; ?>/<?php echo $language; ?>"
            class="btn text-center btn-outline go-back-button">
            <i class="fa-solid fa-arrow-right-from-bracket me-1 fa-flip-horizontal"></i>Go Back
        </a>
        <center>
            <hr style="width: 88%;">
        </center>
        <div class="container">
            <div class="card">
                <div style="background-color:#4477CE;" class="card-header  text-white">
                    <h2>Add a Lesson</h2>
                </div>
                <div class="p-5 card-body">

                    <div id="fileUploadDiv" class="mb-3" style="display: block;">

                        <form>  <div id="ready-message">Upload Success</div>
                          <div class="d-flex">  <div id="list"></div><span type="button" id="removeButton" class="ms-5 text-danger bg-none" style="display: none;"><i
                                        class="fa fa-close"></i></span></div>
                            <input type="button" id="pick" class=" btn web-button" value="Upload Content">
                            

                        </form>
                        <!-- (B) LOAD PLUPLOAD FROM CDN -->
                     
                        <div class="d-flex">
                            <div id="show_file_name"></div>
                            <div></div>
                        </div>
                    </div>
                    <form method="post" enctype="multipart/form-data">
                        <!-- <div class="mb-3">
                            <label for="content_type" class="form-label text-smooth">Content Type:</label>
                            <select id="content_type" name="content_type" class="form-control" required>
                                <option value="file">File</option>
                                <option value="url">URL</option>
                            </select>
                        </div> -->
                        <input type="hidden" id="lessonContentInput" name="lessonContent">
                        <input type="hidden" name="unit_id" value="<?php echo $unit_id; ?>">
                        <div class="mb-3">
                            <label for="lesson_name" class="form-label text-smooth">Lesson Name:</label>
                            <input type="text" id="lesson_name" placeholder="Enter lesson Name" name="lesson_name"
                                class="form-control" required>
                        </div>
                        <div class="mb-3 select-wrapper">
                            <label for="language" class="form-label text-smooth">Language:</label>
                            <select id="language" name="unit_language" class="form-control custom-select" required>
                                <option value="english">English</option>
                                <option value="urdu">Urdu</option>
                                <option value="arabic">Arabic</option>
                                                                <option value="malayalam">Malayalam</option>
                                                                <option value="pashto">Pashto</option>
                            </select>
                            <div class="select-arrow"></div>
                        </div>

                        <div class="mb-3 select-wrapper">
                            <label for="authoring_tool" class="form-label text-smooth">Select Authoring Tool:</label>
                            <select id="authoring_tool" name="authoring_tool" class="form-control custom-select"
                                required>
                                <option value="articulate">Articulate</option>
                                <option value="ispring">iSpring</option>
                                <option value="power_point">Power Point</option>
                                <option value="pdf">PDF Format</option>
                            </select>
                            <div class="select-arrow"></div>
                        </div>

                        <div class="mb-3" id="url_input_div" style="display: none;">
                            <!-- URL input section -->
                            <label for="lesson_url" class="form-label text-smooth">lesson Content (URL):</label>
                            <input type="url" id="lesson_url" name="lesson_url" class="form-control">
                        </div>

                        <button type="submit" class="btn text-white web-button" id="submitBtn">
                            <span><i class="fas me-2 fa-plus-circle"></i> Add lesson</span>
                        </button>

                    </form>
                </div>
            </div>
        </div>
    </div>
 <script>
// Initialize a variable to store the lesson ID
let lessonId = null;

// (C) INITIALIZE UPLOADER
// Initialize the uploader
window.onload = () => {
  // Get HTML elements
  var list = document.getElementById("list");
  const pickButton = document.getElementById("pick");
  const removeButton = document.getElementById("removeButton");
  const readyMessage = document.getElementById("ready-message");

  // Initialize Plupload
  var uploader = new plupload.Uploader({
    runtimes: "html5",
    browse_button: "pick",
    url: "https://lmsddc.com/courses/upload_file.php",
    chunk_size: "10mb",
    init: {
      PostInit: () => {
        readyMessage.style.display = "none";
      },
      FilesAdded: (up, files) => {
        plupload.each(files, file => {
          let row = document.createElement("div");
          row.id = file.id;
          row.innerHTML = `${file.name} (${plupload.formatSize(file.size)}) <strong></strong>`;
          list.appendChild(row);
        });

        pickButton.style.display = "none";
        removeButton.style.display = "inline-block";

        // Display SweetAlert modal with progress bar
        Swal.fire({
          title: "Uploading...",
          html: `
            <div class="text-center">
              <div class="spinner-border text-primary mb-3" role="status">
                <span class="visually-hidden">Loading...</span>
              </div>
              <div id="swal-progress" style="font-family:arial;" class="progress-bar fw-bold text-white text-secondary bg-success"></div>
            </div>`,
          text: "Please hang on, we are compressing the file before uploading for better future performance. Thank you!",
          allowOutsideClick: false,
          showConfirmButton: false,
          onBeforeOpen: () => {
            Swal.showLoading();
          },
        });

        uploader.start();
      },
      UploadProgress: (up, file) => {
        // Update progress bar
        const progressBar = document.getElementById("swal-progress");
        if (progressBar) {
          progressBar.style.width = file.percent + "%";
          progressBar.innerHTML = `${file.percent.toFixed(2)}%`;
        } else {
          console.error("Progress bar element not found!");
        }
      },
      FileUploaded: (up, file, response) => {
        Swal.close();

        // Parse the JSON response from PHP
        let jsonResponse = JSON.parse(response.response);

        if (jsonResponse.status === "success") {
          // Capture the lesson content from the response
          let lessonContent = jsonResponse.lessonContent;
          document.getElementById("lessonContentInput").value = lessonContent;
          console.log(`Lesson Content: ${lessonContent}`);

          // Display the lesson content in SweetAlert
          Swal.fire({
            title: "Upload Successful",
            text: `Lesson Content: ${lessonContent}`,
            icon: "success",
            showConfirmButton: true,
          });

          readyMessage.style.display = "block";
        } else {
          // Handle the case where the server response indicates failure
          Swal.fire({
            title: "Upload Failed",
            text: jsonResponse.message || "The server encountered an error during upload.",
            icon: "error",
            showConfirmButton: true,
          });
        }
      },
      Error: (up, err) => {
        // Close the SweetAlert modal on error
        Swal.close();
        console.error(err);
      },
    },
  });
  uploader.init();
};

// Add event listener to the remove button
removeButton.addEventListener("click", () => {
  // Retrieve the lesson ID from the input field when the button is clicked
  const lesson_id_for_deletion = document.getElementById("lessonIdInput").value;

  // Send an AJAX request to delete the file
  $.ajax({
    type: "POST",
    url: "courses/delete_file.php",
    data: {
      lessonId: lesson_id_for_deletion,
    },
    success: function (responseText) {
      if (responseText.includes("File deleted successfully")) {
        // File deleted successfully
        Swal.fire({
          title: "Success",
          text: "File deleted successfully",
          icon: "success",
          showConfirmButton: false,
          timer: 1500,
        });

        // You can also hide the "Remove" button or perform other actions here
      } else {
        // Display the error message
        Swal.fire({
          title: "Error",
          text: "Failed to delete file. Server error: " + responseText,
          icon: "error",
        });
        // You may want to show an alert or handle the error in some way
      }
    },
    error: function () {
      // Handle AJAX request failure
      Swal.fire({
        title: "Error",
        text: "Failed to send AJAX request.",
        icon: "error",
      });
      // You may want to show an alert or handle the error in some way
    },
  });
});

</script>





</body>

</html>



</body>

</html>