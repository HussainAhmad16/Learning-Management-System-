<?php
session_start();
include_once("../includes/config.php");

$successMessage = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    

    // Get the current user's ID from the session
    $user_tab_id = $_SESSION['user_tab_id'];

    // Get the form data
    $newPassword = $_POST['newPassword'];
    $confirmNewPassword = $_POST['confirmNewPassword'];

    // Validate the input
    if (empty($newPassword) || empty($confirmNewPassword)) {
        $error = "Please fill in all fields.";
    } elseif ($newPassword !== $confirmNewPassword) {
        $error = "New password and confirmation do not match.";
    } else {
        // Update the password in the database
        $updateSql = "UPDATE users SET password = ? WHERE tab_id = ?";
        $updateStmt = $conn->prepare($updateSql);
        $updateStmt->bind_param("ss", $newPassword, $user_tab_id);
        $updateStmt->execute();

        // Password updated successfully
        $successMessage = "Password updated successfully.";
    }
}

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
    <style>
    
     .web-color-text{
    color: #4477CE  !important;
  }
 .web-button {
    display: inline-block;
    color: white !important;
    padding: 10px 20px;
    
    text-decoration: none;
    transition: none !important;
    cursor: pointer;
    font-weight:bold;
    box-shadow: rgba(0, 0, 0, 0.15) 1.95px 1.95px 2.6px;
    background-color: #4477CE;
    border-bottom:  4px transparent solid !important;
  
  }

  .web-button:hover {
    color: white;
    background-color:#4477CE ;
    box-shadow: none;
    border-bottom: #F8DE22 4px solid !important;
  }
    .web-color{
    background-color: #4477CE  !important;
  }

    .pass_show {
        position: relative
    }

    .pass_show .ptxt {
        position: absolute;
        top: 50%;
        right: 10px;
        z-index: 1;
        color: #f36c01;
        margin-top: -10px;
        cursor: pointer;
        transition: .3s ease all;
    }

    .pass_show .ptxt:hover {
        color: #333333;
    }
 

.text-smooth {
    transition: color 0.3s ease !important;
    color: #666 !important;
}

.text-smooth:hover {
    color: #000 !important;
}


.form-control::placeholder {
    color: #999;
    opacity: 1;
    transition: opacity 0.3s ease, color 0.3s ease;
}

.form-control:focus::placeholder {
    opacity: 0.6;
    color: #666;
}


.form-control:hover {

    box-shadow: 0 0 10px rgba(0, 123, 255, 0.3);
    
  
}


.form-control:focus {
    border-color: rgba(0, 123, 255, 0.5) !important;
    /* Blue border on focus */
    box-shadow: 0 0 10px rgba(0, 123, 255, 0.3);
 
}
form{
    
    background:white;
    padding:40px;
    
}
</style>

<body>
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
        <div style="margin-top: 100px;" class="container-fluid" id="wrapper">
         
                        <div class="row justify-content-center">
                            
                         
                               <form method="post" class="bg-none" id="changePasswordForm">
    
    <div class="text-secondary form-group mb-4 pass_show">
        <span>Enter your new password. Ensure that the confirmation password matches the
            password you intend to set.</span>
    </div>
    <div class="form-group mb-2 pass_show">
        <input type="password" class="form-control" id="newPassword" name="newPassword" placeholder="New Password">
        <div id="newPasswordError" class="text-danger"></div>
    </div>
    <div class="form-group mb-2 pass_show">
        <input type="password" class="form-control" id="confirmNewPassword" name="confirmNewPassword"
            placeholder="Confirm Password">
    </div>
    
    <div id="responseContainer">
        <?php
        if (!empty($successMessage)) {
            echo "
            <script>
                // Display SweetAlert success message
                Swal.fire({
                    icon: 'success',
                    title: 'Password Update Successfully',
                    showConfirmButton: false,
                    timer: 1500 // Adjust the time as needed
                });

                // Redirect to logout.php after 1500 milliseconds (1.5 seconds)
                setTimeout(function() {
                    window.location.href = 'auth/logout';
                }, 1500);
            </script>
        ";

        } elseif (!empty($error)) {
            echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">' . $error . '  <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>';
        }
        ?>
    </div>

   <div class="mb-4 d-flex justify-content-between align-items-center">
    <div>
        <a id="login-show" style="scale:0.9" class="btn btn-secondary mb-3 mt-3 text-nowrap fw-bold" 
            href="auth/login">
            <i class="fas fa-arrow-left me-2"></i>Go Back
        </a>
        <button style="scale:0.9" type="submit" class="btn btn-success  mb-3 mt-3 text-nowrap">Change Password</button>
    </div>
    <span>
        <i class="fa-solid input-group-text fa-eye " id="togglePassword" style="cursor: pointer;"></i>
    </span>
</div>

</form>

                            </div>
                        </div>
                    </div>
               
          
    <script>
    const passwordInputs = document.getElementsByClassName('form-control');
    const togglePasswordIcon = document.getElementById('togglePassword');

    togglePasswordIcon.addEventListener('click', function () {
        Array.from(passwordInputs).forEach(function (input) {
            if (input.type === 'password') {
                input.type = 'text';
            } else {
                input.type = 'password';
            }
        });
    });
</script>

    <?php include('../includes/footer.php'); ?>
</body>

</html>
</html>

