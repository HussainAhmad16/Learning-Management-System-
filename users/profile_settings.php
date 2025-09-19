<?php
session_start();
include_once("../includes/head.php"); // Include your database connection file
include_once("../includes/authentication.php");


?>

</head>
<?php
?>
<html lang="en">
<style>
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
</style>

<body>
    <?php include_once("../includes/navbar.php"); ?>
    <div style="margin-top: 100px;" class="container-fluid" id="wrapper">
        <div class="row p-3">

            <?php if($role!='learner'){ include_once("../includes/admin_panel_sidebar.php"); }?>
            <main class="col-md-9 ms-sm-auto col-lg-9 px-md-3 container-fluid" id="content_wrapper">
                <div class="m-0">
                    <div style="height: 100%;" class="card mb-4">
                        <div class="card-header  web-color text-white">
                            <div class="row align-items-center justify-content-center">
                                <div class="col text-lg-start text-md-start text-xl-start">
                                    <h2 style="color: #4477CE;" class="ms-lg-3 fs-4 text-center ms-xl-3 ms-md-3 font-weight-bold text-white">Profile Settings</h2>
                                </div>
                            </div>
                        </div>
                        <div class="card-body">
                            <!-- Tab bar for profile settings -->
                            <ul class="nav nav-tabs" id="profileSettingsTab" role="tablist">
                                <li class="nav-item" role="presentation">
                                    <a class="nav-link  text-secondary <?php if(str_contains($_SERVER['REQUEST_URI'],"change_profile_photo")) {
                                        echo 'active fw-bold text-dark';} ?>" id="changeProfilePhoto-tab" data-toggle="tab" href="users/profile_settings?change_profile_photo" role="tab" aria-controls="changeProfilePhoto" aria-selected="true">Change Profile Photo</a>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <a class="nav-link text-secondary
                                    <?php if(str_contains($_SERVER['REQUEST_URI'],"change_password")) {
                                        echo 'active fw-bold text-dark';} ?>"
                                        id="changePassword-tab" data-toggle="tab" href="users/profile_settings?change_password" role="tab" aria-controls="changePassword" aria-selected="true">Change Password</a>
                                </li>
                                <!-- Add more tabs for other profile settings -->
                            </ul>

                            <!-- Tab content for profile settings -->
                            <?php  
                            if(str_contains($_SERVER['REQUEST_URI'],"change_profile_photo")){
                                include('change_profile_photo.php');
                             
                            }
                            elseif(str_contains($_SERVER['REQUEST_URI'],"change_password")){
                                include('change_password_frontend.php');
                            }
                            ?>
                            
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>
  
      <?php include('../includes/footer.php'); ?>
</body>
</html>


