<?php

session_start();
include_once("../includes/config.php");

try {
    // Initialize a flag to indicate upload success
    $uploadSuccess = false;

    // (A) HELPER FUNCTION - SERVER RESPONSE
    function verbose($ok = 1, $info = "")
    {
        if ($ok == 0) {
            http_response_code(400);
        }
        exit(json_encode(["ok" => $ok, "info" => $info]));
    }

    // (B) INVALID UPLOAD
    if (empty($_FILES) || $_FILES["file"]["error"]) {
        verbose(0, "Failed to move uploaded file.");
    }

    // (C) UPLOAD DESTINATION - CHANGE FOLDER IF REQUIRED!
    $filePath = __DIR__ . DIRECTORY_SEPARATOR . "lesson_files/";
    if (!file_exists($filePath)) {
        if (!mkdir($filePath, 0777, true)) {
            verbose(0, "Failed to create $filePath");
        }
    }
    $fileName = isset($_REQUEST["name"]) ? $_REQUEST["name"] : $_FILES["file"]["name"];
    $filePath = $filePath . DIRECTORY_SEPARATOR . $fileName;

    // (D) DEAL WITH CHUNKS
    $chunk = isset($_REQUEST["chunk"]) ? intval($_REQUEST["chunk"]) : 0;
    $chunks = isset($_REQUEST["chunks"]) ? intval($_REQUEST["chunks"]) : 0;
    $out = @fopen("{$filePath}.part", $chunk == 0 ? "wb" : "ab");

    if (!$out) {
        throw new Exception("Failed to open output stream");
    }

    $in = @fopen($_FILES["file"]["tmp_name"], "rb");
    if (!$in) {
        fclose($out);
        throw new Exception("Failed to open input stream");
    }

    while ($buff = fread($in, 4096)) {
        fwrite($out, $buff);
    }

    fclose($in);
    fclose($out);
    unlink($_FILES["file"]["tmp_name"]);
    $uploadSuccess = true;

    // (E) CHECK IF FILE HAS BEEN UPLOADED
    if (!$chunks || $chunk == $chunks - 1) {
        rename("{$filePath}.part", $filePath);

        // Insert into the database only if it's the last chunk
        if ($uploadSuccess) {
            // Extract and process the uploaded file
            $zip = new ZipArchive();

            if ($zip->open($filePath) === true) {
                $zip->extractTo($filePath . "_unzipped");
                $zip->close();

                // Get the name of the extracted folder without the .zip extension
                $extractedFolderName = pathinfo($fileName, PATHINFO_FILENAME) . ".zip_unzipped";

                // Construct the desired path
                $lesson_content = "lesson_files/" . $extractedFolderName;

                // Prepare and execute the SQL query using a prepared statement
                $sql = "INSERT INTO lessons (lesson_content) VALUES (?)";
                $stmt = $conn->prepare($sql);

                if ($stmt) {
                    $stmt->bind_param("s", $lesson_content);

                    if ($stmt->execute()) {
                        // Send the lesson_content in the response
                        $response = [
                            "status" => "success",
                            "lessonContent" => $lesson_content
                        ];
                        echo json_encode($response);
                    } else {
                        // Handle execution error
                        throw new Exception("Error: " . $stmt->error);
                    }

                    // Close the prepared statement
                    $stmt->close();
                } else {
                    // Handle preparation error
                    throw new Exception("Error: " . $conn->error);
                }
            } else {
                // Handle extraction error
                throw new Exception("Failed to extract the file.");
            }
        } else {
            // Handle upload failure
            verbose(0, "Upload failed");
        }
    }
} catch (Exception $e) {
    // Handle any exceptions
    echo json_encode(["status" => "error", "message" => $e->getMessage()]);
}
?>
