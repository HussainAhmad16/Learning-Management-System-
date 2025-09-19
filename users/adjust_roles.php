<?php
include_once("../includes/cache_control.php");
session_start();
include_once("../includes/head.php");
include_once("../includes/authentication.php");
?>
<link rel="stylesheet" href="assets/css/users.css">
</head>
<?php

?>
<html lang="en">
<body>
<?php include_once("../includes/navbar.php"); ?>

<div style="margin-top:100px" class="container-fluid">
<?php include_once("../includes/back.php"); ?>
<hr>
<div style="margin-top:100px" class="container">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="alert alert-info d-flex align-items-center" role="alert">
                    <i class="fas fa-cog fa-spin fa-2x me-3"></i>
                    <div>
                        <h4 class="alert-heading">Under Development</h4>
                        <p>The Page is currently under development and will be available as soon as possible. Kindly visit again after a while.</p>
                        <hr>
                        <p class="mb-0">Thank you for your patience.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    </div>
  
</body>
</html>
