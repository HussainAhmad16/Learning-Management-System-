<?php
session_start();
include("../includes/disable_cache.php");
include("../includes/head.php");
?>
<link rel="stylesheet" href="assets/css/login.css">
</head>
<?php

function sendOTP($mobNum, $apiUsername, $apiPassword, $senderId)
{
    $response = array('message' => '', 'status' => 'success'); // Default response

    if (isset($_SESSION['otp_sent_time'])) {
        $timeElapsed = time() - $_SESSION['otp_sent_time'];

        if ($timeElapsed < 120) {
            $response['message'] = "You can resend OTP after 2 mins of recent attempt, please wait a moment.";
            $response['status'] = 'info';
            return $response;
        }
    }

    include("../courses/generate_otp.php");

    $smsText = "$otp Is Your OTP for DDC-LMS Registration.";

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
        $response['message'] = "OTP Sent!";
    }

    curl_close($curl);
    return $response;
}

if (isset($_SESSION['mob_num_for_reg'])) {
    $mobNum = $_SESSION['mob_num_for_reg'];
    // $mobNum = $_SESSION['mob_num_for_reg'];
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
                            <span class="highlight-text">Welcome To</span><br><span
                                class="text-nowrap text-secondary">Your
                                Learning Portal</span>
                        </h3>
                    </div>
                    <div class="col-2  d-md-block d-none"></div>
                </div>
            </nav>
    <?php include("../includes/back.php"); ?>
    <div class="container d-flex justify-content-center">
        <div class="mb-5  p-4 rounded" style="max-width: 500px; width: 100%;">
            <form class="bg-white" method="POST" id="otp-form">
                <div class="text-center mb-4">
                    <i class="bi bi-lock-fill fs-2 text-bold p-3 rounded-circle bg-primary text-white"></i>
                    <h3 class="mt-4 resp-text-head text-secondary">Verify To Login</h3>
                </div>
                
                <div class="form-group resp-text mb-4">
                   
                    <div class="input-group">
                        <span class="input-group-text bg-primary text-white"><i class="bi fs-4 bi-key-fill"></i></span>
                        <input type="text" name="otp" id="otp" class="form-control resp-text" placeholder="Enter 6 digit OTP code sent to your mobile" required>
                    </div>
                </div>
                
                <?php
                if (isset($_SESSION['otp_sent_time'])) {
                    $timeElapsed = time() - $_SESSION['otp_sent_time'];
                    if ($timeElapsed < 120) {
                        echo '<div class="alert resp-text alert-' . $otp_message['status'] . ' text-center">' . $otp_message['message'] . '</div>';
                    }
                }
                ?>

                <div class="alert alert-warning text-center resp-text" role="alert">
                    <strong>Warning!</strong> Please do not leave the registration process midway to avoid complications in your learning experience in the future.
                </div>

                <div class="text-center resp-text mt-4">
                    <a id="resend-otp" class="btn resp-text btn-outline-primary">
                        Resend OTP <i class="bi bi-arrow-clockwise"></i>
                    </a>
                    <button class="btn btn-success resp-text ms-3" name="verify" type="submit">
                        Verify <i class="bi bi-send-fill"></i>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        document.getElementById('resend-otp').addEventListener('click', function (event) {
            event.preventDefault();
            window.location.href = 'auth/login_otp.php';
        });
        $(document).ready(function () {
            $("#otp-form").submit(function (event) {
                event.preventDefault();

                var enteredOTP = $("#otp").val();

                $.ajax({
                    type: "POST",
                    url: "auth/validate_otp_reg.php",
                    data: JSON.stringify({ otp: enteredOTP }),
                    contentType: "application/json",
                    success: function (response) {
                        if (response.valid) {
                            Swal.fire({
                                title: "Verified",
                                text: "Logging you in....",
                                icon: "success",
                                showConfirmButton: false,
                            });

                            setTimeout(function () {
                                Swal.close();
                                window.location.href = "auth/set_password";
                            }, 1000);
                        } else {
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
