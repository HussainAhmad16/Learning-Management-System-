<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
$success = '';

// Allowed image MIME types
$allowedTypes = ['image/jpeg','image/jpg', 'image/png'];
$maxSize = 5 * 1024 * 1024; // 5 MB max file size

// Check if a file was uploaded
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($_FILES['profilePhoto']['error'] === UPLOAD_ERR_OK) {
        // Check file type
        $fileType = mime_content_type($_FILES['profilePhoto']['tmp_name']);
        if (!in_array($fileType, $allowedTypes)) {
            $success = 'Invalid file type. Only JPEG, PNG, and GIF are allowed.';
        } elseif ($_FILES['profilePhoto']['size'] > $maxSize) {
            $success = 'File size exceeds the maximum limit of 5 MB.';
        } else {
            // Define the target directory to save the uploaded file
            $targetDir = '../assets/profile_photos/';

            // Get the temporary file name
            $tempFileName = $_FILES['profilePhoto']['tmp_name'];

            // Generate a unique filename based on the user's tab ID and image extension
            $extension = pathinfo($_FILES['profilePhoto']['name'], PATHINFO_EXTENSION);
            $newFileName = $_SESSION['user_tab_id'] . '.' . $extension;

            // Construct the full path to save the file
            $targetPath = $targetDir . $newFileName;

            // Resize the image using GD library
            switch ($fileType) {
                case 'image/jpeg':
                    $originalImage = imagecreatefromjpeg($tempFileName);
                    break;
                case 'image/png':
                    $originalImage = imagecreatefrompng($tempFileName);
                    break;
                case 'image/gif':
                    $originalImage = imagecreatefromgif($tempFileName);
                    break;
                default:
                    $success = 'Unsupported image format.';
                    break;
            }

            if (isset($originalImage)) {
                $newWidth = 100; // Set your desired width
                $newHeight = 100; // Set your desired height
                $resizedImage = imagecreatetruecolor($newWidth, $newHeight);
                imagecopyresampled($resizedImage, $originalImage, 0, 0, 0, 0, $newWidth, $newHeight, imagesx($originalImage), imagesy($originalImage));

                switch ($fileType) {
                    case 'image/jpeg':
                        imagejpeg($resizedImage, $targetPath);
                        break;
                    case 'image/png':
                        imagepng($resizedImage, $targetPath);
                        break;
                    case 'image/gif':
                        imagegif($resizedImage, $targetPath);
                        break;
                }

                imagedestroy($originalImage);
                imagedestroy($resizedImage);

                // Move the uploaded file to the target directory with the new filename
                if (move_uploaded_file($tempFileName, $targetPath)) {
                    // Update the database
                    $checkExistence = "SELECT user_tab_id FROM profile_photos WHERE user_tab_id = ?";
                    $stmt = $conn->prepare($checkExistence);
                    $stmt->bind_param("s", $newFileName);
                    $stmt->execute();
                    $result = $stmt->get_result();
                    $rows = $result->num_rows;

                    if ($rows === 0) {
                        $sql = "INSERT INTO profile_photos (user_tab_id, pic_name) VALUES (?, ?)";
                        if ($stmt = $conn->prepare($sql)) {
                            $stmt->bind_param("is", $_SESSION['user_tab_id'], $newFileName);
                            $stmt->execute();
                            $stmt->close();
                            // Set success flag
                            $success = 'Photo has been updated successfully. Login again to view the new avatar!';
                        }
                    } else {
                        // User tab ID exists, update the pic_name in profile_photos
                        $sql = "UPDATE profile_photos SET pic_name = ? WHERE user_tab_id = ?";
                        if ($stmt = $conn->prepare($sql)) {
                            $stmt->bind_param("si", $newFileName, $_SESSION['user_tab_id']);
                            $stmt->execute();
                            $stmt->close();
                            // Set success flag
                            $success = 'Photo has been updated successfully. Login again to view the new avatar!';
                        }
                    }
                } else {
                    // File upload failed
                    $success = 'File upload failed.';
                }
            } else {
                $success = 'Unsupported image format.';
            }
        }
    } else {
        // Handle file upload errors
        $success = 'File upload error.';
    }
}
?>

<div class="tab-content" id="profileSettingsTabContent">
    <div class="tab-pane fade show active" id="changePassword" role="tabpanel" aria-labelledby="changePassword-tab">
        <div class="mt-5 container">
            <div class="row">
                <div class="col-sm-4">
                    <form method="post" enctype="multipart/form-data" action="">
                        <!-- Input field for file upload -->
                        <div class="mb-3">
                            <label for="profilePhoto" class="form-label text-secondary fw-bold">Choose Profile Photo:</label>
                            <input class="form-control" type="file" id="profilePhoto" name="profilePhoto" required>
                        </div>
                        <?php if($success): ?>
                            <p class="<?php echo ($success === 'Photo has been updated successfully. Login again to view the new avatar!') ? 'text-success fw-bold' : 'text-danger fw-bold'; ?>">
                                <?php echo $success; ?>
                            </p>
                        <?php endif; ?>
                        <!-- Submit button -->
                        <button type="submit" class="btn web-button">Upload</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
