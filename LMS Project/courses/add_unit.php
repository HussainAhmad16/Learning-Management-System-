<?php
session_start();
include_once("../includes/head.php");
include_once("../includes/authentication.php");
?>
<link rel="stylesheet" href="assets/css/add_unit.css">
</head>
<?php
if (isset($_GET['course_id'])) {
    $course_id = $_GET['course_id'];
} else {
   
    echo "Course ID not specified.";
    exit;
}
?>

<body>
    <?php
    include_once("../includes/navbar.php");
    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        $course_id = $_POST["course_id"];
        $unit_name = $_POST["unit_name"];
        // $language = $_POST["course_language"];
            $sql = "INSERT INTO units (course_id, unit_name) VALUES (?, ?)";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("is", $course_id, $unit_name);

         
        if ($stmt->execute()) {
            echo "<script>
            Swal.fire({
                icon: 'success',
                title: 'Success !',
                text: 'Unit Added !',
            }).then(function(result) {
                if (result.isConfirmed) {
                    window.history.go(-2);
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
<?php
include('../includes/back.php');

        ?>

     

<center>
<hr style="width: 88%;">
</center>
                    <div class="container">
        <div class="card">
            <div style="background-color:#4477CE;" class="card-header  text-white">
                <h2 >Add Unit</h2>
            </div>
            <div class="p-5 card-body">

                <form method="post" enctype="multipart/form-data">
                    <input type="hidden" name="course_id" value="<?php echo $course_id; ?>">
                    <div class="mb-3">
                        <label for="unit_name" class="form-label text-smooth">Unit Name:</label>
                        <input type="text" id="unit_name" placeholder="Enter Unit Name" name="unit_name" class="form-control" required>
                    </div>
                    <!-- <div class="mb-3">
    <label for="language" class="form-label text-smooth">Language:</label>
    <select id="language" name="course_language" class="form-control" required>
        <option value="english">English</option>
        <option value="urdu">Urdu</option>
        <option value="arabic">Arabic</option>
    </select>
</div> -->
                    <button type="submit" class="btn text-white web-button" id="submitBtn">
    <div id="loadingSpinner"></div> <!-- Container for the loading spinner -->
    <span><i class="fas me-2 fa-plus-circle"></i> Add Unit</span>
</button>
                </form>
            </div>
            </div>
        </div>
    </div>
    <?php include('../includes/footer.php')?>
</body>

</html>