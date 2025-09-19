<?php
include_once("../includes/config.php");
set_time_limit(300); 
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    
    if (isset($_POST["remove_trigger"])) {
        // Get the content path from the AJAX request
        $contentPath = $_POST["content_path"];
    
        try {
            // Check if the contentPath exists and is a directory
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
    
                // Check if the directory is deleted successfully
                if (!file_exists($contentPath)) {
                    // Update the lesson content in the database by emptying the space occupied
                    $sql = "UPDATE lessons SET lesson_content = '' WHERE lesson_content = ?";
                    $stmt = $conn->prepare($sql);
                    $stmt->bind_param("s", $contentPath);
                    if ($stmt->execute()) {
                        echo json_encode(["status" => "success"]);
                        exit();
                    } else {
                        throw new Exception("Database update failed.");
                    }
                } else {
                    throw new Exception("Deletion failed. The directory still exists.");
                }
            } else {
                throw new Exception("Content path is not a directory or does not exist.");
            }
        } catch (Exception $e) {
            echo json_encode(["status" => "error", "message" => $e->getMessage()]);
        }
    }
    


  
   
    $lesson_file = $_FILES["lesson_file"]["name"];
    $target_directory = "lesson_files/";
    $target_file = $target_directory . basename($lesson_file);
    
    if (move_uploaded_file($_FILES["lesson_file"]["tmp_name"], $target_file)) {
        if (pathinfo($lesson_file, PATHINFO_EXTENSION) === "zip") {
            $extracted_folder = uniqid("extracted_", true);
            $extracted_path = $target_directory . $extracted_folder . "/";
            mkdir($extracted_path);
            $zip = new ZipArchive;
    
            if ($zip->open($target_file) === true) {
                $zip->extractTo($extracted_path);
                $zip->close();
                $lesson_content = $target_directory . $extracted_folder;
            } else {
                echo "error";
                exit; // Exit early to prevent further execution
            }
        } else {
            $lesson_content = $target_file;
        }
    
        // Get the lesson_id from the form input
        $lesson_id_from_form = $_POST['lesson_id'];
    
        // Now, update the lesson_content in the database for the specific lesson_id
        $sql = "UPDATE lessons SET lesson_content = ? WHERE lesson_id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("si", $lesson_content, $lesson_id_from_form);
    
        if ($stmt->execute()) {
            $response = array(
                "status" => "success",
                "lesson_id" => $lesson_id_from_form
            );
            echo json_encode($response);
            $_SESSION["recently_added_file"] = $extracted_path;
        } else {
            echo "error";
        }
    
        $stmt->close();
    } else {
        echo "error";
    }
    

}


?>
