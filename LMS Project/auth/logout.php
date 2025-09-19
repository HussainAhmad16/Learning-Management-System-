<?php
session_start();
include('../includes/head.php');
include('../includes/disable_cache.php');

// $user_tab_id = $_SESSION['user_tab_id'];

        session_id($_SESSION['user_session_id']);
        session_destroy();
        ob_end_clean();
       echo '<script>
if (\'serviceWorker\' in navigator && window.matchMedia(\'(display-mode: standalone)\').matches) {
    // Running in a PWA, redirect to lmsddc.com
    window.location.href = "https://lmsddc.com/auth/login";
} else {
    // Not running in a PWA, redirect to dubaidrivingcenter.net
    window.location.href = "https://lmsddc.com/auth/login";
    // window.location.href = "https://www.dubaidrivingcenter.net";
}
</script>';

      exit;

// if(isset($_SESSION['loggedin']) && $role==='learner'){
    

  

//     if(isset($_SESSION['course_id_for_time_tracking'])){
//     $course_id = $_SESSION['course_id_for_time_tracking'];}

//     $sql = "SELECT status FROM completed_courses WHERE user_tab_id = ? AND course_id = ?";
//     $stmt = $conn->prepare($sql);

//     if ($stmt) {
//         $stmt->bind_param("ii", $user_tab_id, $course_id);
//         $stmt->execute();
//         $stmt->store_result();

//         if ($stmt->num_rows == 0) {
//       if (strpos($_SERVER['REQUEST_URI'], 'lesson') !== false) {

//         if (!isset($_SESSION['lesson_content_time'])) {
//             $_SESSION['lesson_content_time'] = time();
//         }
        
//       } else {
//         if (isset($_SESSION['lesson_content_time'])) {
//             $start_time = $_SESSION['lesson_content_time'];
//             $end_time = time();
//             $user_tab_id = $_SESSION['user_tab_id'];
//             if (isset($_SESSION['course_id'])) {
//                 $course_id = $_SESSION['course_id_for_time_tracking'];
//             }
//             $start_time_db=date('Y-m-d H:i:s', $start_time);
//             $end_time_db=date('Y-m-d H:i:s', $end_time);
//                 $sql = "INSERT INTO time_tracking (user_tab_id, course_id, start_time, end_time) VALUES (?, ?, ?, ?)";
//                 $stmt = $conn->prepare($sql);
//                 if ($stmt) {
//                     $stmt->bind_param("iiss", $user_tab_id, $course_id, $start_time_db, $end_time_db);
//                     $stmt->execute();
//                     if ($stmt->error) {
//                         echo '<h1 style="margin-top:150px">Failed: ' . $stmt->error . '</h1>';
//                     } else {
//                         // echo '<h1 style="margin-top:150px">Success</h1>';
//                         unset($_SESSION['lesson_content_time']);
//                         unset($_SESSION['course_id']);
//                     }
//                 } else {
//                     echo '<h1 style="margin-top:150px">Database Error</h1>';
//                 }
//         }
//       }
      
//       // if (isset($_SESSION['lesson_content_time'])) {
//       //   $lessonContentTime = $_SESSION['lesson_content_time'];
//       //   echo '<h1 style="margin-top:150px">Time when "lesson_content" first appeared: ' . date('Y-m-d H:i:s', $lessonContentTime) . '</h1>';
//       // }
//       }
//       unset($_SESSION['user_session_id']);
//       session_destroy();
     
//       echo '<script>';
//       echo 'window.location.href = "auth/login";';
//       echo '</script>';
      
//       exit;
//      }
//     }
//     else{
//         unset($_SESSION['user_session_id']);
//         session_destroy();
//         ob_end_clean();
//         echo '<script>';
//         echo 'window.location.href = "auth/login";';
//         echo '</script>';
        
//       exit;
//     }
 
?>