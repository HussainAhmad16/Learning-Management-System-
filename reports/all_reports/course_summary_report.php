<?php
session_start();
include_once("../../includes/head.php");
include_once("../../includes/authentication.php");
if ($role === 'learner') {
    header('Location: ../../no_access');
    exit;
}
?>
</head>

<body>
    <?php include("../../includes/navbar.php"); ?>

    <div style="margin-top:100px;" class="container-fluid">
        <div class="row p-3">
            <?php include_once("../../includes/admin_panel_sidebar.php"); ?>
            <main class="col-md-9 ms-sm-auto col-lg-9 px-md-3 container-fluid" id="content_wrapper">
                <div class="card">
                    <?php include('tab_bar.php'); ?>
                    <div class="card-body">
                        <div class="row mt-1">
                            <div class="col-md-12">
                                <table class="table table-hover table-container">
                                    <thead>
                                        <tr>
                                            <th>Course Name</th>
                                            <th>Creation Date</th>
                                            <th>Total Users Completed</th>
                                            <th>Total Users Enrolled</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        // Fetch course information from the database
                                        $query = "SELECT
                                        c.course_name,
                                        c.created_at,
                                        (SELECT COUNT(*) FROM completed_courses cc WHERE c.course_id = cc.course_id) AS total_completed,
                                        (SELECT COUNT(*) FROM assigned_courses ac WHERE c.course_id = ac.course_id) AS total_enrolled
                                    FROM
                                        courses c                                    
                                                  LEFT JOIN completed_courses cc ON c.course_id = cc.course_id
                                                  LEFT JOIN assigned_courses ac ON c.course_id = ac.course_id
                                                  GROUP BY c.course_id";
                                        $result = mysqli_query($conn, $query);

                                        while ($row = mysqli_fetch_assoc($result)) {
                                            echo "<tr>";
                                            
                                            // Capitalize the first letter of each word in course_name
                                            $course_name = ucwords(strtolower($row['course_name']));
                                            
                                            // Format the date
                                            $timestamp = strtotime($row['created_at']);
                                            $formattedDate = date('d M Y', $timestamp);
                                            
                                            echo "<td class='fw-bold text-secondary'>" . $course_name . "</td>";
                                            echo "<td class='fw-bold text-secondary'>" . $formattedDate . "</td>";
                                            echo "<td class='fw-bold text-secondary'>" . $row['total_completed'] . "</td>";
                                            echo "<td class='fw-bold text-secondary'>" . $row['total_enrolled'] . "</td>";
                                            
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
        </div>

       
    </div>
       <script>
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
});</script>
</body>

</html>
