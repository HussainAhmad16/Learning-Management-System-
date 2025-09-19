<?php
session_start();
include("../includes/head.php");
include_once("../includes/authentication.php");
?>
<link rel="stylesheet" href="certificates/certificate.css">
<style>
    a:hover .list-group-item  {
        background: #4477CE !important;
        color: white !important;
    }
</style>
<body>
    <?php include("../includes/navbar.php"); ?>

    <div style="margin-top: 150px;" class="container">
    
        <div class="confetti">
            <?php
            // Generate confetti dynamically
            for ($i = 1; $i <= 12; $i++) {
                echo '<div class="confetti-piece confetti-piece-' . $i . '"></div>';
            }
            ?>
        </div>
        <div class="card">
            <div class="card-head web-color text-white">
                <h2 class="text-center my-3">Your Achievements</h2>
            </div>
            <ul class="list-group completed-courses-list">
                <?php
                $user_id = $_SESSION['user_tab_id'];

                // Query the completed courses for the current user
                $completedCoursesQuery = "SELECT c.course_name, cc.certificate_path
                    FROM completed_courses cc
                    INNER JOIN courses c ON cc.course_id = c.course_id
                    WHERE cc.user_tab_id = ?";

                $stmt = $conn->prepare($completedCoursesQuery);
                $stmt->bind_param("i", $user_id);
                $stmt->execute();
                $completedCoursesResult = $stmt->get_result();

                if ($completedCoursesResult->num_rows > 0) {
                    while ($row = $completedCoursesResult->fetch_assoc()) {
                        $course_name = htmlspecialchars($row['course_name']);
                        $certificate_path = $row['certificate_path'];
                        ?>
                        <div class="card-body">
                            <?php
                            if (!empty($certificate_path)) {
                                echo '<a href="' . $certificate_path . '" target="_blank" class="text-decoration-none web-color-text fw-bold">';
                                echo '<li class="list-group-item d-flex justify-content-between align-items-center text-primary">';
                                echo '<i class="fas fa-award fs-4 me-2"></i>';
                                echo 'Certificate of ' . $course_name;
                                echo '<i class="fas fa-external-link-alt"></i>';
                                echo '</li>';
                                echo '</a>';
                            } else {
                                echo '<li class="list-group-item text-center">You don\'t have any achievements yet.</li>';
                            }
                            ?>
                        </div>
                    <?php
                    }
                } else {
                    echo '<li class="list-group-item text-center">No completed courses found.</li>';
                }
                ?>
            </ul>
        </div>
    </div>
      <?php include('../includes/footer.php'); ?>
</body>
</html>
