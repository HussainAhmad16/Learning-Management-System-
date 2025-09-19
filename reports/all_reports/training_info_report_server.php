<?php
session_start();
include_once("../../includes/config.php");
include_once("../../includes/authentication.php");

set_error_handler(function($severity, $message, $file, $line) {
    throw new ErrorException($message, 0, $severity, $file, $line);
});

header('Content-Type: application/json');

try {
    $q = $_GET['q'] ?? '';
    if (!$q) throw new Exception('No query provided');

    // 🔹 Search student
    $sql = "SELECT tab_id AS user_tab_id, registration_number, learning_permit, name, email, mob_num
            FROM users
            WHERE registration_number LIKE '%$q%' 
               OR learning_permit LIKE '%$q%' 
               OR name LIKE '%$q%'
            LIMIT 1";
    $res = mysqli_query($conn, $sql);
    if (!$res) throw new Exception('Database error: ' . mysqli_error($conn));
    if (mysqli_num_rows($res) == 0) throw new Exception('Student not found');

    $student = mysqli_fetch_assoc($res);
    $user_tab_id = $student['user_tab_id'];

    // 🔹 Get all completed lessons (same as your original logic)
    $sql = "SELECT c.course_id, c.course_name, u.unit_name, lc.completion_actor, lc.created_at AS completed_at
            FROM lesson_completion lc
            JOIN lessons l ON lc.lesson_id = l.lesson_id
            JOIN units u ON l.unit_id = u.unit_id
            JOIN courses c ON u.course_id = c.course_id
            WHERE lc.user_tab_id=$user_tab_id 
              AND lc.completion_status='completed'
            ORDER BY c.course_id, lc.created_at DESC";
    $res2 = mysqli_query($conn, $sql);
    if (!$res2) throw new Exception('Database error fetching completions: ' . mysqli_error($conn));

    $course_completions = [];

    while ($row = mysqli_fetch_assoc($res2)) {
        $course_id = $row['course_id'];

        // 🔹 Determine actor display
        $actor_display = $row['completion_actor'];
        if ($actor_display !== 'learner') {
            $actor_id = intval($actor_display);
            $actorRes = mysqli_query($conn, "SELECT name, registration_number FROM users WHERE tab_id=$actor_id LIMIT 1");
            if ($actorRes && mysqli_num_rows($actorRes) > 0) {
                $actorRow = mysqli_fetch_assoc($actorRes);
                $actor_display = $actorRow['name'] . " (" . $actorRow['registration_number'] . ")";
            }
            mysqli_free_result($actorRes);
        }

        // 🔹 Initialize course entry if not exists
        if (!isset($course_completions[$course_id])) {
            $course_completions[$course_id] = [
                'course_name' => $row['course_name'],
                'actors' => [$actor_display],
                'completed_at_list' => [$row['completed_at']]
            ];
        } else {
            $course_completions[$course_id]['actors'][] = $actor_display;
            $course_completions[$course_id]['completed_at_list'][] = $row['completed_at'];
        }
    }

    // 🔹 Aggregate to one row per course if all actors are same
    $aggregated_completions = [];
    foreach ($course_completions as $c) {
        $unique_actors = array_unique($c['actors']);
        if (count($unique_actors) === 1) {
            $aggregated_completions[] = [
                'course_name' => $c['course_name'],
                'unit_name' => 'All Units',
                'actor' => $unique_actors[0],
                'completed_at' => max($c['completed_at_list'])
            ];
        } else {
            foreach ($c['actors'] as $idx => $actor) {
                $aggregated_completions[] = [
                    'course_name' => $c['course_name'],
                    'unit_name' => 'Unit ' . ($idx + 1),
                    'actor' => $actor,
                    'completed_at' => $c['completed_at_list'][$idx]
                ];
            }
        }
    }

    // 🔹 Fetch one remarks from completed_courses (same for all rows)
    $remarks = '';
    $sql = "SELECT remarks FROM completed_courses 
            WHERE user_tab_id=$user_tab_id 
              AND status='completed'
            LIMIT 1";
    $res3 = mysqli_query($conn, $sql);
    if ($res3 && mysqli_num_rows($res3) > 0) {
        $row = mysqli_fetch_assoc($res3);
        $remarks = $row['remarks'] ?: '';
    }

    echo json_encode([
        'status' => 'ok',
        'user_tab_id' => $user_tab_id,
        'registration_number' => $student['registration_number'] ?: 'Empty',
        'learning_permit' => $student['learning_permit'] ?: 'Empty',
        'name' => $student['name'] ?: 'Empty',
        'mob_num' => $student['mob_num'] ?: 'Empty',
        'remarks' => $remarks, // 🔹 New field outside completions
        'completions' => $aggregated_completions
    ]);

} catch (Exception $e) {
    echo json_encode([
        'status' => 'error',
        'message' => $e->getMessage()
    ]);
}
