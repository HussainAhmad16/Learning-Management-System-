<?php 
session_start();
include('../includes/head.php'); ?>
</head>
<body>
    <?php
    // Your PHP code here to determine if the message should be displayed
     // Set this to true or false based on your condition
    
    if ($role=='admin' || $role=='co-admin' || $role==='super-admin') {
        echo '<div class="message-box">
                  No path is found. Please confirm the selected authoring tool was correct while uploading the lesson Or the file is Uploaded Successfully.
              </div>';
    }
    else {
        echo '<div class="message-box">
                  No path is found. Please Contact the IT department.
              </div>';
    }
    ?>
</body>
</html>

<style>
    /* CSS for the message box */
    .message-box {
        background-color: #f8d7da; /* Red background color */
        color: #721c24; /* White text color */
        padding: 10px;
        text-align: center;
        font-size: 18px;
        font-weight: bold;
    }
</style>
