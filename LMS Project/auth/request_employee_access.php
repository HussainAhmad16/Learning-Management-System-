<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
include("../includes/disable_cache.php");
session_start();


// this is the part of preventing multi login , not working below
//  because of the output sent before header thats why placed here before all outputs 
if (isset($_POST['login'])) {
    session_regenerate_id();
}
?>
<?php
require_once('../includes/config.php');
include('../includes/functions/permissions.php');
if (isset($_SESSION['role'])) {
    $role = $_SESSION['role'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <base href="/">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!--<script src="https://kit.fontawesome.com/c54da6d521.js" crossorigin="anonymous"></script>-->
   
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
    <!-- Font Awesome -->
<link
  href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css"
  rel="stylesheet"
/>
<!-- Google Fonts -->
<link
  href="https://fonts.googleapis.com/css?family=Roboto:300,400,500,700&display=swap"
  rel="stylesheet"
/>
<!-- MDB -->
<link
  href="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/7.3.2/mdb.min.css"
  rel="stylesheet"
/>

    <link rel="icon" href="assets/images/logo.png" type="image/png">
    <link rel="shortcut icon" href="assets/images/logo.png" type="image/png">

 
    <!--progressive web app -->

<link rel="manifest" href="manifest.webmanifest">

  <!--regestring service file for PWA-->
 <script>
    if ('serviceWorker' in navigator) {
      window.addEventListener('load', () => {
        navigator.serviceWorker.register('service-worker.js')
          .then(registration => {
            console.log('Service Worker registered with scope:', registration.scope);
          })
          .catch(error => {
            console.error('Service Worker registration failed:', error);
          });
      });
    }
  </script>
  <!---------------------->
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

<script type="text/javascript">

            localStorage.openpages = Date.now();
            window.addEventListener('storage', function (e) {
                if (e.key == "openpages") {
                    // Listen if anybody else is opening the same page!
                    localStorage.page_available = Date.now();
                }
                if (e.key == "page_available") {
                    window.location.href = "index"
                }
            }, false);
        

</script>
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
        <section class="vh-100" style="background-color: #eee;">
  <div class="container h-100">
    <div class="row d-flex justify-content-center align-items-center h-100">
      <div class="col-lg-12 col-xl-11">
        <div class="card text-black" style="border-radius: 25px;">
          <div class="card-body p-md-5">
            <div class="row justify-content-center">
              <div class="col-md-10 col-lg-6 col-xl-5 order-2 order-lg-1">

                <p class="text-center h1 fw-bold mb-5 mx-1 mx-md-4 mt-4">Account Request</p>

          <form method="POST" id="request-form"  class="mx-1 mx-md-4">

    <div class="input-group mb-4">
        <span class="input-group-text"><i class="fas fa-id-badge"></i></span>
        <input type="number" id="employee_id" name="employee_id" class="form-control" placeholder="Enter Employee ID" style="border-radius: 0px 5px 5px 0px !important;" required />
    </div>
    
    <div class="input-group mb-4">
        <span class="input-group-text"><i class="fas fa-user"></i></span>
        <input type="text" id="full_name" name="full_name" class="form-control" placeholder="Enter Full Name" style="border-radius: 0px 5px 5px 0px !important;" required />
    </div>
   
    <div class="input-group mb-4">
        <span class="input-group-text"><i class="fas fa-phone-alt"></i></span>
        <input type="number" id="mobile_number" name="mobile_number" class="form-control" placeholder="Enter Active Mobile Number" style="border-radius: 0px 5px 5px 0px !important;" required />
    </div>
 
    <div class="input-group mb-4">
        <span class="input-group-text"><i class="fas fa-envelope"></i></span>
        <input type="email" id="email" name="email" class="form-control" placeholder="Enter Email Address" style="border-radius: 0px 5px 5px 0px !important;" required />
    </div>
    <br>
    <div class="d-flex justify-content-center mx-4 mb-3 mb-lg-4 mt-3">
        <a id="login-show"  class="btn-small btn btn-secondary mb-3 mt-3 m-2 text-nowrap fw-bold" href="auth/login">
            <i class="fas fa-arrow-left me-2"></i>Go Back
        </a>
        <button type="submit" class="btn-small btn btn-primary mb-3 mt-3 m-2 text-nowrap fw-bold">
            <i class="fas fa-paper-plane me-2"></i>Submit Request
        </button>
    </div>
</form>




              </div>
              <div class="col-md-10 col-lg-6 col-xl-7 d-flex align-items-center order-1 order-lg-2">

                <img src="https://mdbcdn.b-cdn.net/img/Photos/new-templates/bootstrap-registration/draw1.webp"
                  class="img-fluid" alt="Sample image">

              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
<script>
$(document).ready(function() {
    $('form').on('submit', function(e) {
        e.preventDefault(); // Prevent the default form submission

        $.ajax({
            type: 'POST',
            url: 'auth/request_account_db.php',
            data: $(this).serialize(),
            dataType: 'json',
            success: function(response) {
                if (response.status === 'success') {
                    Swal.fire({
                        icon: 'success',
                        title: 'Request Submitted!',
                        text: response.message,
                        showConfirmButton: false, // Hide the OK button
                        timer: 2000 // Automatically close the alert after 2 seconds
                    }).then(function() {
                        window.location = 'thank_you';
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Submission Failed',
                        text: response.message,
                    });
                }
            },
            error: function(xhr, status, error) {
                Swal.fire({
                    icon: 'error',
                    title: 'Submission Failed',
                    text: 'There was an issue with the request. Please try again later.',
                });
            }
        });
    });
});
</script>


        </body></html>