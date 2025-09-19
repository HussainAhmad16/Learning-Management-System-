<?php
session_start();
include_once("../includes/authentication.php");
include_once("../includes/config.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['lesson_id'])) {
        $lessonId = $_POST['lesson_id'];

        try {
            $conn->begin_transaction();

            $disableForeignKeySql = "SET foreign_key_checks = 0";
            $conn->query($disableForeignKeySql);

            $getLessonContentPathSql = "SELECT lesson_content FROM lessons WHERE lesson_id = ?";
            $stmtLessonContent = $conn->prepare($getLessonContentPathSql);
            $stmtLessonContent->bind_param("i", $lessonId);
            $stmtLessonContent->execute();
            $stmtLessonContent->bind_result($contentPath);
            $stmtLessonContent->fetch();

            // Close and free the result set and statement
            $stmtLessonContent->close();

            $deleteLessonSql = "DELETE FROM lessons WHERE lesson_id = ?";
            $stmtLesson = $conn->prepare($deleteLessonSql);
            $stmtLesson->bind_param("i", $lessonId);
            $lessonDeletionResult = $stmtLesson->execute();

            // Close and free the result set and statement
            $stmtLesson->close();

            $deleteLastPlayedLessonsSql = "DELETE FROM last_played_lesson WHERE last_lesson_id = ?";
            $stmtLastPlayedLessons = $conn->prepare($deleteLastPlayedLessonsSql);
            $stmtLastPlayedLessons->bind_param("i", $lessonId);
            $lastPlayedLessonsDeletionResult = $stmtLastPlayedLessons->execute();

            // Close and free the result set and statement
            $stmtLastPlayedLessons->close();

            $deleteCompletedLessonsSql = "DELETE FROM lesson_completion WHERE lesson_id = ?";
            $stmtCompletedLessons = $conn->prepare($deleteCompletedLessonsSql);
            $stmtCompletedLessons->bind_param("i", $lessonId);
            $completedLessonSqlResult = $stmtCompletedLessons->execute();

            // Close and free the result set and statement
            $stmtCompletedLessons->close();

            if ($lessonDeletionResult && $lastPlayedLessonsDeletionResult && $completedLessonSqlResult) {
                $conn->commit();
                echo 'success';
            } else {
                $conn->rollback();
                http_response_code(500);
                echo 'error: Deletion failed';
            }
        } catch (Exception $e) {
            $conn->rollback();
            http_response_code(500);
            echo 'error: ' . $e->getMessage();
        } finally {
            $enableForeignKeySql = "SET foreign_key_checks = 1";
            $conn->query($enableForeignKeySql);
        }

        if (is_dir($contentPath)) {
            // Recursive function to delete a directory and its contents
            function deleteDirectory($path) {
                $files = new RecursiveIteratorIterator(
                    new RecursiveDirectoryIterator($path, RecursiveDirectoryIterator::SKIP_DOTS),
                    RecursiveIteratorIterator::CHILD_FIRST
                );
                foreach ($files as $fileinfo) {
                    if ($fileinfo->isDir()) {
                        rmdir($fileinfo->getRealPath());
                    } else {
                        unlink($fileinfo->getRealPath());
                    }
                }
                rmdir($path);
            }

            // Call the function to delete the directory and its contents
            deleteDirectory($contentPath);
        
        } else {
            throw new Exception("Content path is not a directory or does not exist.");
        }
    } else {
        http_response_code(400);
        echo 'error: Invalid request';
    }
} else {
    http_response_code(405);
    echo 'error: Invalid request method';
}
$conn->close();
?>
