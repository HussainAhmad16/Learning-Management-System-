<?php 
session_start();
include_once("../includes/head.php");
include_once("../includes/authentication.php");
?>

<body>
    <?php include_once("../includes/navbar.php"); ?>
    <div style="margin-top: 100px;" class="container-fluid" id="wrapper">
        <div class="row p-3">
            <!-- Sidebar (visible on larger screens) -->
            <?php include_once("../includes/admin_panel_sidebar.php"); ?>
            <!-- Content (visible on all screens) -->
            <main class="col-md-9 ms-sm-auto col-lg-9 px-md-3 container-fluid" id="content_wrapper">
                <div class="card pb-4 pb-lg-0 pb-xl-0">
                    <div class="container-fluid web-color text-white card-header text-center">
                        <h4>Theory Lecture Update Record</h4>
                    </div>
                    <div class="container table-responsive card-body">
                        <table style="font-size:12px;" class="table text-secondary  fw-bold table-bordered">
                            <thead>
                                <tr>
                                    <th>Registration</th>
                                    <th>Name</th>
                                    <th>LP No</th>
                                    <th>Category</th>
                                    <th>Lecture</th>
                                    <th>Success</th>
                                    <th>ERP Response</th>
                                    <th>Class Date</th>
                                    <th>S.Time</th>
                                    <th>E.Time</th>
                                    <th>Topic</th>
                                </tr>
                            </thead>
                            <tbody id="results_body">
                                <!-- Results will be inserted here -->
                            </tbody>
                        </table>
                        <div class="search-wrapper">
                            <input type="text" id="search_input" class="form-control" placeholder="Search by registration or LP number">
                            <button id="search_button" class="btn btn-primary">Search</button>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <style>
        .search-wrapper {
            position: relative;
            width: 27%;
        }
        .search-wrapper input {
            border-radius: 0px 0px 0px 0px; /* Rounded corners */
            padding-right: 0; /* Remove padding to fit button */
        }
        .search-wrapper button {
            border-radius: 0 0px 0px 0; /* Rounded corners */
            position: absolute;
            top: 0;
            right: 0;
            height: 100%;
        }
        .search-wrapper input,
        .search-wrapper button {
            height: 40px; /* Adjust height as needed */
        }
    </style>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#search_button').click(function() {
                var searchTerm = $('#search_input').val();
                $.ajax({
                    url: 'reports/theory_attendance_server.php',
                    type: 'GET',
                    data: { search: searchTerm },
                    dataType: 'json',
                    success: function(response) {
                        $('#results_body').html(response.data);
                    },
                    error: function(xhr, status, error) {
                        console.error('AJAX Error: ' + status + error);
                    }
                });
            });
        });
    </script>
</body>
</html>
