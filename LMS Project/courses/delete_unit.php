<?php
session_start();
include_once("../includes/authentication.php");
include_once("../includes/config.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['unit_id'])) {
        $unitId = $_POST['unit_id'];

        try {
        
            $conn->begin_transaction();

            $disableForeignKeySql = "SET foreign_key_checks = 0";
            $conn->query($disableForeignKeySql);

           
            $deleteUnitSql = "DELETE FROM units WHERE unit_id = ?";
            $stmtUnit = $conn->prepare($deleteUnitSql);
            $stmtUnit->bind_param("i", $unitId);
            $unitDeletionResult = $stmtUnit->execute();

         
            $deleteLessonsSql = "DELETE FROM lessons WHERE unit_id = ?";
            $stmtLessons = $conn->prepare($deleteLessonsSql);
            $stmtLessons->bind_param("i", $unitId);
            $lessonsDeletionResult = $stmtLessons->execute();

            if ($unitDeletionResult && $lessonsDeletionResult) {
                
                $conn->commit();
                echo 'success';
                exit();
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
    } else {
    
        http_response_code(400); 
        echo 'error: Invalid request';
    }
} else {
    
    http_response_code(405); 
    echo 'error: Invalid request method';
}
?>
