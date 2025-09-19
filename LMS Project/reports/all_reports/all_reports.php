<?php
session_start();
include_once("../../includes/head.php");
include_once("../../includes/authentication.php");
 $_SESSION['back_to'] = 'reports/reports_panel';
if($role === 'learner'){
    header('Location: ../../no_access');
    exit;
    
    }
?>
</head>
<link rel="stylesheet" href="assets/css//admin_home.css">
<body>
    <?php include("../../includes/navbar.php"); ?>
    <div style="margin-top:100px;" class="container-fluid" id="wrapper">
    <div class="row p-3">
    <?php include_once("../../includes/admin_panel_sidebar.php"); ?>
    <main class="col-md-9 ms-sm-auto col-lg-9 px-md-3 container-fluid" id="content_wrapper">
      <div class="card">
    <?php include('tab_bar.php');?>
    </div>
     </main>
    </div>
    </div> 
</body>
</html>