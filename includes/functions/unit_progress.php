<?php

function calculateUnitProgress($conn, $unitId, $userId)
{

    $sql = "SELECT COUNT(*) AS completed_lessons
            FROM lesson_completion lc
            INNER JOIN lessons l ON lc.lesson_id = l.lesson_id
            WHERE l.unit_id = ? AND lc.user_tab_id = ? AND (lc.completion_status = 'completed' OR lc.completion_status = 'passed')";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ii", $unitId, $userId);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $completedLessons = $row['completed_lessons'];
    } else {
        $completedLessons = 0;
    }
    // total number of lessons in the unit
    $sql = "SELECT COUNT(*) AS total_lessons
            FROM lessons
            WHERE unit_id = ? AND unit_language= ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("is", $unitId,$_SESSION['selected_language']);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $totalLessons = $row['total_lessons'];
    } else {
        $totalLessons = 0;
    }
    if ($totalLessons > 0) {
        $progress = ($completedLessons / $totalLessons) * 100;
    } else {
        $progress = 0;
    }
    return $progress;
}

?> 