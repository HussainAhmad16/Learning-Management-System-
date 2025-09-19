 <?php
// error_reporting(E_ALL);
// ini_set('display_errors', 1);
$font = realpath(__DIR__ . '/fonts/times.TTF');

$font_instructor = realpath(__DIR__ . '/fonts/GreatVibes-Regular.TTF');
$image = imagecreatefromjpeg("assets/images/certificate.jpg");
$color = imagecolorallocate($image, 19, 21, 22);
$instructor_color = imagecolorallocate($image, 68, 119, 206); // #4477CE
$date_color = imagecolorallocate($image, 80, 80, 80);

$instructor_name = "DDC - LMS";
$learner_name = $_SESSION['name'];

// Generate a serial number
$serial_number = generateSerialNumber(); 


$now = new DateTime();


$date = $now->format('d/m/Y');


$expiry_date = new DateTime();
$expiry_date->add(new DateInterval('P2Y'));


$expiry_date = $expiry_date->format('d/m/Y');

$learner_bbox = imagettfbbox($font_size, 0, $font, $learner_name);

if ($learner_bbox[2] - $learner_bbox[0] >= 25) {
    // If the width of learner_name is less than or equal to 25 characters, switch to a smaller font size
    $font_size = 60;
    $learner_bbox = imagettfbbox($font_size, 0, $font, $learner_name);
}
else{
     $font_size = 75;
    $learner_bbox = imagettfbbox($font_size, 0, $font, $learner_name);
}

// Calculate the text width
$text_width = $learner_bbox[2] - $learner_bbox[0];

// Calculate the x-coordinate for centering (regardless of font size)
$learner_x = (imagesx($image) - $text_width) / 2;
$learner_y = 1000;


$instructor_bbox = imagettfbbox(50, 0, $font, $instructor_name);





$instructor_x = 150; 
$instructor_y = 1700;

$course_x = 800; 
$course_y = 1350;


$course_bbox = imagettfbbox(90, 0, $font, $course_name);


if ($course_bbox[2] - $course_bbox[0] > $course_x) {

  $course_name_wrapped = wordwrap($course_name, 25, "\n");

  imagettftext($image, 80, 0, $course_x, $course_y, $instructor_color, $font, $course_name_wrapped);
} else {

  imagettftext($image, 90, 0, $course_x, $course_y, $instructor_color, $font, $course_name);
}

imagettftext($image, 35, 0,1200, 1700, $date_color, $font, $serial_number);

imagettftext($image, 50, 0, $instructor_x, $instructor_y, $instructor_color, $font_instructor, $instructor_name);
imagettftext($image, $font_size, 0, $learner_x, $learner_y, $color, $font, $learner_name);
imagettftext($image, 35, 0, 1800, 1700, $date_color, $font, $date);
imagettftext($image, 35, 0, 2200, 1700, $date_color, $font, $expiry_date);

$learner_name_with_timestamp = $_SESSION['name'] . '_' . uniqid();
$certificate_filename = 'certificate_' . $learner_name_with_timestamp . '.jpg';
$certificate_dir = 'certificates/awarded_certificates/';
if (!is_dir($certificate_dir)) {
mkdir($certificate_dir, 0755, true);
}

$certificate_filename = 'certificate_' . uniqid() . '.jpg';

$certificate_path = $certificate_dir . $certificate_filename;

imagejpeg($image, $certificate_path);
imagedestroy($image);

function generateSerialNumber() {
    $serial_number = 'DDC'; 

    $num_chars = 3; 
    $alpha_chars = 3;

   
    $digits = '0123456789';
    $letters = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';

    for ($i = 0; $i < $num_chars; $i++) {
        $random_digit = $digits[rand(0, strlen($digits) - 1)];
        $serial_number .= $random_digit;
    }

    // Generate the remaining uppercase letters for the serial number
    for ($i = 0; $i < $alpha_chars; $i++) {
        $random_letter = $letters[rand(0, strlen($letters) - 1)];
        $serial_number .= $random_letter;
    }

    return $serial_number;
}

?>