<?php
session_start();
include("../includes/head.php");
include_once("../includes/authentication.php");
if($role === 'learner'){
    header('Location: no_access');
    exit;
}
$_SESSION['back_to']="users/users";
?>
</head>
<body>
    <?php include_once("../includes/navbar.php"); ?>

    <div class="container-fluid" style="margin-top: 100px;">
        <div class="row p-3">
            <?php include_once("../includes/admin_panel_sidebar.php"); ?>
            <main class="col-md-9 ms-sm-auto col-lg-9 px-md-3 container-fluid" id="content_wrapper">
                <div class="card">
                    <div class=" d-flex flex-wrap p-3 web-color justify-content-between card-head container-fluid d-flex">
                       <span class="text-white fs-4">User Changes</span>
                        <a href="users/user_changes_all" class="text-white fw-bold text-decoration-underline">All</a>
                    </div>
                    <div class="container">
                        <div class="input-group mt-3 mx-auto">
                            <input type="text" class="form-control" id="searchInput" placeholder="Search by registration number" aria-label="Search by registration number or Emp ID">
                            <button class="btn web-color text-white" type="button" id="searchButton"><i class="fas fa-search"></i></button>
                            <button class="btn btn-outline-secondary" type="button" id="clearButton"><i class="fas fa-times"></i></button>
                        </div>

                        
                    </div>

                    <!-- Loader -->
                    <div id="loader" style="display:none;" class="text-center my-3">
                        <div class="spinner-border text-primary" role="status">
                            <span class="visually-hidden">Fetching logs...</span>
                        </div>
                        <p>Fetching logs...</p>
                    </div>

                    <!-- User changes table to display logs -->
                    <div id="userChangesTable" class="p-3 table-responsive container"></div>
                </div>
            </main>
        </div>
    </div>

<script>
 $(document).ready(function(){
    $('#searchButton').click(function(){
        let regNumber = $('#searchInput').val().trim();

        if (!regNumber) {
            alert('Please enter a registration number or LMS ID.');
            return;
        }

        // Show the loader
        $('#loader').show();
        $('#userChangesTable').empty();  // Clear any previous results

        // AJAX call
        $.ajax({
            url: 'users/user_changes_bySearch_db.php',
            type: 'POST',
            data: { registration_number: regNumber },
            dataType: 'json',
            success: function(response){
                // Hide the loader
                $('#loader').hide();

                if (response.error) {
                    $('#userChangesTable').html('<p class="text-danger">Error: ' + response.error + '</p>');
                } else {
                    $('#userChangesTable').html(response.data);
                }
            },
            error: function(xhr, status, error){
                // Hide the loader
                $('#loader').hide();
                $('#userChangesTable').html('<p class="text-danger">Error fetching data: ' + xhr.status + ' ' + xhr.statusText + '</p>');
            }
        });
    });

    // Clear search and refresh table
    $('#clearButton').click(function(){
        $('#searchInput').val('');
        $('#userChangesTable').empty();  // Clear the result area
        $('#loader').hide();  // Hide the loader if it was shown
    });
});

</script>



<?php include('../includes/footer.php')?>
</body>
</html>
