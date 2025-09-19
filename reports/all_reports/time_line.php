<?php
// error_reporting(E_ALL);  // Set error reporting to display all types of errors
// ini_set('display_errors', 1);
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

    <div style="margin-top: 100px;" class="container-fluid">
        <div class="row p-3">
            <?php include_once("../../includes/admin_panel_sidebar.php"); ?>
            <main class="col-md-9 ms-sm-auto col-lg-9 px-md-3 container-fluid" id="content_wrapper">
                <div class="card">
                    <?php include('tab_bar.php'); ?>
                    <div class="card-body">

                       <?php
                        $itemsPerPage = 20;
                        $currentPage = isset($_GET['page']) ? intval($_GET['page']) : 1;
                        $currentPage = max(1, $currentPage);

                        // Count total rows without the LIMIT clause
                        $countSql = "SELECT COUNT(*) FROM assigned_courses";
                        $totalItems = $conn->query($countSql)->fetch_row()[0];

                        // Calculate total pages
                        $totalPages = ceil($totalItems / $itemsPerPage);

                        // Calculate the offset for the SQL query
                        $offset = ($currentPage - 1) * $itemsPerPage;

                       $sql = "SELECT a.course_id, u.registration_number, u.learning_permit, u.name , c.course_name,
        IFNULL(tt.total_time_spent, 'NA') AS total_completion_time,
        IFNULL(cc.status, 'In Progress...') AS completion_status
        FROM assigned_courses a
        JOIN users u ON a.user_tab_id = u.tab_id
        JOIN courses c ON a.course_id = c.course_id
        LEFT JOIN completed_courses cc ON a.user_tab_id = cc.user_tab_id AND a.course_id = cc.course_id
        LEFT JOIN (
            SELECT user_tab_id, course_id, IFNULL(SUM(total_time_spent), 0) AS total_time_spent
            FROM time_tracking
            GROUP BY user_tab_id, course_id
        ) tt ON a.user_tab_id = tt.user_tab_id AND a.course_id = tt.course_id
        ORDER BY a.created_at DESC
        LIMIT $offset, $itemsPerPage";

            
                        $result = $conn->query($sql);

                        if ($result->num_rows > 0) {
                        ?>
                            <nav aria-label="Pagination" class="">
                                <ul class="pagination justify-content-center">
                                    <li class="page-item"><a class="page-link" href="reports/all_reports/time_line?page=1" aria-label="First"><span aria-hidden="true">&laquo;&laquo;</span></a></li>
                                    <?php
                                    $maxLinksToShow = 8; 
                                    $halfLinksToShow = floor($maxLinksToShow / 2);

                       
                                    $startPage = max(1, $currentPage - $halfLinksToShow);
                                    $endPage = min($totalPages, $currentPage + $halfLinksToShow);

                                    if ($currentPage < $maxLinksToShow) {
                                        $endPage = min($maxLinksToShow, $totalPages);
                                    } elseif ($currentPage > ($totalPages - $halfLinksToShow)) {
                                        $startPage = max(1, $totalPages - $maxLinksToShow + 1);
                                    }

                                    for ($i = $startPage; $i <= $endPage; $i++) {
                                    ?>
                                        <li class="page-item <?= $currentPage == $i ? 'active' : '' ?>">
                                            <a class="page-link" href="reports/all_reports/time_line?page=<?= $i ?>"><?= $i ?></a>
                                        </li>
                                    <?php } ?>
                                    <li class="page-item"><a class="page-link" href="reports/all_reports/time_line?page=<?= $totalPages ?>" aria-label="Last"><span aria-hidden="true">&raquo;&raquo;</span></a></li>
                                </ul>
                            </nav>
                            <div class="table-responsive">
                            <table class="table table-responsive table-container table-hover">
                                <thead>
                                    <tr>
                                        <th>Reg #</th>
                                        <th>LP #</th>
                                        <th>Name</th>
                                        <th>Course Name</th>
                                        <th class="text-nowrap">Total Time Taken</th>
                                        <th class="text-nowrap">Completion Status</th>
                                    </tr>
                                </thead>
                                <tbody class="fw-bold ">
                                    <?php while ($row = $result->fetch_assoc()) { ?>
                                        <tr>
                                            <td style="text-transform:capitalize;" class="text-secondary"><?= $row['registration_number'] ?></td>
                                            <td style="text-transform:capitalize;" class="text-secondary"><?= $row['learning_permit'] ?></td>
                                            <td class="text-secondary"><?= ucfirst(strtolower($row['name'])) ?></td>
                                            <td class="text-secondary"><?= ucfirst(strtolower($row['course_name'])) ?></td>
                                            <td class="text-secondary"><?= $row['total_completion_time'] === 'NA' ? 'Not Started Yet...' : gmdate("H:i:s", $row['total_completion_time']) ?></td>
                                            <td class="text-secondary"><?= ucfirst($row['completion_status']) ?></td>
                                        </tr>
                                    <?php } ?>
                                </tbody>
                            </table><div>
                        
                           <nav aria-label="Pagination" class="">
                                <ul class="pagination justify-content-center">
                                    <li class="page-item"><a class="page-link" href="reports/all_reports/time_line?page=1" aria-label="First"><span aria-hidden="true">&laquo;&laquo;</span></a></li>
                                    <?php
                                    $maxLinksToShow = 8; 
                                    $halfLinksToShow = floor($maxLinksToShow / 2);

                       
                                    $startPage = max(1, $currentPage - $halfLinksToShow);
                                    $endPage = min($totalPages, $currentPage + $halfLinksToShow);

                                    if ($currentPage < $maxLinksToShow) {
                                        $endPage = min($maxLinksToShow, $totalPages);
                                    } elseif ($currentPage > ($totalPages - $halfLinksToShow)) {
                                        $startPage = max(1, $totalPages - $maxLinksToShow + 1);
                                    }

                                    for ($i = $startPage; $i <= $endPage; $i++) {
                                    ?>
                                        <li class="page-item <?= $currentPage == $i ? 'active' : '' ?>">
                                            <a class="page-link" href="reports/all_reports/time_line?page=<?= $i ?>"><?= $i ?></a>
                                        </li>
                                    <?php } ?>
                                    <li class="page-item"><a class="page-link" href="reports/all_reports/time_line?page=<?= $totalPages ?>" aria-label="Last"><span aria-hidden="true">&raquo;&raquo;</span></a></li>
                                </ul>
                            </nav>
                        <?php
                        } else {
                            echo 'No assigned courses found.';
                        }
                        ?>
                    </div>
                </div>
            </main>
        </div>
    </div>
</body>
</html>
