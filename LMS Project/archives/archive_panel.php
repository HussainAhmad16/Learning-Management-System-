<?php
session_start();
include_once("../includes/head.php");
include_once("../includes/authentication.php");
$_SESSION['back_to'] = 'admin_home';
if($role === 'learner'){
    header('Location: ../no_access');
    exit;
    }
?>

</head>

<?php

?>
<style>
/* .boxes .box-icon {
    transition-timing-function: ease-in !important;
    transition: 0.2s !important;
} 
.boxes:hover .box-icon {
    transform: scale(1.1);
}  */

.boxes a {
    color: #4477CE !important;
}

/* .boxes a:hover {
    color: rgb(17, 123, 245) !important;
} */

/* a .box:hover {
    border-top: 12px solid #F8DE22 !important;
} */

/* Adjust the transition properties for smoother animation */
a .box {
    transition-timing-function: ease-in-out !important;
    border-left: 6px solid #F8DE22 !important;
    transform: scale(1);
    transition: transform 0.2s ease-in-out, border-left 0.2s ease-in-out; /* Transition both transform and border-left */
}

a .box:hover {
    border-left: 12px solid #F8DE22 !important;
  
}

.box:hover {
    transition: 0.2s ease-in-out; /* Adjust the duration for other properties */
    /* transition: 0.1s !important; */ /* Removed this line */
}


</style>
<body>
    <?php include_once("../includes/navbar.php"); 
    ?> 

<main style="margin-top:100px;" class="container-fluid" id="wrapper">
                      
    <div class="row p-3">
        <!-- Sidebar (visible on larger screens) -->
   <?php include_once("../includes/admin_panel_sidebar.php"); ?>
        <!-- Content (visible on all screens) -->
        <main class="col-md-9 ms-sm-auto col-lg-9 px-md-3 container-fluid" id="content_wrapper">
        
            <div class="row">
          <?php  if (hasPermission('In Active History', $_SESSION['permissions'])){?>
        <div class="boxes col-md-4 mb-4">
                <a href="archives/move_to_archive" class="text-decoration-none">
                    <div class="box bg-light p-4 rounded shadow">
                    <div class="d-flex">
                        <i class="fas fa-boxes-packing box-icon fa-2x mb-3"></i>
                      
                        </div>
                        <h3 class="h5 fw-bold ">In Active History</h3>
                       
                    </div>
                </a>
            </div>  <?php } ?>
          
                <?php  if (hasPermission('Archived Users', $_SESSION['permissions'])){?>
                
               <div class="boxes col-md-4 mb-4">
                <a href="archives/archives" class="text-decoration-none">
                    <div class="box bg-light p-4 rounded shadow">
                    <div class="d-flex">
                        <i class="fas fa-trash box-icon fa-2x mb-3"></i>
                      
                        </div>
                        <h3 class="h5 fw-bold ">Archived Users</h3>
                       
                    </div>
                </a>
            </div>  <?php } ?>
        
        </div>
        </main>
    </div>
</main><div id="mob_back" class="d-none container-fluid text-end">
 <a class="btn text-center text-dark btn-outline" href="admin_home">
                            <i class="fa-solid fa-arrow-right-from-bracket me-1 fa-flip-horizontal"></i>Go Back
                        </a></div>
                        <?php include('includes/footer.php') ?>
</body>

</html>