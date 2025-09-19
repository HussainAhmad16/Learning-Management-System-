<?php
session_start();
include_once("includes/head.php");
?>
</head>
<body>
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6 text-center">
                <div class="alert alert-danger">
                    <h4 class="alert-heading">Access Denied!</h4>
                    <p>You do not have permission to access this page.</p>
                    <hr>
                    <p class="mb-0">Please click the button below to go back.</p>
                    <a href="javascript:history.back()" class="btn btn-primary mt-3">
    <i class="fas fa-arrow-left"></i> Go Back
</a>

                </div>
            </div>
        </div>
    </div>
</body>
