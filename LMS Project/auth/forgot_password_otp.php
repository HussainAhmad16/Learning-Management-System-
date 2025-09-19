<?php
session_start();
include("../includes/disable_cache.php");
include("../includes/config.php");

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <base href="/">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <script src="https://kit.fontawesome.com/c54da6d521.js" crossorigin="anonymous"></script>
    <link href="https://fonts.googleapis.com/css2?family=Rubik:wght@500&display=swap" rel="stylesheet">
    <link rel="icon" href="assets/images/icons8-car-96.png" type="image/png" sizes="96x96">
    <link rel="shortcut icon" href="assets/images/icons8-car-96.png" type="image/png" sizes="96x96">
    <!-- custom css  -->
    <link rel="stylesheet" href="assets/css/body.css">
    <!-- SweetAlert  -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.7.22/dist/sweetalert2.all.min.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11.7.22/dist/sweetalert2.min.css" rel="stylesheet">
    <!--  jQuery  -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <title>DDC-LMS</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-4bw+/aepP/YC94hEpVNVgiZdgIC5+VKNBQNGCHeKRQN+PtmoHDEXuppvnDJzQIu9" crossorigin="anonymous">

    <link rel="icon" href="assets/images/logo.png" type="image/png">
    <link rel="shortcut icon" href="assets/images/logo.png" type="image/png">

    <link rel="stylesheet" href="assets/css/login.css">
    <script>
        if (window.history.replaceState) {
            window.history.replaceState(null, null, window.location.href);
        }
    </script>
    </head>
    <style>.web-color{
    background-color: #4477CE  !important;
  }</style>
<?php

function sendOTP($mobNum, $apiUsername, $apiPassword, $senderId)
{
    $response = array('message' => '', 'status' => 'success'); // Default response

    
    if (isset($_SESSION['otp_sent_time'])) {
    //    checking if 2 mins spent or not after recent otp sent 
        $timeElapsed = time() - $_SESSION['otp_sent_time'];

        if ($timeElapsed < 120) {
            $response['message'] = "You can resend OTP after 2 mins of recent Attempt, please wait a moment.";
            $response['status'] = 'info';
            return $response;
        }
    } 


    include("../courses/generate_otp.php");

    $smsText = "Your Verification Code To Proceed Password Reset Is : $otp";

    $smsApiUrl = "https://smartsmsgateway.com/api/api_http.php";
    $smsApiUrl .= "?username=" . urlencode($apiUsername);
    $smsApiUrl .= "&password=" . urlencode($apiPassword);
    $smsApiUrl .= "&senderid=" . urlencode($senderId);
    $smsApiUrl .= "&to=" . urlencode($mobNum);
    $smsApiUrl .= "&text=" . urlencode($smsText);
    $smsApiUrl .= "&type=text";
    $smsApiUrl .= "&datetime=" . urlencode(date("Y-m-d H:i:s"));

    $curl = curl_init();
    curl_setopt($curl, CURLOPT_URL, $smsApiUrl);
    curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);

   
    $smsResponse = curl_exec($curl);

    if ($smsResponse === false) {
        $response['message'] = "cURL Error: " . curl_error($curl);
        $response['status'] = 'danger';
    } else {
        
        $_SESSION['otp_sent_time'] = time();
        $response['message'] = "OTP sent !";
    }

    return $response;

    curl_close($curl);
}

if (isset($_SESSION['mob_num_reset_pass'])) {
  $mobNum= $_SESSION['mob_num_reset_pass'];
    //  $mobNum= '0543835981';
    $apiUsername = "ddcelearn";
    $apiPassword = "XpjpQfV1MQ";
    $senderId = "DDC";

    $otp_message = sendOTP($mobNum, $apiUsername, $apiPassword, $senderId); 

    
}



?>

<body class="bg-light">

    <nav class="navbar container-fluid w-100 bg-white">
        <div class="row container-fluid justify-content-between align-items-center">
            <div class="col-6 col-md-2 ">
                <img class="img-fluid" src="https://www.dubaidrivingcenter.net/images/footer_logo.png" alt="">
            </div>

            <div class="col text-center d-md-block d-none">
                <h3 class="login-heading login-text">
                    <span class="highlight-text">Welcome To</span><br><span class="text-nowrap text-secondary">Your
                        Learning Portal</span>
                </h3>
            </div>
            <div class="col-2  d-md-block d-none"></div>
        </div>
    </nav>
    <?php include("../includes/back.php"); ?>
    <div class="col mt-5">
        <form method="POST" id="otp-form" style=" max-width: 30rem; border: 1px solid #ccc; border-radius: 5px;"
            class="bg-white p-5 mx-auto">

            <div class="text-center mb-4">
               <img class="w-25" src="assets/images/reset-password.png">
                <h3 class="mt-5 mb-3   login-text">
                    <span class="text-secondary fs-5">Verify To Reset Password</span>
                </h3>
            </div>
            
          <div class="form-outline mb-5">
    <div class="input-group">
        <i style="border-radius:4px 0px 0px 4px" class="fas fa-key web-color p-2 px-3 text-white"></i>
        <input type="text" name="otp" placeholder="Enter 6 digit OTP code sent to your mobile" id="otp" class="form-control" />
    </div>
</div>
<div class="mb-4">
    <?php
    if (isset($_SESSION['otp_sent_time'])) {
        $timeElapsed = time() - $_SESSION['otp_sent_time'];
        if ($timeElapsed < 120) {
            echo '<div style="text-shadow:0px 0px 1px grey;" class="text-center  text-' . $otp_message['status'] . '">'.$otp_message['message'].'</div>';
        }
    }

    ?>
</div>




           
            <div class="m-auto mt-3 text-center">



            <a id="resend-otp" class="text-center btn btn-secondary">
 Resend OTP    <i class="fas ms-1 fa-redo"></i>
</a>


                <script type="text/javascript">

                </script>

                <button class="btn btn-success" name="verify" type="submit">
                    Verify <i style="transform: rotate(48deg) translate(0, 0%);" class="fa-solid fa-location-arrow"></i>
                </button>

            </div>

        </form>
    </div>

    <script>
        document.getElementById('resend-otp').addEventListener('click', function (event) {
            event.preventDefault();
            window.location.href = 'auth/forgot_password_otp.php';
        });
        $(document).ready(function () {
            $("#otp-form").submit(function (event) {
                event.preventDefault();

                
                var enteredOTP = $("#otp").val();

     $.ajax({
    type: "POST",
    url: "courses/validate_otp.php",
    data: JSON.stringify({ otp: enteredOTP }),
    contentType: "application/json",
    success: function (response) {
        if (response.valid) {
        console.log(response.message);
            // Handle successful response
            Swal.fire({
                title: "Verified",
               
                icon: "success",
                showConfirmButton: false,
            });

            setTimeout(function () {
                Swal.close();
                window.location.href = "auth/change_forgot_pass";
            }, 1000);
        } else {
            console.log(response.message);
            // Handle invalid OTP
            Swal.fire({
                title: "Error",
                text: response.message,
                icon: "error",
            });
        }
    }
});


            });


        });
    </script>

</body>

</html>