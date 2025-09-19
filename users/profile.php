<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();
include_once("../includes/head.php");
include_once("../includes/authentication.php");
include_once("../includes/navbar.php");


// Fetch user data including all columns
$registrationNumber = $_SESSION['registration_number'];
$sql = "SELECT u.*, p.pic_name AS profile_photo
        FROM users u
        LEFT JOIN profile_photos p ON u.tab_id = p.user_tab_id
        WHERE u.registration_number = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $registrationNumber);
$stmt->execute();
$result = $stmt->get_result();

$user = $result->fetch_assoc();

// Fetch assigned courses
$courses = [];
$sqlCourses = "SELECT co.course_name
               FROM assigned_courses ac
               LEFT JOIN courses co ON ac.course_id = co.course_id
               WHERE ac.user_tab_id = ?";
$stmtCourses = $conn->prepare($sqlCourses);
$stmtCourses->bind_param("i", $user['tab_id']);
$stmtCourses->execute();
$resultCourses = $stmtCourses->get_result();

while ($row = $resultCourses->fetch_assoc()) {
    $courses[] = $row['course_name'];
}

$success = '';
$allowedTypes = ['image/jpeg', 'image/jpg', 'image/png'];
$maxSize = 5 * 1024 * 1024; // 5 MB max file size

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($_FILES['profilePhoto']['error'] === UPLOAD_ERR_OK) {
        $fileType = mime_content_type($_FILES['profilePhoto']['tmp_name']);
        if (!in_array($fileType, $allowedTypes)) {
            $success = 'Invalid file type. Only JPEG and PNG are allowed.';
        } elseif ($_FILES['profilePhoto']['size'] > $maxSize) {
            $success = 'File size exceeds the maximum limit of 5 MB.';
        } else {
            $targetDir = '../assets/profile_photos/';
            $tempFileName = $_FILES['profilePhoto']['tmp_name'];
            $extension = pathinfo($_FILES['profilePhoto']['name'], PATHINFO_EXTENSION);
            $newFileName = $_SESSION['user_tab_id'] . '.' . $extension;
            $targetPath = $targetDir . $newFileName;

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
                $newWidth = 100; 
                $newHeight = 100; 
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

                if (move_uploaded_file($tempFileName, $targetPath)) {
                    $checkExistence = "SELECT user_tab_id FROM profile_photos WHERE user_tab_id = ?";
                    $stmt = $conn->prepare($checkExistence);
                    $stmt->bind_param("i", $_SESSION['user_tab_id']);
                    $stmt->execute();
                    $result = $stmt->get_result();

                    if ($result->num_rows === 0) {
                        $sql = "INSERT INTO profile_photos (user_tab_id, pic_name) VALUES (?, ?)";
                        $stmt = $conn->prepare($sql);
                        $stmt->bind_param("is", $_SESSION['user_tab_id'], $newFileName);
                    } else {
                        $sql = "UPDATE profile_photos SET pic_name = ? WHERE user_tab_id = ?";
                        $stmt = $conn->prepare($sql);
                        $stmt->bind_param("si", $newFileName, $_SESSION['user_tab_id']);
                    }
                    $stmt->execute();
                    $stmt->close();
                    $success = 'Success! Login again to view the new avatar.';
                } else {
                    $success = 'File upload failed.';
                }
            } else {
                $success = 'Unsupported image format.';
            }
        }
    } else {
        $success = 'File upload error.';
    }
}
?>
</head>
<body>
<div class="container resp-margin-top">
    <div class="card">
        <div class="card-header web-color text-center text-white">
            <h3>Profile</h3>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-4 text-center">
                    <div>
                        <?php if (!empty($user['profile_photo'])) { ?>
                            <img src="assets/profile_photos/<?= $user['profile_photo'] ?>" id="profileImage" class="rounded-circle w-50 img-fluid mb-3" alt="Profile Image">
                            <form method="post" class="mb-4" enctype="multipart/form-data" action="">
                                <input class="form-control-file d-none" type="file" id="profilePhoto" name="profilePhoto" onchange="previewPhoto()">
                                <button type="button" class="btn web-button" onclick="document.getElementById('profilePhoto').click();">Change Photo</button>
                                <button type="submit" class="btn web-button" id="submitButton" style="display: none;">Save</button>
                            </form>
                        <?php } else { ?>
                            <img src="https://bootdey.com/img/Content/avatar/avatar7.png" id="profileImage" class="rounded-circle w-50 img-fluid mb-3" alt="Default Profile Image">
                            <form class="mb-4" method="post" enctype="multipart/form-data" action="">
                                <input class="form-control-file d-none" type="file" id="profilePhoto" name="profilePhoto" onchange="previewPhoto()">
                                <button type="button" class="btn web-button" onclick="document.getElementById('profilePhoto').click();">Upload Photo</button>
                                <button type="submit" class="btn web-button" id="submitButton" style="display: none;">Save</button>
                            </form>
                        <?php } ?>
                        <?php if($success): ?>
                            <p class="<?php echo ($success === 'Success! Login again to view the new avatar.') ? 'text-success fw-bold' : 'text-danger fw-bold'; ?>">
                                <?php echo $success; ?>
                            </p>
                        <?php endif; ?>
                        <h4><?= $user['name'] ?></h4>
                        <p class="text-muted"><?= $user['email'] ?></p>
                        <p>Member since: <?= date('M d, Y', strtotime($user['created_at'])) ?></p>
                    </div>
                </div>
                <div class="col-md-8">
                    <h5>About</h5>
                    <table class="table table-sm mb-5">
                        <tr><th>LMS ID</th><td><?= $user['tab_id'] ?></td></tr>
                        <tr><th>Learning Permit</th><td><?= $user['learning_permit'] ?></td></tr>
                        <tr><th>Name</th><td><?= $user['name'] ?></td></tr>
                        <tr><th>Email</th><td><?= $user['email'] ?></td></tr>
                        <tr><th>Mobile Number</th><td><?= $user['mob_num'] ?></td></tr>
                        <tr><th>Registration Number</th><td><?= $user['registration_number'] ?></td></tr>
                        <tr><th>Language</th><td><?= $user['language'] ?></td></tr>
                        <tr><th>Role</th><td><?= $user['role'] ?></td></tr>
                     <tr><th>LMS Registration Date</th><td><?= date('Y-m-d', strtotime($user['created_at'])) ?></td></tr>

                   
                    </table>
                    <h5>Assigned Courses</h5>
                    <ul class="list-group">
                        <?php foreach ($courses as $course) { ?>
                            <li class="list-group-item"><?= $course ?></li>
                        <?php } ?>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
function previewPhoto() {
    const file = document.getElementById('profilePhoto').files[0];
    const reader = new FileReader();
    reader.onload = function(e) {
        document.getElementById('profileImage').src = e.target.result;
        document.getElementById('submitButton').style.display = 'inline';
    }
    reader.readAsDataURL(file);
}
</script>
</body>
</html>
