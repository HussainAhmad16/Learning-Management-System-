<?php
// error_reporting(E_ALL);
// ini_set('display_errors', 1);
session_start();
include_once("../includes/head.php");
include_once("../includes/disable_cache.php");
include_once("../includes/authentication.php");
 $_SESSION['back_to'] = 'js_back';
if ($role === 'learner') {
  header('Location: ../no_access');
  exit;
}
?>

</head>

<style>
  .pagination {
    display: flex;
    justify-content: center;
    margin-top: 20px;
  }

  @media (max-width: 767px) {
    .pagination {
    }
.pagination .page-link {
      padding: 0.5rem 0.65rem; /* Make buttons smaller */
      font-size: 0.7rem; /* Adjust font size */
    }
    .parent{
    font-size:0.7em !important;
  }
  .fa-search{
      font-size:0.8em;
  }
  #searchInput{
      font-size:0.9em;
  }
 
  }
  table{
    font-size:0.9em;
  }



</style>

<?php
$itemsPerPage = 20;
$currentPage = isset($_GET['page']) ? intval($_GET['page']) : 1;
$currentPage = max(1, $currentPage);
$offset = ($currentPage - 1) * $itemsPerPage;
$users = [];

// Function to calculate course progress
function calculateCourseProgress($conn, $courseId, $userId)
{
    $sql = "SELECT COUNT(*) AS total_units FROM units WHERE course_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $courseId);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $totalUnits = $row['total_units'];
    } else {
        $totalUnits = 0;
    }

    $sql = "SELECT COUNT(*) AS completed_units FROM completed_units WHERE user_tab_id = ? AND unit_id IN (SELECT unit_id FROM units WHERE course_id = ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ii", $userId, $courseId);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $completedUnits = $row['completed_units'];
    } else {
        $completedUnits = 0;
    }

    $courseProgress = ($totalUnits > 0) ? ($completedUnits / $totalUnits) * 100 : 0;

    return $courseProgress;
}

// Main query
if (isset($_GET['search'])) {
    $searchTerm = isset($_GET['search']) ? '%' . mysqli_real_escape_string($conn, $_GET['search']) . '%' : '';
 $stmt = $conn->prepare("SELECT SQL_CALC_FOUND_ROWS u.*, COUNT(ac.course_id) AS total_courses, 
              SUM(cc.status) AS completed_courses, MAX(ulh.login_time) AS last_login_time, 
              GROUP_CONCAT(c.course_category) AS enrolled_categories
              FROM users u
              LEFT JOIN assigned_courses ac ON u.tab_id = ac.user_tab_id
              LEFT JOIN completed_courses cc ON u.tab_id = cc.user_tab_id AND ac.course_id = cc.course_id
              LEFT JOIN courses c ON ac.course_id = c.course_id
              LEFT JOIN user_log_history ulh ON u.tab_id = ulh.user_tab_id
              WHERE (u.name LIKE ? OR u.registration_number LIKE ?)
              GROUP BY u.tab_id
              ORDER BY u.created_at DESC LIMIT ?, ?");

    
    if (!$stmt) {
        die('Error in query: ' . mysqli_error($conn));
    }

    $stmt->bind_param("ssii", $searchTerm, $searchTerm, $offset, $itemsPerPage);
} else {
    $sortOrder = isset($_GET['sort']) && $_GET['sort'] === "asc" ? "ASC" : "DESC";
$stmt = $conn->prepare("SELECT 
                            SQL_CALC_FOUND_ROWS u.*, 
                            COUNT(DISTINCT ac.course_id) AS total_courses,
                            (SELECT COUNT(DISTINCT cc_sub.course_id) 
                             FROM completed_courses AS cc_sub 
                             WHERE u.tab_id = cc_sub.user_tab_id) AS completed_courses, 
                            MAX(ulh.login_time) AS last_login_time, 
                            GROUP_CONCAT(c.course_category) AS enrolled_categories,
                            MIN(otp_earliest.timestamp) AS lec_starts_on
                        FROM users AS u
                        LEFT JOIN assigned_courses AS ac ON u.tab_id = ac.user_tab_id
                        LEFT JOIN courses AS c ON ac.course_id = c.course_id
                        LEFT JOIN user_log_history AS ulh ON u.tab_id = ulh.user_tab_id
                        LEFT JOIN success_otp AS otp_earliest ON u.tab_id = otp_earliest.user_tab_id
                        GROUP BY u.tab_id
                        ORDER BY u.created_at $sortOrder 
                        LIMIT ?, ?");







    
    if (!$stmt) {
        die('Error in query: ' . mysqli_error($conn));
    }

    $stmt->bind_param("ii", $offset, $itemsPerPage);
}

$stmt->execute();
$result = $stmt->get_result();

while ($row = $result->fetch_assoc()) {
    $users[] = $row;
}




// Total items and pagination
$totalItems = mysqli_fetch_assoc(mysqli_query($conn, "SELECT FOUND_ROWS() AS total"))['total'];
$totalPages = ceil($totalItems / $itemsPerPage);
?>


<body>
  <?php include("../includes/navbar.php"); ?>

  <div style="margin-top: 100px;" class="parent p-0 container-fluid">
 
    <div class="container-fluid p-0 p-lg-3 p-md-3 p-xl-3">
        <div class="card">
     <div class="card-head web-color fs-3 fw-bold p-3 text-center text-white">
          
  <span class="text-center mx-auto">Quick Report</span>
  

</div>

          <div class="card-body">
            <div class="row search-parent mt-0">
              <div class="col-md-12">
                <form method="GET" class="mb-0" id="searchForm">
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
                  <div class="input-group">
                    <input type="text" class="form-control" name="search"
                      placeholder="Type User Name or Registration Number" aria-label="Search" id="searchInput" required
                      value="<?php echo isset($_GET['search']) ? $_GET['search'] : ''; ?>" list="userList">
                    <div class="input-group-append">
                      <button style="border-radius: 0px 3px 3px 0px; background-color: #4477CE !important;"
                        class="btn text-white me-0" type="submit"><i class="fas fa-search"></i></button>
                        <?php if (isset($_GET['search'])){ ?>
            <a href="users/summary" style="border-radius: 0px 3px 3px 0px; background-color: #4477CE !important;"
                        class="btn text-white ms-0" ><i class="fas fa-refresh"></i></a> <?php }?>
                    </div>
                  </div>
                </form>
                <hr>
              </div>
              
            </div>
       
      
         
              <?php if (!isset($_GET['search'])): ?>
    <!--          <div class="col-12 col-sm-3 mb-3">-->
    <!--  <button id="openExcelButton" class="btn btn-outline-secondary mt-3">-->
    <!--    <i class="fas fa-download"></i> Old Records-->
    <!--  </button>-->
    <!--</div>-->
    <div class="">
                <nav aria-label="User Pagination" class="">
                  <ul class="pagination justify-content-center">
                    <li class="page-item">
                      <a class="page-link" href="users/summary" aria-label="First">
                        <span aria-hidden="true">&laquo;&laquo;</span>
                      </a>
                    </li>
                    <?php
                    $visiblePages = 8;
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
              <div class="p-0 container-fluid mt-3">
                <div class="container-fluid p-0 table-responsive">
                  <table  class="table p-0 m-0 table-bordered table-striped table-hover">
                    <thead  class="mb-3">
                        <tr>
                      <th class=" web-color text-white">#</th>
                      <th class=" web-color text-white">Reg #</th>
                      <th class=" web-color text-white">Name</th>
                      <th class="text-nowrap py-0 web-color text-white" id="registrationDateHeader"> Enrolled At
                        <button type="button" data-toggle="tooltip" title="Get Records By Ascending/Descending Dates"
                          name="sorting-submit" class="btn" id="sortingButton">
                          <i  class="fas link fa-sort"></i>
                        </button>
                      </th>
                     
                      <!--<th class="web-color  text-nowrap text-white">Activity Status</th>-->
                      <th class="web-color text-nowrap  text-white">Overall Progress</th>
                      <th class="web-color text-white">Category</th>
                      <!--<th class="web-color text-white">Completions</th>-->
                      <!--<th class="web-color text-nowrap text-white">Started At</th>-->
                      <th class="web-color text-nowrap text-white">Last Login</th>
                      <th class="web-color text-white text-nowrap">Time Taken</th> 
                      <th class="web-color text-center text-white text-nowrap">Actions</th> 
                    </tr>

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
    <?php echo strtoupper($user['registration_number']); ?>
</td>

    <td class="text-secondary text-nowrap fw-bold">
  <?php
  $name = ucwords(strtolower($user['name']));
  $nameWords = explode(' ', $name);
  
  // Extract first and last names
  $firstName = $nameWords[0];
  $lastName = end($nameWords);
  
  // Combine first and last names
  $shortenedName = $firstName . ' ' . $lastName;
  
  echo $shortenedName;
  ?>
</td>

      <td  class="text-secondary text-nowrap fw-bold">
        <?php
        $timestamp = strtotime($user['created_at']);
        $formattedDate = date('d M Y', $timestamp);
        echo $formattedDate;
        ?>
      </td>
     
<!--      <td class="text-center">-->
<!--    <span class="fw-bold <?php echo ($user['status'] == 1) ? 'text-success status-on' : 'text-danger status-off'; ?>">-->
<!--        <?php echo ($user['status'] == 1) ? 'Active' : 'Inactive'; ?>-->
<!--    </span>-->
<!--</td>-->
<td style="width:10% !important; margin-right:0px !important">  
                        <?php
                        // Calculate and display overall course progress
                        $user_tab_id = $user['tab_id'];
                        $enrolledCoursesQuery = "SELECT courses.course_id,courses.course_name FROM assigned_courses
                                INNER JOIN courses ON assigned_courses.course_id = courses.course_id
                                WHERE assigned_courses.user_tab_id = ?";
                        $stmt = $conn->prepare($enrolledCoursesQuery);
                        $stmt->bind_param("i", $user_tab_id);
                        $stmt->execute();
                        $enrolledCoursesResult = $stmt->get_result();

                       

                        $overallProgress = 0;
                        $numCourses = 0;
                        $completedCourses = []; // Initialize the array before using []
                        while ($row = $enrolledCoursesResult->fetch_assoc()) {
                            $course_id = $row['course_id'];
                            $courseProgress = calculateCourseProgress($conn, $course_id, $user_tab_id);
                            $overallProgress += $courseProgress;
                            $numCourses++;
                            if ($courseProgress == 100) {
                                $completedCourses[] = $course_id;
                            }
                        }

                        if ($numCourses > 0) {
                            $overallProgress = $overallProgress / $numCourses;
                        } else {
                            $overallProgress = 0;
                        }

                       

                        if ($overallProgress < 25) {
                            $progressClass = 'bg-danger';
                        } elseif ($overallProgress < 50) {
                            $progressClass = 'bg-warning';
                        } elseif ($overallProgress < 75) {
                            $progressClass = 'bg-info';
                        } else {
                            $progressClass = 'bg-success';
                        }

                        ?>

                       <div style="!important; border: 1px inset #CED4DA;" class="progress fw-bold">
                            <div class="progress-bar <?php echo $progressClass; ?> progress-bar-striped progress-bar-animated"
                                role="progressbar" style="width: <?php echo $overallProgress; ?>%;"
                                aria-valuenow="<?php echo $overallProgress; ?>" aria-valuemin="0" aria-valuemax="100">
                                
           <?php if ($overallProgress >= 100): ?>
    <span style="font-size:13px;" class="fw-bold progress-text">
        Completed
    </span>
<?php else: ?>
    <span class="fw-bold progress-text">
        <?php echo floor($overallProgress) . '%'; ?>

    </span>
<?php endif; ?>

                                
                            </div>
                        </div>
                        

                   </td>
<td class="text-secondary text-nowrap fw-bold">
<?php
$enrolledCategories = $user['enrolled_categories'];

if (strpos($enrolledCategories, 'lmv') !== false) {
    echo 'Light Motor';
} elseif (strpos($enrolledCategories, 'hmv') !== false) {
    echo 'Heavy Motor';
} elseif (strpos($enrolledCategories, 'fk') !== false) {
    echo 'Fork Lift';
} elseif (strpos($enrolledCategories, 'mc') !== false) {
    echo 'Motor Cycle';
} elseif (strpos($enrolledCategories, 'hb') !== false) {
    echo 'Heavy Bus';
} elseif (strpos($enrolledCategories, 'lb') !== false) {
    echo 'Light Bus';
} elseif (strpos($enrolledCategories, 'ht') !== false) {
    echo 'Heavy Truck';
} elseif (strpos($enrolledCategories, 'qhse') !== false) {
  echo 'QHSE';
} 
 elseif (strpos($enrolledCategories, 'corporate_training') !== false) {
  echo 'Corporate Training';
} 
else {
    echo 'Unknown';
}
?>

      </td>
      <!--<td class="text-secondary fw-bold">-->
        <?php
        // $completedCourses = $user['completed_courses'];
        // echo  $completedCourses . ' out of ' . $user['total_courses'];
        ?>
      <!--</td>-->
      
<!--<td  class="text-secondary text-nowrap fw-bold">-->
    <?php
// if (!empty($user['lec_starts_on'])) {
//     // Convert the time to a DateTime object
//     $start_date = new DateTime($user['lec_starts_on']);
    
//     // Set the time zone to UAE
//     $uae_time_zone = new DateTimeZone('Asia/Dubai');
//     $start_date->setTimeZone($uae_time_zone);

//     // Format the date in UAE time without the time
//     $formattedDate_started = $start_date->format('d M Y');
//     echo $formattedDate_started;
// } else {
//      echo $formattedDate;
// }




    ?>
<!--</td>-->


      
      <td class="text-secondary text-nowrap fw-bold">
        
    <?php
    $loginTime = strtotime($user['last_login_time']);
    
    if ($loginTime !== false) {
        $currentTime = time();
        $timeDiff = $currentTime - $loginTime;

        $days = floor($timeDiff / (60 * 60 * 24)); // Calculate days
        $hours = floor(($timeDiff % (60 * 60 * 24)) / 3600); // Calculate hours
        $minutes = floor(($timeDiff % 3600) / 60); // Calculate minutes

        if ($days > 0) {
            echo $days . "d". ", " . $hours . " hr" . ($hours > 1 ? "s" : "") . ", " . $minutes . " min" . ($minutes > 1 ? "s ago" : " ago");
        } elseif ($hours > 0) {
            echo $hours . " hr" . ($hours > 1 ? "s" : "") . ", " . $minutes . " min" . ($minutes > 1 ? "s ago" : " ago");
        } elseif ($minutes > 0) {
            echo $minutes . " min" . ($minutes > 1 ? "s ago" : " ago");
        } else {
            echo "Just now";
        }
    } else {
        echo "NA";
    }
    ?>
</td>
<td class="text-secondary fw-bold">
    <?php
    // Add SQL query to get total time taken for all courses
    $userId = $user['tab_id'];
    $totalTimeQuery = "SELECT SUM(total_time_spent) AS total_time FROM time_tracking WHERE user_tab_id = $userId";
    $totalTimeResult = mysqli_query($conn, $totalTimeQuery);
    $totalTimeRow = mysqli_fetch_assoc($totalTimeResult);
    $totalTime = $totalTimeRow['total_time'];

    if ($totalTime !== null) {
        $hours = floor($totalTime / 3600);
        $minutes = floor(($totalTime % 3600) / 60);
        $seconds = $totalTime % 60;

        echo sprintf('%02d:%02d:%02d', $hours, $minutes, $seconds);
    } else {
        echo 'NA';
    }
    ?>
</td>
<td class="text-center text-nowrap" >
     <?php if (hasPermission('Update User', $_SESSION['permissions'])) {?>
                        <a style="font-size:0.9em;" href="users/update_user?id=<?php echo $user['tab_id']; ?>" 
   class="btn btn-sm fw-bold text-decoration-underline" 
   data-toggle="tooltip" title="Edit User">
   <i class="bi bi-pencil"></i> Edit
</a>
<?php } ?>
<a style="font-size:0.9em;" href="users/user_report?id=<?php echo $user['tab_id']; ?>" 
   class="btn text-decoration-underline btn-sm px-2 ms-1 fw-bold text-nowrap">
   <i class="bi bi-file-text"></i> Details
</a>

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
                              <a class="page-link" href="users/summary" aria-label="First">
                                <span aria-hidden="true">&laquo;&laquo;</span>
                              </a>
                            </li>
                            <?php
                            $visiblePages = 8;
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
      
    </div>


  </div>

  <script src="assets/js/users.js"></script>

  <script>
    document.addEventListener("DOMContentLoaded", function () {
      const sortingButton = document.getElementById("sortingButton");
      let sortOrder = "<?php echo isset($_GET['sort']) ? $_GET['sort'] : 'desc'; ?>";
      sortingButton.addEventListener("click", function () {
        sortOrder = sortOrder === "desc" ? "asc" : "desc";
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
        event.preventDefault(); // Prevent the context menu from appearing on right-click
      });

      tableContainer.addEventListener("mousedown", function (event) {
        if (event.button === 2) { // Check if right mouse button is clicked
          isMouseDown = true;
          startX = event.pageX - tableContainer.offsetLeft;
          startY = event.pageY - tableContainer.offsetTop;
          scrollLeft = tableContainer.scrollLeft;
          scrollTop = tableContainer.scrollTop;
          tableContainer.style.cursor = "grabbing"; // Change cursor icon on right-click
          event.preventDefault(); // Prevent default behavior of right-click
        }
      });

      tableContainer.addEventListener("mouseleave", function () {
        if (isMouseDown) {
          isMouseDown = false;
          tableContainer.style.cursor = "grab"; // Revert cursor icon when mouse leaves container
        }
      });

      tableContainer.addEventListener("mouseup", function () {
        if (isMouseDown) {
          isMouseDown = false;
          tableContainer.style.cursor = "grab"; // Revert cursor icon on mouse up
        }
      });

      tableContainer.addEventListener("mousemove", function (event) {
        if (!isMouseDown) return;
        event.preventDefault();
        const x = event.pageX - tableContainer.offsetLeft;
        const y = event.pageY - tableContainer.offsetTop;
        const walkX = (x - startX) * 2; // Adjust horizontal scrolling speed if needed
        const walkY = (y - startY) * 2; // Adjust vertical scrolling speed if needed
        tableContainer.scrollLeft = scrollLeft - walkX;
        tableContainer.scrollTop = scrollTop - walkY;
      });
    });
  </script>
  <!-- Add this script inside the <script> tag at the end of your HTML file -->
<script>
 document.addEventListener("DOMContentLoaded", function () {
  const openCsvButton = document.getElementById("openExcelButton");

  openCsvButton.addEventListener("click", function () {
    // Create an XMLHttpRequest object
    const xhr = new XMLHttpRequest();

    // Define the URL of the CSV file
    const csvFileUrl = "users/users_to_lessions.csv";

    // Open the CSV file using the "GET" method
    xhr.open("GET", csvFileUrl, true);

    // Set the responseType to "blob" (binary data)
    xhr.responseType = "blob";

    // Define the callback function to handle the response
    xhr.onload = function () {
      if (xhr.status === 200) {
        // Create a Blob object from the response
        const blob = new Blob([xhr.response], { type: "text/csv" });

        // Create a download link
        const downloadLink = document.createElement("a");
        downloadLink.href = URL.createObjectURL(blob);
        downloadLink.download = "users_to_lessions.csv";

        // Append the link to the body
        document.body.appendChild(downloadLink);

        // Programmatically click the link to trigger the download
        downloadLink.click();

        // Remove the link from the body
        document.body.removeChild(downloadLink);

        // Release the resources associated with the Blob object
        URL.revokeObjectURL(blob);
      }
    };

    // Send the request
    xhr.send();
  });
});

</script>

<?php include('../includes/footer.php'); ?>
</body>

</html>