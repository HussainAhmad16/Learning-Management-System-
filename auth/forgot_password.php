<?php
// error_reporting(E_ALL);
// ini_set('display_errors', 1);
session_start();
include_once("../includes/config.php");

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <base href="/">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
 <script src="https://kit.fontawesome.com/f7976bd20e.js" crossorigin="anonymous"></script>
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
</head>
    <link rel="icon" href="assets/images/logo.png" type="image/png">
    <link rel="shortcut icon" href="assets/images/logo.png" type="image/png">
    <link rel="stylesheet" href="assets/css/login.css">
    <script>
        if (window.history.replaceState) {
            window.history.replaceState(null, null, window.location.href);
        }
    </script>
    </head>
<style>
    body {
        /* font-family:'Gill Sans', 'Gill Sans MT', Calibri, 'Trebuchet MS', sans-serif !important; */
        font-family: 'Lato', 'Open Sans', 'Source Sans Pro', 'Noto Sans', sans-serif !important;
    }
    .web-color {
        background-color: #4477CE !important;
    }
    .web-color-text {
        color: #4477CE !important;
    }
    .web-button {
        display: inline-block;
        color: white !important;
        padding: 10px 20px;
        text-decoration: none;
        transition: none !important;
        cursor: pointer;
        font-weight: bold;
        box-shadow: rgba(0, 0, 0, 0.15) 1.95px 1.95px 2.6px;
        background-color: #4477CE;
        border-bottom: 4px transparent solid !important;

    }
    .web-button:hover {
        color: white;
        background-color: #4477CE;
        box-shadow: none;
        border-bottom: #F8DE22 4px solid !important;
    }
    .resp-text-head {
        font-size: 25px;
    }
    .resp-text-sub-head {
        font-size: 25px;
    }
    @media (max-width: 600px) {
        .resp-text-head {
            font-size: 18px;
        }
        .resp-text-sub-head {
            font-size: 18px;
        }
    }
</style>
<body class="bg-light">
    <?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST["verify"])) {
        // Extract the entered registration number
        $registrationNumber = $_POST["reg"];
        // Query the database to check if the user exists
        $query = "SELECT * FROM users WHERE registration_number = ?";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("s", $registrationNumber);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($result->num_rows > 0) {
            $user = $result->fetch_assoc();
            $_SESSION['user_tab_id'] = $user['tab_id'];
            $_SESSION['mob_num_reset_pass'] = $user['mob_num'];
            echo '<script>window.location.href = "auth/forgot_password_otp";</script>';
            exit();
        } else {
            // User not found, display a SweetAlert and go back
            echo '<script>
                    Swal.fire({
                        icon: "error",
                        title: "User not found",
                        text: "Please check your registration number.",
                        confirmButtonText: "OK"
                    }).then(() => {
                        window.history.back();
                    });
                  </script>';
        }
        $stmt->close();
    }
}
?>
<div class="container-fluid">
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
 <div style="scale:0.9;" class="row">
                <!-- Image container (visible on large screens) -->
                <div class="col-md-4 d-none d-md-block">
                    <div class="d-flex align-items-center justify-content-center h-100">
                        <img src="assets/images/reset-password-icon-29.jpg" alt="E-Learning Image" class="img-fluid">
                    </div>
                </div>
                <div style="height:55vh;" class="col-12 col-sm-12 col-md-4">
                    <div class="text-center  mt-0 p-0">
                        <h3 class="mb-4 d-block d-md-none login-heading login-text">
                            <span class="highlight-text">Reset Password</span>
                        </h3>
                        <form method="POST" id="reg-form"
        style="display:block; max-width: 30rem; border: 1px solid #ccc; border-radius: 5px;"
        class="bg-white p-5 mx-auto">
        <div class="text-center mb-4">
            <img src="assets/images/verified-account.png" class=" w-25"></img>
            <h3 class="mt-4   login-text">
                <span class="text-secondary fs-5">Verification</span>
            </h3>
        </div>
      <center>  <span class="text-dark  fw-bold mx-auto">We need to verify that its you.Please fill the<strong class="text-danger"> Registration Number </strong> or <strong class="text-danger"> Employee ID </strong> below</span></center>
       <br><br>
        <div class="form-outline mb-5">
            <div class="input-group">
                <i style="border-radius:4px 0px 0px 4px" class="fas fa-hashtag web-color p-2 px-3 text-white"></i>
                <input type="text" name="reg" placeholder="Registration Number/Emp ID To" id="reg"
                    class="form-control " required />
            </div>
        </div>
        <div class="pt-1 mb-4 d-flex">
        <a id="login-show" class="btn btn-secondary m-1 text-white w-100 btn btn-block p-2 text-nowrap "
                style="border-radius: 5px;" href="auth/login"> <i class="fas fa-arrow-left me-2"></i>Go Back
            </a>
            <button class="btn text-white w-100 m-1 btn p-2 btn-block w-50 text-nowrap web-button" name="verify"
                type="submit">
                Submit
            </button>
        </div>
    </form>
                    </div>
                </div>
   <!-- Image container (visible on small screens) -->
   <div class="col-12 col-sm-12 col-md-4 d-none d-md-block">
                    <div class="d-flex align-items-center justify-content-center h-100">
                        <!-- <img src="assets/images/login_to.png" alt="E-Learning Image" class="img-fluid w-50"> -->
                    </div>
                </div>
            </div>
</body>
</html>