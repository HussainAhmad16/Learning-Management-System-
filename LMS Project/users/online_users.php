<?php
session_start();
include("../includes/head.php");
include_once("../includes/authentication.php");
if($role === 'learner'){
    header('Location: no_access');
    exit;
    }
$time = time();
$_SESSION['back_to'] = 'admin_home';
?>
</head>
<style type="text/css">
    body {
        margin: 0;
        padding: 0;
        background-color: #17a2b8;
        height: 100vh;
    }

      .img-circle {
        width: 50px;
        height: 70px;
        border-radius: 50%;
        border: 2px solid grey;
        object-fit: cover;
        overflow: hidden;
        display: inline-block;
    }
    .table-cell {
        vertical-align: middle;
    }
/* The Modal */
.modal {
    display: none; /* Hidden by default */
    position: fixed; /* Stay in place */
    z-index: 1000; /* Sit on top */
    padding-top: 50px; /* Location of the box */
    left: 0;
    top: 0;
    width: 100%; /* Full width */
    height: 100%; /* Full height */
    overflow: auto; /* Enable scroll if needed */
    background-color: rgba(0, 0, 0, 0.7); /* Black w/ opacity */
}

/* Modal Content (image) */
.modal-content {
    margin: auto;
    display: block;
    width: 50%; /* Adjust as needed */
    height:50%;
    object-fit:contain;
    max-width: 700px; /* Maximum width */
    background-color:transparent;
    border:solid;
}

/* Caption of Modal Image */
#caption {
    margin: auto;
    display: block;
    width: 50%; /* Adjust as needed */
    text-align: center;
    color: #ffffff;
    padding: 10px 0;
    background-color: rgba(0, 0, 0, 0.5); /* Semi-transparent black background */
}

/* Close Button */
.close {
    position: absolute;
    top: 15px;
    right: 35px;
    color: #ffffff;
    font-size: 40px;
    font-weight: bold;
    transition: 0.3s;
}

.close:hover,
.close:focus {
    color: #bbbbbb;
    text-decoration: none;
    cursor: pointer;
}
.profile-img:hover{
    cursor:pointer;    
}
</style>

<body>
    <?php include_once("../includes/navbar.php"); ?>

    <div class="container-fluid" style="margin-top: 100px;">
      
        <div class="row p-3">
            <?php include_once("../includes/admin_panel_sidebar.php"); ?>
            <main class="col-md-9 ms-sm-auto col-lg-9 px-md-3 container-fluid" id="content_wrapper">
                <div class="card">
				<div class="text-white fs-4 p-3 web-color card-head container-fluid d-flex">
   <span class=" me-2"> Online Users:</span> <span id="onlineUserCount"> Loading...</span> 
</div>
<div class="container">
<div class="input-group  mt-3 mx-auto">
    <input type="text" class="form-control" id="searchInput" placeholder="Search by student name" aria-label="Search by student name">
    <button class="btn web-color text-white" type="button" id="searchButton"><i class="bi bi-search"></i></button>
    <button class="btn btn-outline-secondary" type="button" id="clearButton"><i class="bi bi-x-circle"></i></button>
</div>

<hr>
           </div>     
                    <div id="pagination" class="text-center mx-auto "></div>
                    
                    <div id="userStatusTable" class="px-3 table-responsive"></div>
                </div>
            </main>
        </div>
    </div>
    <!-- The Modal -->
<div id="myModal" class="modal">
    <span class="close">&times;</span>
    <img class="modal-content" id="img01">
    <div id="caption"></div>
</div>

</body>
<script>

var intervalId; // Variable to store the interval ID

// Add an event listener for the search button
$('#searchInput').on('input', function () {
    var searchInputValue = $('#searchInput').val();
    if (searchInputValue.trim() !== '') {
        // Call the function with the search parameter
        searchUserStatus(searchInputValue);
        clearInterval(intervalId); // Clear the interval when a search is performed
    } else {
        // If the search input is empty, reload the default user status
        loadUserStatus(currentPage);
        intervalId = setInterval(function () {
            loadUserStatus(currentPage);
        }, 10000); // Restart the interval
    }
});

// Function to load user status based on the search parameter
function searchUserStatus(searchParam) {
    jQuery.ajax({
        url: 'users/get_user_status.php',
        type: 'GET',
        data: { page: currentPage, search: searchParam },
        success: function (result) {
            var parts = result.split('|||||');
            var html = parts[0];
            var totalPages = parseInt(parts[1]);
            var totalRecords = parseInt(parts[2]);

            // Update the table data here
            jQuery('#userStatusTable').html(html);

            // Update the currentPage variable to the newly loaded page
            currentPage = 1; // Reset to the first page when searching
            updatePaginationControls(currentPage, totalPages);

            jQuery('#onlineUserCount').text(totalRecords);
        }
    });
}

$('#clearButton').on('click', function () {
    $('#searchInput').val(''); // Clear the search input
    loadUserStatus(currentPage); // Reload the default user status
    intervalId = setInterval(function () {
        loadUserStatus(currentPage);
    }, 10000); // Restart the interval
});
var currentPage = 1; 
var maxVisiblePages = 5; 

function loadUserStatus(page) {
    jQuery.ajax({
        url: 'users/get_user_status.php?page=' + page,
        success: function (result) {
            var parts = result.split('|||||');
            var html = parts[0];
            var totalPages = parseInt(parts[1]);
            var totalRecords = parseInt(parts[2]);

            // Update the table data here
            jQuery('#userStatusTable').html(html);

            // Update the currentPage variable to the newly loaded page
            currentPage = page;

            updatePaginationControls(currentPage, totalPages);

            jQuery('#onlineUserCount').text(totalRecords);
        }
    });
}

function updatePaginationControls(currentPage, totalPages) {
    var pagination = $('#pagination');
    pagination.empty();

    if (totalPages <= 1) {
        return; 
    }

    var prevPage = currentPage - 1;
    var nextPage = currentPage + 1;
    var lastPage = totalPages;
    var firstPage = 1;

    var startPage = Math.max(1, currentPage - Math.floor(maxVisiblePages / 2));
    var endPage = Math.min(totalPages, startPage + maxVisiblePages - 1);

    pagination.append('<ul class="pagination">');

    pagination.find('ul').append('<li class="page-item"><a class="page-link" href="javascript:void(0);" onclick="loadUserStatus(' + firstPage + ')">First</a></li>');

    if (prevPage > 0) {
        pagination.find('ul').append('<li class="page-item"><a class="page-link" href="javascript:void(0);" onclick="loadUserStatus(' + prevPage + ')">Previous</a></li>');
    }

    for (var i = startPage; i <= endPage; i++) {
        if (i === currentPage) {
            pagination.find('ul').append('<li class="page-item active"><span class="page-link">' + i + '</span></li>');
        } else {
            pagination.find('ul').append('<li class="page-item"><a class="page-link" href="javascript:void(0);" onclick="loadUserStatus(' + i + ')">' + i + '</a></li>');
        }
    }

    if (nextPage <= totalPages) {
        pagination.find('ul').append('<li class="page-item"><a class="page-link" href="javascript:void(0);" onclick="loadUserStatus(' + nextPage + ')">Next</a></li>');
    }

    pagination.find('ul').append('<li class="page-item"><a class="page-link" href="javascript:void(0);" onclick="loadUserStatus(' + lastPage + ')">Last</a></li>');

    pagination.append('</ul>');
}

loadUserStatus(currentPage);

// Start the interval for auto-refresh
intervalId = setInterval(function () {
    loadUserStatus(currentPage); 
}, 10000);

function showModal() {
    // Get the modal
    var modal = document.getElementById("myModal");

    // Get the image and insert it inside the modal
    var img = document.getElementsByClassName("profile-img");
    var modalImg = document.getElementById("img01");
    var captionText = document.getElementById("caption");

    for (var i = 0; i < img.length; i++) {
        img[i].onclick = function () {
            modal.style.display = "block";
            modalImg.src = this.src;
            captionText.innerHTML = this.alt;
        };
    }

    // Get the <span> element that closes the modal
    var span = document.getElementsByClassName("close")[0];

    // When the user clicks on <span> (x), close the modal
    span.onclick = function () {
        modal.style.display = "none";
    }
}
showModal(); 
</script>
