<?php
session_start();
include_once "../includes/head.php";
include_once "../includes/authentication.php";
include_once "../includes/config.php";
$_SESSION['back_to'] = 'archives/archive_panel';
// Pagination variables
$recordsPerPage = 30;
$page = isset($_GET['page']) ? $_GET['page'] : 1;
$offset = ($page - 1) * $recordsPerPage;

// Search functionality
$search = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : '';
$searchCondition = !empty($search) ? " WHERE name LIKE '%$search%' OR registration_number LIKE '%$search%'" : '';

// Fetch archived users with their last login time from the user_log_history table
$sql = "SELECT au.*, ulh.login_time AS last_login_time
        FROM archive_users AS au
        LEFT JOIN (
            SELECT user_tab_id, MAX(login_time) AS login_time
            FROM user_log_history
            GROUP BY user_tab_id
        ) AS ulh ON au.user_tab_id = ulh.user_tab_id
        $searchCondition
        ORDER BY last_login_time DESC
        LIMIT $offset, $recordsPerPage";


$result = mysqli_query($conn, $sql);

// Check for errors in the query
if (!$result) {
    die("Error: " . mysqli_error($conn));
}
?>


<body>
    <?php include"../includes/navbar.php"; ?>
    <div style="margin-top:100px;" class="container-fluid">
      

       <div class="row p-3">
                <!-- Sidebar (visible on larger screens) -->
                <?php include_once("../includes/admin_panel_sidebar.php"); ?>
                <!-- Content (visible on all screens) -->
                <main class="col-md-9 ms-sm-auto col-lg-9 px-md-3 container-fluid" id="content_wrapper">
                    <div class="card container-fluid p-0">
                    <div class="web-color fs-4 text-white card-header text-center">

        <span>Archived Users</span>
        <span id="js_report_printer"></span>
    
    
</div>



            <div class="card-body">
                
                    <div class="d-flex">
        <form method="GET" class="ms-auto flex-grow-1">
            <?php
            $users_for_suggestion = array();
            $query_for_suggestion = "SELECT user_tab_id, name, registration_number FROM archive_users";
            $result_for_suggestion = mysqli_query($conn, $query_for_suggestion);

            while ($row_for_suggestion = mysqli_fetch_assoc($result_for_suggestion)) {
                $users_for_suggestion[] = $row_for_suggestion;
            }
            ?>
            <datalist id="userList">
                <?php foreach ($users_for_suggestion as $user_for_suggestion): ?>
                    <option value="<?php echo htmlspecialchars($user_for_suggestion['registration_number']); ?>">
                        <?php echo $user_for_suggestion['name']; ?> | Record ID : <?php echo $user_for_suggestion['user_tab_id']; ?>
                    </option>
                <?php endforeach; ?>
            </datalist>
            <div class="input-group">
                <input type="text" style="border-radius: 0px 0px 0px 0px !important;" class="form-control" name="search"
                    placeholder="Type User Name or Registration Number" aria-label="Search" id="searchInput"
                    required value="<?php echo isset($_GET['search']) ? $_GET['search'] : ''; ?>" list="userList">
              
                    <button style="border-radius: 0px 0px 0px 0px;"
                        class="btn web-color text-white " type="submit"><i class="fas fa-search"></i></button>
                         <a type="submit" href="archives/archives" class="btn btn-secondary" style="border-radius: 0px 3px 3px 0px;">
                    <i class="fas fa-refresh"></i>
                </a>
               
            </div>
        </form>
    </div>
   <hr>
 <div class="container d-flex justify-content-center mt-3">
   <div class="container d-flex justify-content-center mt-3">
    <!-- Pagination -->
    <?php
    // Fetch total records count
    $totalRecordsQuery = mysqli_query($conn, "SELECT COUNT(*) as total FROM archive_users");
    $totalRecords = mysqli_fetch_assoc($totalRecordsQuery)['total'];
    $totalPages = ceil($totalRecords / $recordsPerPage);

    // Calculate the range of pages to display
    $startPage = max(1, $page - 2);
    $endPage = min($totalPages, $startPage + 4);

    echo "<ul class='pagination'>";

    // Go to First Page button
    echo "<li class='page-item " . (($page == 1) ? 'disabled' : '') . "'><a class='page-link' href='archives/archives?page=1'>     <span aria-hidden='true'>&laquo;&laquo;</span></a></li>";

    // Previous Page button
    $prevPage = ($page > 1) ? $page - 1 : 1;
    echo "<li class='page-item " . (($page == 1) ? 'disabled' : '') . "'><a class='page-link' href='archives/archives?page=$prevPage'><span aria-hidden='true'>&laquo;</span></a></li>";

    // Page buttons
    for ($i = $startPage; $i <= $endPage; $i++) {
        $activeClass = ($i == $page) ? 'active' : ''; // Add 'active' class if current page
        echo "<li class='page-item $activeClass'><a class='page-link' href='archives/archives?page=$i'>$i</a></li>";
    }

    // Next Page button
    $nextPage = ($page < $totalPages) ? $page + 1 : $totalPages;
    echo "<li class='page-item " . (($page == $totalPages) ? 'disabled' : '') . "'><a class='page-link' href='archives/archives?page=$nextPage'> <span aria-hidden='true'>&raquo</a></li>";

    // Go to Last Page button
    echo "<li class='page-item " . (($page == $totalPages) ? 'disabled' : '') . "'><a class='page-link' href='archives/archives?page=$totalPages'><span aria-hidden='true'>&raquo;&raquo;</span></a></li>";

    echo "</ul>";
    ?>
</div>

</div>



            
                <table style="font-size:12px;" class="table">
                    <thead>
                        <tr>
                            <th class="text-white web-color">Record ID</th>
                            <th class="text-white web-color">Name</th>
                            <th class="text-white web-color">Registration No</th>
                            <th class="text-white web-color">Status</th>
                            <th class="text-white web-color text-center">Action</th> <!-- New column for action buttons -->
                            <!-- Add more columns as needed -->
                        </tr>
                    </thead>
                    <tbody >
                        <?php
                        while ($row = mysqli_fetch_assoc($result)) {
                            echo "<tr>";
                            echo "<td class='text-secondary'>{$row['user_tab_id']}</td>";
                            echo "<td class='text-secondary'>{$row['name']}</td>";
                            echo "<td class='text-secondary'>{$row['registration_number']}</td>";
                      if (!empty($row['last_login_time'])) {
    echo "<td ><span class='text-danger fw-bold'>In-Active Since </span>: <span class='fw-bold'>" . date("j F Y", strtotime($row['last_login_time'])) . "</span></td>";
} else {
    echo "<td><span class='text-danger fw-bold'>In-Active</span></td>";
}


                            // Add more cells as needed
                           echo "<td class='text-center'><button class='btn btn-sm text-center' onclick='restoreUser({$row['user_tab_id']})'><i class='fas me-1 fa-undo'></i>Restore</button>";
                   if($role=='super-admin'){   echo "<button class='btn btn-sm text-center' onclick='deletePerm({$row['user_tab_id']})'><i class='fas me-1 fa-close'></i>Delete</button></td>";}


                            echo "</tr>";
                        }
                        ?>
                    </tbody>
                                </table>
                               
                                </div>
                        </div>
             


            </div>
        </div>


    </main>
    <?php include "../includes/footer.php"; ?>

  <script>
    function restoreUser(userId) {
        // Display confirmation dialog using SweetAlert
        Swal.fire({
            title: 'Are you sure?',
            text: 'You are about to restore this user.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes, restore it!'
        }).then((result) => {
            // Check if the user clicked the 'Yes' button
            if (result.isConfirmed) {
                // Proceed with the restoration
                $.ajax({
                    type: "POST",
                    url: "archives/restore_single.php",
                    data: { userId: userId },
                    success: function (response) {
                        if (response.indexOf("successfully restored") !== -1) {
                            Swal.fire({
                                icon: 'success',
                                title: 'User Restored!',
                                text: response,
                            }).then(() => {
                                // Reload the page or update the UI as needed
                                location.reload();
                            });
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Error Restoring User',
                                text: response,
                            });
                        }
                    },
                    error: function (xhr, status, error) {
                        Swal.fire({
                            icon: 'error',
                            title: 'AJAX Error',
                            text: error,
                        });
                    }
                });
            }
        });
    }
    

function deletePerm(userId) {
    // First, get the counts
    $.ajax({
        type: 'POST',
        url: 'archives/get_completions_counts.php',
        data: { userId: userId },
        dataType: 'json',
        success: function(response) {
            if (response.status === 'success') {
                const counts = response.counts;

                Swal.fire({
                    title: 'Are you sure?',
                    html: `You will not be able to revert this action. This will delete the user and related records permanently from archives.
                           <br><br>
                           <strong>Completed Units:</strong> ${counts.completedUnits}
                           <br>
                           <strong>Completed Lessons:</strong> ${counts.completedLessons}
                           <br>
                           <strong>Completed Courses:</strong> ${counts.completedCourses}`,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Yes, delete it!'
                }).then((result) => {
                    if (result.isConfirmed) {
                        // Proceed with deletion
                        $.ajax({
                            type: 'POST',
                            url: 'archives/delete_user.php',
                            data: { userId: userId },
                            dataType: 'json',
                            success: function(response) {
                                let title, text, icon;

                                if (response.status === 'success') {
                                    title = 'Deleted!';
                                    text = response.message;
                                    icon = 'success';

                                    // Format actions for display with tick icons
                                    let actions = response.actions ? response.actions.map((act) => `
                                        <li style="margin-bottom: 10px;">
                                            <i class="fas fa-check" style="color: green; margin-right: 5px;"></i>
                                            ${act}
                                        </li>
                                    `).join('') : '';

                                    // Add actions to the message if any
                                    if (actions) {
                                        text += `
                                            <br><br>
                                            <strong>Actions Taken:</strong>
                                            
                                            <ol style="text-align: left;" >
                                                ${actions}
                                            </ol>
                                        `;
                                    }
                                } else {
                                    title = 'Error!';
                                    text = response.message;
                                    icon = 'error';

                                    // Format errors and actions for display with tick icons
                                    let errors = response.errors ? response.errors.map((err) => `
                                        <li style="margin-bottom: 13px;">
                                            <i class="fas fa-times" style="color: red; margin-right: 5px;"></i>
                                            ${err}
                                        </li>
                                    `).join('') : '';
                                    let actions = response.actions ? response.actions.map((act) => `
                                        <li style="margin-bottom: 13px;">
                                            <i class="fas fa-check" style="color: green; margin-right: 5px;"></i>
                                            ${act}
                                        </li>
                                    `).join('') : '';

                                    // Combine formatted errors and actions
                                    if (errors || actions) {
                                        text += `
                                            <br><br>
                                            <strong>Details:</strong>
                                            <ol style="text-align: left;">
                                                ${errors}
                                                ${actions}
                                            </ol>
                                        `;
                                    }
                                }

                                Swal.fire({
                                    icon: icon,
                                    title: title,
                                    html: text,
                                    showCloseButton: true,
                                    confirmButtonColor: '#3085d6'
                                }).then(() => {
                                    // Refresh the page after the dialog is closed
                                    window.location.reload();
                                });
                            },
                            error: function(error) {
                                console.error('AJAX Error:', error);
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Oops...',
                                    text: 'An error occurred while processing the request.'
                                });
                            }
                        });
                    }
                });
            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'Error!',
                    text: response.message
                });
            }
        },
        error: function(error) {
            console.error('AJAX Error:', error);
            Swal.fire({
                icon: 'error',
                title: 'Oops...',
                text: 'An error occurred while fetching counts.'
            });
        }
    });
}





</script>

</body>
</html>
