<?php
// error_log(E_ALL);
// ini_set('disply_errors',1);
session_start();
include_once("../includes/head.php");
include_once("../includes/authentication.php");
 $_SESSION['back_to'] = 'admin_home';
if($role === 'learner'){
    header('Location: ../no_access');
    exit;
    }
?>
<link rel="stylesheet" href="assets/css/users.css">
</head>
<style>


table{
    font-size:13px !important;
}

table td, table th {
    padding: 0.75rem; /* Example: Set padding for all cells */
}

table td.td.text-center {
    padding: 0.75rem; /* Match other cells' padding */
    display: flex;
    align-items: center; /* Ensures child elements align vertically */
    justify-content: center; /* Centers the icons horizontally */
}


</style>
<?php
// pagination
$itemsPerPage = 30;
$currentPage = isset($_GET['page']) ? intval($_GET['page']) : 1;
$currentPage = max(1, $currentPage);
$offset = ($currentPage - 1) * $itemsPerPage;
$users = array();
if (isset($_GET['search'])) {
  // Modify the query to include the search term in the WHERE clause
  $searchTerm = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : '';
  $query = "SELECT * FROM users WHERE name LIKE '%$searchTerm%' OR registration_number LIKE '%$searchTerm%'";
  $result = mysqli_query($conn, $query);
  while ($row = mysqli_fetch_assoc($result)) {
    $users[] = $row;
  }
} else {
  $sortOrder = isset($_GET['sort']) && $_GET['sort'] === "asc" ? "ASC" : "DESC";
  // Fetch users from the database based on pagination
  $query = "SELECT * FROM users ORDER BY created_at $sortOrder LIMIT $offset, $itemsPerPage";
  $result = mysqli_query($conn, $query);
  while ($row = mysqli_fetch_assoc($result)) {
    $users[] = $row;
  }
}
$totalItems = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM users"));
$totalPages = ceil($totalItems / $itemsPerPage);
?>

<body>
  <?php include_once("../includes/navbar.php"); ?>
  <div style="margin-top:100px;" class="container-fluid" id="wrapper">

    <div class="row p-3">
      <?php include_once("../includes/admin_panel_sidebar.php"); ?>
      <main class="col-md-9 ms-sm-auto col-lg-9 px-md-3 container-fluid" id="content_wrapper">
        <div class="m-0">
          <div style="height:100%;" class="card mb-4">
      <div class="card-header p-2 web-color text-white">

   
        <h2 class="text-start fs-4 text-white text-center">Users</h2>
   

 
</div>

            <div  class="card-body">
              <div class="row mt-1">
                <div class="col-md-12">
                  <form method="GET" class="mb-3" id="searchForm">
                    <?php
                    $users_for_suggestion = array();
                    $query_for_suggestion = "SELECT registration_number, name,tab_id FROM users";
                    $result_for_suggestion = mysqli_query($conn, $query_for_suggestion);
                    while ($row_for_suggestion = mysqli_fetch_assoc($result_for_suggestion)) {
                      $users_for_suggestion[] = $row_for_suggestion;
                    }
                    ?>
                    <datalist id="userList">
                      <?php foreach ($users_for_suggestion as $user_for_suggestion): ?>
                     <option value="<?php echo htmlspecialchars($user_for_suggestion['registration_number']); ?>">
    <?php echo $user_for_suggestion['name'] ;?> | Record ID : <?php echo $user_for_suggestion['tab_id']; ?>
</option>



                      <?php endforeach; ?>
                    </datalist>
                       <div class="input-group">
                <input type="text" style="border-radius: 0px 0px 0px 0px !important;" class="form-control" name="search"
                    placeholder="Type User Name or Registration Number" aria-label="Search" id="searchInput"
                    required value="<?php echo isset($_GET['search']) ? $_GET['search'] : ''; ?>" list="userList">
              
                  <button style="border-radius: 0px 0px 0px 0px;" class="btn web-color text-white" type="submit">
  <i class="bi bi-search"></i>
</button>
<a href="users/users" class="btn btn-secondary" style="border-radius: 0px 3px 3px 0px;">
  <i class="bi bi-arrow-clockwise"></i>
</a>

               
            </div>
                  </form>
                </div>
                  <hr>
              </div>
                 
                
                <div class="d-flex flex-wrap p-0 justify-content-center">
                     <div class="me-lg-auto me-xl-auto">
        <?php if (hasPermission('Add User', $_SESSION['permissions'])) {?>
       <a id="addUserButton" href="auth/add_user" class="btn btn-sm text-nowrap" data-toggle="tooltip" title="Add User">
  <i class="bi bi-person-plus fs-6"></i> Add User
</a>
 
        <?php } ?>

      </div>
             <?php if (!isset($_GET['search'])): ?>
    <div class="me-lg-auto me-xl-auto">
        <nav aria-label="User Pagination">
            <ul class="pagination justify-content-center">
                <li class="page-item <?php echo ($currentPage <= 1) ? 'disabled' : ''; ?>">
                    <a class="page-link" href="users/users" aria-label="First">
                        <span aria-hidden="true">&laquo;&laquo;</span>
                    </a>
                </li>
                <?php
                $visiblePagesDesktop = 7;
                $visiblePagesMobile = 5;

                $visiblePages = $visiblePagesDesktop; // Default to desktop visibility

                // Check if it's a mobile screen
                if (isset($_SERVER['HTTP_USER_AGENT']) && strpos($_SERVER['HTTP_USER_AGENT'], 'Mobile') !== false) {
                    $visiblePages = $visiblePagesMobile;
                }

                $startPage = max(1, floor(min($currentPage - ($visiblePages - 1) / 2, $totalPages - $visiblePages + 1)));
                $endPage = min(ceil($startPage + $visiblePages - 1), $totalPages);

                $pageQueryString = isset($_GET['search']) ? "&search=$searchTerm&page=" : "?page=";
                $baseURL = strtok($_SERVER['REQUEST_URI'], '?');

                if ($currentPage > 1) {
                    echo '<li class="page-item">';
                    echo '<a class="page-link" href="' . $baseURL . $pageQueryString . ($currentPage - 1) . '" aria-label="Previous">';
                    echo '<span aria-hidden="true">&laquo;</span>';
                    echo '</a>';
                    echo '</li>';
                }

                for ($i = $startPage; $i <= $endPage; $i++) {
                    echo '<li class="page-item' . ($currentPage == $i ? ' active' : '') . '">';
                    echo '<a class="page-link" href="' . $baseURL . $pageQueryString . $i . '">' . $i . '</a>';
                    echo '</li>';
                }

                if ($currentPage < $totalPages) {
                    echo '<li class="page-item">';
                    echo '<a class="page-link" href="' . $baseURL . $pageQueryString . ($currentPage + 1) . '" aria-label="Next">';
                    echo '<span aria-hidden="true">&raquo;</span>';
                    echo '</a>';
                    echo '</li>';
                }
                ?>
                <li class="page-item <?php echo ($currentPage >= $totalPages) ? 'disabled' : ''; ?>">
                    <a class="page-link" href="<?php echo $baseURL . $pageQueryString . $totalPages; ?>" aria-label="Last">
                        <span aria-hidden="true">&raquo;&raquo;</span>
                    </a>
                </li>
            </ul>
        </nav>
    </div>
         <div class="">
        <?php if (hasPermission('User Change Logs', $_SESSION['permissions'])) {?>
        <a href="users/user_changes_bySearch" class="btn-sm btn text-dark fw-bold text-decoration-underline text-right ms-auto">User Change Logs</a>
        <?php } ?>

      </div>
<?php endif; ?>

                
    </div>
   
              <div class="col mt-0">
    <div class="table-container table-responsive">
                <table  class="table table-striped table-hover">
                  <thead>
                         <th class="th  text-nowrap">Reg #</th>
                      <th class="th  text-nowrap px-5">Name</th>
                      <th class="th  text-nowrap py-0" id="registrationDateHeader">
                        Register Date
                       <button type="button" data-toggle="tooltip" title="Get Records By Ascending/Descending Dates" name="sorting-submit" class="btn" id="sortingButton">
  <i class="bi bi-arrow-down-up m-0 p-0 text-white"></i>
</button>

                      </th>
                      <th class="th px-5 text-nowrap text-center">Role</th>
                      <th class="th px-5 text-nowrap text-center">Enrollment</th>
                      <th class="th px-5 text-nowrap  text-center">Actions</th>
                   
                  </thead>
                  <?php
                  $number = ($currentPage - 1) * $itemsPerPage + 1;
                  foreach ($users as $user): ?>
                    <tr id="user_<?php echo $user['tab_id']; ?>">
                      
                     <td class="fw-bold text-secondary ">
<?php echo $user['registration_number']; ?>
</td>

                     <td class="fw-bold text-secondary px-5 ">
  <?php
    $fullName = $user['name'];
    $names = explode(' ', $fullName); // Split the full name into an array of names

    // Display the first and last name (assuming the first name is the first element and the last name is the last element)
    echo $names[0] . ' ' . end($names);
  ?>
</td>

                      <td style="font-family:Arial !important;" class=" fw-bold text-secondary  ">
                        <?php
                        // Assuming $user['created_at'] contains the timestamp
                        $timestamp = strtotime($user['created_at']);
                        $formattedDate = date('d M Y', $timestamp);
                        echo $formattedDate;
                        ?>

                      </td>
                      <td style="text-transform: uppercase;" class="px-5 fw-bold text-center text-secondary ">
                        <?php echo $user['role']; ?>
                      </td>
                     
                      
                      <td class="text-center">
                      <?php if (hasPermission('Enroll User', $_SESSION['permissions'])) {?> <a class="text-center btn" href="courses/assign_course?id=<?php echo $user['tab_id'] ?>">
  <i class="bi bi-person-workspace"></i> Enroll
</a>
 <?php } ?>
                        <?php     $_SESSION['last_visited_page'] = 'users'; $_SESSION['source'] = 'users'; ?>
                      </td>
                  <td class="td text-center justify-content-center d-flex">
  <?php if (hasPermission('Update User', $_SESSION['permissions'])) { ?>
    <a href="users/update_user?id=<?php echo $user['tab_id']; ?>" class="text-decoration-none" data-toggle="tooltip" title="Edit User">
      <i class="bi bi-pencil-square text-primary fs-5 m-2"></i>
    </a>
  <?php } ?>
  <?php if (hasPermission('Generate User Report', $_SESSION['permissions'])) { ?>
    <a class="text-decoration-none" href="users/user_report?id=<?php echo $user['tab_id']; ?>" data-toggle="tooltip" title="View Completions Report">
      <i class="bi bi-file-earmark-text text-success fs-5 m-2"></i>
    </a>
  <?php } ?>
  <?php if (hasPermission('User Change Logs', $_SESSION['permissions'])) { ?>
    <a href="users/user_changes?id=<?php echo $user['tab_id']; ?>" class="text-dark text-decoration-none" data-toggle="tooltip" title="View Changes Made">
      <i class="bi bi-clock-history m-2 fs-5"></i>
    </a>
  <?php } ?>
  <?php if (hasPermission('Delete User', $_SESSION['permissions'])) { ?>
    <span onclick="moveToArchive('<?php echo $user['tab_id']; ?>')" class="">
      <i class="bi bi-trash text-danger m-2 fs-5"></i>
    </span>
  <?php } ?>
</td>

                    </tr>
                  <?php endforeach; ?>
                  </tbody>
                </table>
              </div>
    
   <?php if (!isset($_GET['search'])): ?>
    <div class="me-lg-auto me-xl-auto">
        <nav aria-label="User Pagination">
            <ul class="pagination justify-content-center">
                <li class="page-item <?php echo ($currentPage <= 1) ? 'disabled' : ''; ?>">
                 <a class="page-link" href="users/users" aria-label="First">
  <i class="bi bi-chevron-double-left"></i>
</a>
                </li>
                <?php
                $visiblePagesDesktop = 7;
                $visiblePagesMobile = 5;

                $visiblePages = $visiblePagesDesktop; // Default to desktop visibility

                // Check if it's a mobile screen
                if (isset($_SERVER['HTTP_USER_AGENT']) && strpos($_SERVER['HTTP_USER_AGENT'], 'Mobile') !== false) {
                    $visiblePages = $visiblePagesMobile;
                }

                $startPage = max(1, floor(min($currentPage - ($visiblePages - 1) / 2, $totalPages - $visiblePages + 1)));
                $endPage = min(ceil($startPage + $visiblePages - 1), $totalPages);

                $pageQueryString = isset($_GET['search']) ? "&search=$searchTerm&page=" : "?page=";
                $baseURL = strtok($_SERVER['REQUEST_URI'], '?');

                if ($currentPage > 1) {
                    echo '<li class="page-item">';
                    echo '<a class="page-link" href="' . $baseURL . $pageQueryString . ($currentPage - 1) . '" aria-label="Previous">';
                    echo '<span aria-hidden="true">&laquo;</span>';
                    echo '</a>';
                    echo '</li>';
                }

                for ($i = $startPage; $i <= $endPage; $i++) {
                    echo '<li class="page-item' . ($currentPage == $i ? ' active' : '') . '">';
                    echo '<a class="page-link" href="' . $baseURL . $pageQueryString . $i . '">' . $i . '</a>';
                    echo '</li>';
                }

                if ($currentPage < $totalPages) {
                    echo '<li class="page-item">';
                    echo '<a class="page-link" href="' . $baseURL . $pageQueryString . ($currentPage + 1) . '" aria-label="Next">';
                    echo '<span aria-hidden="true">&raquo;</span>';
                    echo '</a>';
                    echo '</li>';
                }
                ?>
                <li class="page-item <?php echo ($currentPage >= $totalPages) ? 'disabled' : ''; ?>">
                  <a class="page-link" href="<?php echo $baseURL . $pageQueryString . $totalPages; ?>" aria-label="Last">
  <i class="bi bi-chevron-double-right"></i>
</a>
                </li>
            </ul>
        </nav>
    </div>
<?php endif; ?>

  </div>
  </div>
                </div>
             
            
            </div>
          </div>
        </div>
    </div>
    
 
  </main>
  </div>
  </div>
  <script src="assets/js/users.js"></script>
<script>
  document.addEventListener("DOMContentLoaded", function () {
    const sortingButton = document.getElementById("sortingButton");
    let sortOrder = "<?php echo isset($_GET['sort']) ? $_GET['sort'] : 'desc'; ?>";

    sortingButton.addEventListener("click", function () {
      sortOrder = sortOrder === "desc" ? "asc" : "desc"; // Toggle sorting order
      // Reload the page with the updated sorting parameter
      const currentURL = new URL(window.location.href);
      currentURL.searchParams.set("sort", sortOrder);
      window.location.href = currentURL.toString();
    });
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
      if (xhr.readyState === 4) {
        if (xhr.status === 200) {
          Swal.fire({
            icon: 'success',
            title: 'Success!',
            text: xhr.responseText
          });

          var tableRow = document.getElementById('user_' + userId);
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

<?php include('../includes/footer.php')?>
</body>

</html>