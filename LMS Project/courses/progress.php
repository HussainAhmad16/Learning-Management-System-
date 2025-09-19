<?php
session_start();
include_once("../includes/config.php");

// ---------- Errors & response ----------
error_reporting(E_ALL);
ini_set('display_errors', 0);
header('Content-Type: application/json');

set_exception_handler(function($e) {
    http_response_code(500);
    error_log("Uncaught Exception: " . $e->getMessage());
    echo json_encode([
        'status' => 'error',
        'message' => $e->getMessage()
    ]);
    exit;
});

// ---------- Helpers ----------
function json_input(): array {
    $raw = file_get_contents("php://input");
    $data = json_decode($raw, true);
    if (!is_array($data)) {
        throw new Exception('Invalid JSON payload.');
    }
    return $data;
}

// ---------- Main ----------
try {
    if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'learner') {
        echo json_encode([
            'status' => 'unauthorized',
            'message' => 'Tracking is available for learners only.'
        ]);
        exit;
    }

    $user_tab_id = $_SESSION['user_tab_id'] ?? null;
    if (!$user_tab_id) {
        throw new Exception('Missing user session.');
    }

    // Read JSON payload
    $input = json_input();

    // Required
    $completionStatus = isset($input['completionStatus']) ? (string)$input['completionStatus'] : 'unknown';
    $lesson_id        = isset($input['lesson_id']) ? (int)$input['lesson_id'] : null;
    $unit_id          = isset($input['unit_id']) ? (int)$input['unit_id'] : null;

    // Optional
    $totalQuestions   = isset($input['totalQuestions']) ? (int)$input['totalQuestions'] : 0;
    $correctAnswers   = isset($input['correctAnswers']) ? (int)$input['correctAnswers'] : 0;
    $question_text    = $input['question_text'] ?? null;
    $topic            = $input['topic'] ?? null;

    if (!$lesson_id || !$unit_id) {
        throw new Exception('Missing required parameters.');
    }

    // 🔹 Insert only (no duplicate check, no early exit)
    $query = "
        INSERT INTO lesson_completion (
            user_tab_id, unit_id, lesson_id, completion_status,
            total_questions, correct_answers, question_text, topic,
            completion_actor, created_at
        )
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'learner', NOW())
    ";

    $stmt = $conn->prepare($query);
    if (!$stmt) {
        throw new Exception('Prepare failed: ' . $conn->error);
    }

    $stmt->bind_param(
        "iiisiiss",
        $user_tab_id,
        $unit_id,
        $lesson_id,
        $completionStatus,
        $totalQuestions,
        $correctAnswers,
        $question_text,
        $topic
    );

    if (!$stmt->execute()) {
        throw new Exception('Execute failed: ' . $stmt->error);
    }
    $stmt->close();

    echo json_encode([
        'status' => 'success',
        'message' => 'Progress saved.',
        'data_sent_to_server' => [
            'user_tab_id'       => $user_tab_id,
            'unit_id'           => $unit_id,
            'lesson_id'         => $lesson_id,
            'completion_status' => $completionStatus,
            'total_questions'   => $totalQuestions,
            'correct_answers'   => $correctAnswers,
            'question_text'     => $question_text,
            'topic'             => $topic
        ]
    ]);

} catch (Exception $e) {
    http_response_code(500);
    error_log("Exception caught: " . $e->getMessage());
    echo json_encode([
        'status' => 'error',
        'message' => $e->getMessage()
    ]);
}
