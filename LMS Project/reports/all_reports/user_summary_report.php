<?php
error_reporting(E_ALL);
ini_set('display_errors',1);
session_start();
include_once("../../includes/head.php");
include_once("../../includes/authentication.php");
if ($role === 'learner') {
  header('Location: ../../no_access');
  exit;
}
?>

<link rel="stylesheet" href="assets/css/users.css">
</head>

<style>
  .pagination {
    display: flex;
    justify-content: center;
    margin-top: 20px;
  }

  @media (max-width: 767px) {
    .pagination {
      flex-wrap: wrap;
    }

    .pagination .page-item {
      flex: 0 0 20%;
      max-width: 20%;
    }
  }
</style>

<?php
// Pagination
$itemsPerPage = 50;
$currentPage = isset($_GET['page']) ? intval($_GET['page']) : 1;
$currentPage = max(1, $currentPage);
$offset = ($currentPage - 1) * $itemsPerPage;
$users = array();

if (isset($_GET['search'])) {
  // Fetching by search 
  $searchTerm = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : '';
$query = "SELECT u.*, COUNT(ac.course_id) AS total_courses, SUM(cc.status) AS completed_courses, ulh.login_time
          FROM users u
          LEFT JOIN assigned_courses ac ON u.tab_id = ac.user_tab_id
          LEFT JOIN completed_courses cc ON u.tab_id = cc.user_tab_id AND ac.course_id = cc.course_id
          LEFT JOIN user_log_history ulh ON u.tab_id = ulh.user_tab_id
          WHERE u.name LIKE '%$searchTerm%' OR u.registration_number LIKE '%$searchTerm%'
          GROUP BY u.tab_id, ulh.login_time";

  $result = mysqli_query($conn, $query);

  while ($row = mysqli_fetch_assoc($result)) {
    $users[] = $row;
  }
   $refreshButton = true;
} else {
  $sortOrder = isset($_GET['sort']) && $_GET['sort'] === "desc" ? "DESC" : "ASC";
  // Fetch users from the database based on pagination
  $query = "SELECT u.*, COUNT(ac.course_id) AS total_courses, SUM(cc.status) AS completed_courses, ulh.login_time
FROM users u
LEFT JOIN assigned_courses ac ON u.tab_id = ac.user_tab_id
LEFT JOIN completed_courses cc ON u.tab_id = cc.user_tab_id AND ac.course_id = cc.course_id
LEFT JOIN user_log_history ulh ON u.tab_id = ulh.user_tab_id
GROUP BY u.tab_id, ulh.login_time
ORDER BY u.created_at $sortOrder LIMIT $offset, $itemsPerPage
";
  $result = mysqli_query($conn, $query);

  while ($row = mysqli_fetch_assoc($result)) {
    $users[] = $row;
  }
}

$totalItems = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM users"));
$totalPages = ceil($totalItems / $itemsPerPage);
?>

<body>
  <?php include("../../includes/navbar.php"); ?>

  <div style="margin-top: 100px;" class="container-fluid">
    <div class="row p-3">
      <?php include_once("../../includes/admin_panel_sidebar.php"); ?>
      <main class="col-md-9 ms-sm-auto col-lg-9 px-md-3 container-fluid" id="content_wrapper">
        <div class="card">
          <?php include('tab_bar.php'); ?>
          <div class="card-body">
            <div class="row mt-1">
              <div class="col-md-12">
                <form method="GET" class="mb-3" id="searchForm">
                  <?php
                  $users_for_suggestion = array();
                  $query_for_suggestion = "SELECT registration_number, name FROM users";
                  $result_for_suggestion = mysqli_query($conn, $query_for_suggestion);

                  while ($row_for_suggestion = mysqli_fetch_assoc($result_for_suggestion)) {
                    $users_for_suggestion[] = $row_for_suggestion;
                  }
                  ?>
                  <datalist id="userList">
                    <?php foreach ($users_for_suggestion as $user_for_suggestion): ?>
                      <option value="<?php echo htmlspecialchars($user_for_suggestion['registration_number']); ?>">
                        <?php echo htmlspecialchars($user_for_suggestion['name']); ?>
                      </option>
                    <?php endforeach; ?>
                  </datalist>
                  <div class="input-group mb-3">
                    <input type="text" class="form-control" name="search"
                      placeholder="Type User Name or Registration Number" aria-label="Search" id="searchInput" required
                      value="<?php echo isset($_GET['search']) ? $_GET['search'] : ''; ?>" list="userList">
                    <div class="input-group-append">
                      <button style="border-radius: 0px 3px 3px 0px; background-color: #4477CE !important;"
                        class="btn text-white p-3" type="submit"><i class="fas fa-search"></i></button>
                    </div>
                
                                        <div class="input-group-append">
                                            <a href="reports/all_reports/user_summary_report" style="border-radius: 0px 3px 3px 0px; background-color: #718597 !important;"
                        class="btn text-white p-3">
                                                <i class="fas fa-sync"></i>
                                            </a>
                                        </div>
                                   
                  </div>
                </form>
              </div>
            </div>
            <div class="row">
              <?php if (!isset($_GET['search'])): ?>
                <nav aria-label="User Pagination" class="">
                  <ul class="pagination justify-content-center">
                    <li class="page-item">
                      <a class="page-link" href="reports/all_reports/user_summary_report" aria-label="First">
                        <span aria-hidden="true">&laquo;&laquo;</span>
                      </a>
                    </li>
                    <?php
                    $visiblePages = 10;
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
                      echo '<li class="page-item ' . ($currentPage == $i ? 'active' : '') . '">';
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
                    <li class="page-item">
                      <a class="page-link" href="<?php echo $baseURL . $pageQueryString . $totalPages; ?>"
                        aria-label="Last">
                        <span aria-hidden="true">&raquo;&raquo;</span>
                      </a>
                    </li>
                  </ul>
                </nav>
              <?php endif; ?>
              <div class="col mt-3">
                <div class="table-container table-responsive">
                  <table class="table table-hover">
                    <thead  class="mb-3">
                      <th class=" web-color text-white">#</th>
                      <th class=" web-color text-white">Name</th>
                      <th class="text-nowrap py-0 web-color text-white" id="registrationDateHeader"> Register Date
                        <button type="button" data-toggle="tooltip" title="Get Records By Ascending/Descending Dates"
                          name="sorting-submit" class="btn" id="sortingButton">
                          <i style="color:#F8DE22;" class="fas  fa-sort"></i>
                        </button>
                      </th>
                      <th class="web-color text-white">Role</th>
                      <th class="web-color text-white">Status</th>
                      <th class="web-color text-white">Completed</th>
                      <th class="web-color text-white">Last Login</th>
                    </thead>

                    <tbody>
  <?php
  $number = ($currentPage - 1) * $itemsPerPage + 1;
  foreach ($users as $user):
  ?>
    <tr>
      <td class="">
        <?php echo $number++; ?>
      </td>
      <td class="text-secondary fw-bold">
        <?php
        $name = ucwords(strtolower($user['name']));
     
        echo $name 
        ?>
      </td>
      <td style="font-family: Arial !important;" class="text-secondary fw-bold">
    <?php
    if ($user['created_at'] !== null) {
        $timestamp = strtotime($user['created_at']);
        $formattedDate = date('d M Y', $timestamp);
        
        
        $year = date('Y', $timestamp);
        if ($year < 2000) {
            echo "Not Available";
        } else {
            echo $formattedDate;
        }
    } else {
        echo "Not Available"; 
    }
    ?>
</td>

      <td style="text-transform: capitalize;" class="text-secondary fw-bold">
        <?php echo $user['role']; ?>
      </td>
      <td>
    <span class="fw-bold <?php echo ($user['status'] == 1) ? 'text-success status-on' : 'text-danger status-off'; ?>">
        <?php echo ($user['status'] == 1) ? 'Active' : 'Inactive'; ?>
    </span>
</td>

      <td class="text-secondary fw-bold">
        <?php
        $completedCourses = $user['completed_courses'];
        echo ($completedCourses !== null && $completedCourses !== '') ? $completedCourses . ' out of ' . $user['total_courses'] : ' 0 out of ' . $user['total_courses'];
        ?>
      </td>
    <td class="text-secondary fw-bold">
    <?php
    if ($user['login_time'] !== null) {
        $loginTime = strtotime($user['login_time']);

        if ($loginTime !== false) {
            $currentTime = time();
            $timeDiff = $currentTime - $loginTime;

            $days = floor($timeDiff / (60 * 60 * 24)); 
            $hours = floor(($timeDiff % (60 * 60 * 24)) / 3600); 
            $minutes = floor(($timeDiff % 3600) / 60); 

            if ($days > 0) {
                echo $days . " day" . ($days > 1 ? "s" : "") . ", " . $hours . " hour" . ($hours > 1 ? "s" : "") . ", " . $minutes . " minute" . ($minutes > 1 ? "s ago" : " ago");
            } elseif ($hours > 0) {
                echo $hours . " hour" . ($hours > 1 ? "s" : "") . ", " . $minutes . " minute" . ($minutes > 1 ? "s ago" : " ago");
            } elseif ($minutes > 0) {
                echo $minutes . " minute" . ($minutes > 1 ? "s ago" : " ago");
            } else {
                echo "Just now";
            }
        } else {
            echo "Not Available";
        }
    } else {
        echo "Not Available";
    }
    ?>
</td>


    </tr>
  <?php endforeach; ?>
</tbody>

                    </table>
                </div>
            </div>
            <?php if (!isset($_GET['search'])): ?>
                <nav aria-label=" User Pagination" class="mt-4">
                          <ul class="pagination justify-content-center">
                            <li class="page-item">
                              <a class="page-link" href="reports/all_reports/user_summary_report" aria-label="First">
                                <span aria-hidden="true">&laquo;&laquo;</span>
                              </a>
                            </li>
                            <?php
                            $visiblePages = 10;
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
                              echo '<li class="page-item ' . ($currentPage == $i ? 'active' : '') . '">';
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
                            <li class="page-item">
                              <a class="page-link" href="<?php echo $baseURL . $pageQueryString . $totalPages; ?>"
                                aria-label="Last">
                                <span aria-hidden="true">&raquo;&raquo;</span>
                              </a>
                            </li>
                          </ul>
                          </nav>
                        <?php endif; ?>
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
      let sortOrder = "<?php echo isset($_GET['sort']) ? $_GET['sort'] : 'asc'; ?>";
      sortingButton.addEventListener("click", function () {
        sortOrder = sortOrder === "asc" ? "desc" : "asc";
        const currentURL = new URL(window.location.href);
        currentURL.searchParams.set("sort", sortOrder);
        window.location.href = currentURL.toString();
      });
    });

    const tableContainer = document.querySelector(".table-container");

    document.addEventListener("DOMContentLoaded", function () {

      const tableContainer = document.querySelector(".table-container");

      let isMouseDown = false;
      let startX, startY, scrollLeft, scrollTop;

      tableContainer.addEventListener("contextmenu", function (event) {
        event.preventDefault(); 
      });

      tableContainer.addEventListener("mousedown", function (event) {
        if (event.button === 2) { 
          isMouseDown = true;
          startX = event.pageX - tableContainer.offsetLeft;
          startY = event.pageY - tableContainer.offsetTop;
          scrollLeft = tableContainer.scrollLeft;
          scrollTop = tableContainer.scrollTop;
          tableContainer.style.cursor = "grabbing"; 
          event.preventDefault();
        }
      });

      tableContainer.addEventListener("mouseleave", function () {
        if (isMouseDown) {
          isMouseDown = false;
          tableContainer.style.cursor = "grab";
        }
      });

      tableContainer.addEventListener("mouseup", function () {
        if (isMouseDown) {
          isMouseDown = false;
          tableContainer.style.cursor = "grab"; 
        }
      });

      tableContainer.addEventListener("mousemove", function (event) {
        if (!isMouseDown) return;
        event.preventDefault();
        const x = event.pageX - tableContainer.offsetLeft;
        const y = event.pageY - tableContainer.offsetTop;
        const walkX = (x - startX) * 2; 
        const walkY = (y - startY) * 2;
        tableContainer.scrollLeft = scrollLeft - walkX;
        tableContainer.scrollTop = scrollTop - walkY;
      });
    });
  </script>

</body>

</html>