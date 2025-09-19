<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);
include_once "../includes/head.php";
include_once("../includes/authentication.php");
$_SESSION['back_to'] = 'archives/archive_panel';
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $recordCounter = 0;
    $daysInput = $_POST['daysInput'];
    $checkLoginQuery = "
    SELECT ulh.user_tab_id, u.name, u.registration_number, ulh.login_time
    FROM user_log_history ulh
    INNER JOIN users u ON ulh.user_tab_id = u.tab_id
    WHERE ulh.login_time < NOW() - INTERVAL $daysInput DAY
    ORDER BY ulh.login_time ASC
";

    $loginResult = $conn->query($checkLoginQuery);
}
?>


<body>
    <?php include("../includes/navbar.php"); ?>
    
        <div style="margin-top:80px;" class="container-fluid" id="wrapper">

            <div class="row p-3">
                <!-- Sidebar (visible on larger screens) -->
                <?php include_once("../includes/admin_panel_sidebar.php"); ?>
                <!-- Content (visible on all screens) -->
                <main class="col-md-9 ms-sm-auto col-lg-9 px-md-3 container-fluid" id="content_wrapper">
                    <div class="card container-fluid p-0">
                    <div class="web-color card-header text-center">
    <div class="text-center">
       
            <span class="text-start fs-3 text-white">In-Active Users</span>
            <span class="fs-4 text-white" id="js_report_printer"></span>
     
        
    </div>
</div>


                        <div class=" table-responsive card-body">
                            <div class="d-flex">
            <!-- Fetch Form -->
            <form method="post" action="" class="d-flex w-100">
                <div class="ms-auto flex-grow-1">
                    <input type="number" class="form-control"
                        style="border-radius: 0px 0px 0px 0px !important;"
                        placeholder="Offline Since __ Days...." id="daysInput" name="daysInput"
                        min="1" required>
                </div>
                <button type="submit" class="btn web-color text-white" style="border-radius: 0px 0px 0px 0px;">
                    <i class="fas fa-search"></i>
                </button>
                <a type="submit" href="archives/move_to_archive" class="btn btn-secondary" style="border-radius: 0px 3px 3px 0px;">
                    <i class="fas fa-refresh"></i>
                </a>
            </form>
        </div><hr>
                            <table class="table table-striped table-bordered">
                                <?php
                                if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($loginResult)) {

                                    if ($loginResult->num_rows > 0) {
                                        ?>
                                        <div class="my-3 mx-auto text-center d-block">
                                            <!-- Trigger Form -->
                                            <form class="text-center" method="post" id="archive_all_form"
                                                action="archives/archives_move_bulk">
                                                <input type="hidden" name="move" value="move">
                                                <input type="hidden" name="daysInput" value="<?php echo $daysInput ?>">
                                                <button type="button" class="btn btn-danger text-center"
                                                    onclick="confirmArchive()">
                                                    <i class="fa-solid fa-boxes-packing me-2"></i> Archive All
                                                </button>

                                            </form>
                                        </div>



                                        <div class="col-md-12">

                                            <table class="table table-bordered">
                                                <thead class="thead-dark">
                                                    <tr>
                                                        <th>User Tab ID</th>
                                                        <th>Name</th>
                                                        <th>Registration Number</th>
                                                        <th colspan="2">Last Login</th>
                                                        <th>Action</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php
                                                    while ($row = $loginResult->fetch_assoc()) {
                                                        $recordCounter++;
                                                        echo "<tr id='row_{$row['user_tab_id']}'>";
                                                        echo "<td class='py-0' style='vertical-align:middle;'>" . $row["user_tab_id"] . "</td>";
                                                        echo "<td class='py-0' style='vertical-align:middle;'>" . $row["name"] . "</td>";
                                                        echo "<td class='py-0' style='vertical-align:middle;'>" . $row["registration_number"] . "</td>";
                                                        $loginDateTime = $row["login_time"];
                                                        $formattedDate = date("M j, Y", strtotime($loginDateTime));
                                                        $formattedTime = date("h:i A", strtotime($loginDateTime));
                                                        echo "<td class='py-0' style='vertical-align:middle;'>" . $formattedDate . "</td>";
                                                        echo "<td class='py-0' style='vertical-align:middle;'>" . $formattedTime . "</td>";
                                                        echo "<td><button onclick='moveToArchive({$row['user_tab_id']})' class='btn-outline btn'><i class='text-danger fa-solid fa-boxes-packing me-2'></i><span style='font-size:12px;'>Archive</span></button></td>";
                                                        echo "</tr>";
                                                    }
                                                    ?>

                                                    <?php echo '<script>var phpRecordCounter = ' . $recordCounter . ';</script>'; ?>

                                                    <?php
                                    } else {
                                        echo "<p class='mt-4'>No records found.</p>";
                                    }
                                } else {
                                    echo "<span class='fw-bold'>Search For In Active Users</span>";
                                }
                                ?>
                                        </tbody>
                                    </table>
                                </div>
                        </div>
             


            </div>
        </div>


    </main>

    <script>
        function confirmArchive() {
            // Use SweetAlert for a confirmation dialog
            Swal.fire({
                title: 'Are you sure?',
                text: 'You want to archive all items.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Yes, archive it!'
            }).then((result) => {
                if (result.isConfirmed) {
                    // Display a loading message
                    Swal.fire({
                        title: 'Archiving in progress',
                        html: 'This may take a bit longer as you are moving data in bulk.<br>Please wait...  <div id="loading-spinner" style="display: none;"><i class="fa fa-spinner fa-spin"></i> Archiving...</div>',
                        icon: 'info',
                        allowOutsideClick: false,
                        showConfirmButton: false
                    });

                    // Manually submit the form
                    document.getElementById("archive_all_form").submit();
                }
            });
        }
    </script>

    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const form = document.querySelector("form");
            const submitButton = form.querySelector("button");

            form.addEventListener("submit", function () {
                // Set the button text to "Working on it..." during form submission
                submitButton.innerHTML = '<i class="fas fa-spinner fa-spin"></i><span class="text-nowrap fs-6">Working on it...</span>';

                // Optionally, you can disable the button during form submission
                submitButton.disabled = true;
            });

            // Handle loading state once the page is fully loaded
            window.onload = function () {
                // Set the button text back to "Apply Filters" once the page is loaded
                submitButton.innerHTML = '<i class="fas fa-search"></i>';

                // Optionally, enable the button once the page is loaded
                submitButton.disabled = false;
            };
        });
    </script>
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            // Access the PHP counter value in JavaScript
            var counterValue = phpRecordCounter;

            // Get the element where you want to display the text
            var reportPrinter = document.getElementById("js_report_printer");

            // Set initial text
            reportPrinter.innerText = "Fetching Records.....";

            // Check if the counter value is available
            if (counterValue !== undefined) {
                // Update the text with the counter value
                reportPrinter.innerText = " : " + counterValue;
            }
        });

        function moveToArchive(userId) {
            // Display confirmation prompt with SweetAlert
            Swal.fire({
                title: 'Are you sure?',
                text: 'You are about to move this user to the archive.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, move to archive'
            }).then((result) => {
                if (result.isConfirmed) {
                    // User clicked "Yes," proceed with the AJAX request
                    executeMoveToArchive(userId);
                }
            });
        }
        function executeMoveToArchive(userId) {
            // Send an AJAX request to move the specific user to the archive
            var xhr = new XMLHttpRequest();
            xhr.open("POST", "archives/move_to_archive_single.php", true);
            xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
            xhr.onreadystatechange = function () {
                if (xhr.readyState == 4) {
                    if (xhr.status == 200) {

                        Swal.fire({
                            icon: 'success',
                            title: 'Success!',
                            text: xhr.responseText
                        });


                        var tableRow = document.getElementById('row_' + userId);
                        if (tableRow) {
                            tableRow.remove();
                        }
                    } else {

                        Swal.fire({
                            icon: 'error',
                            title: 'Error!',
                            text: 'An error occurred while moving the user to the archive.'
                        });
                    }
                }
            };
            xhr.send("userId=" + userId);
        }

    </script>
</body>