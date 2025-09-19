<?php
// error_reporting(E_ALL);
// ini_set('display_errors', 1);
session_start();
include("../includes/head.php");
include_once("../includes/authentication.php");
$_SESSION['back_to']="users/user_changes_bySearch";
// Redirect if the user is a learner
if ($role === 'learner') {
    header('Location: no_access');
    exit;
}


// Fetch distinct field names from user_change_logs table
$fieldNamesQuery = "SELECT DISTINCT field_name FROM user_change_logs";
$fieldNamesResult = $conn->query($fieldNamesQuery);

$fieldNames = [];
if ($fieldNamesResult) {
    while ($field = $fieldNamesResult->fetch_assoc()) {
        $fieldNames[] = $field['field_name'];
    }
}

?>

<style>
  .modal-content {
    transition: opacity 0.5s, transform 0.5s;
  }
  
</style>

<body>
    <?php include("../includes/navbar.php");?>
<div class="container-fluid" style="margin-top: 100px;">
    <div class="row p-3">
        <?php include_once("../includes/admin_panel_sidebar.php"); ?>
        <main class="col-md-9 mb-5 ms-sm-auto col-lg-9 px-md-3 container-fluid" id="content_wrapper">
            <div class="card">
                <div class="text-white fs-4 p-3 web-color d-flex card-head align-items-center">
                    <div class="text-center">
                        <span>User Changes</span>
                    </div>
                </div>

                <div class="container my-3">
                    <div class="ms-auto">
                        <form id="searchForm" method="POST" class="d-flex align-items-center">
                            <div class="input-group">
                                <input type="text" name="searchFieldDisplay" id="searchFieldDisplay" class="form-control" list="fieldNames" placeholder="Select field name to search">
                                <datalist id="fieldNames">
                                    <?php foreach ($fieldNames as $fieldName): ?>
                                        <?php 
                                        $formattedFieldName = ucwords(str_replace('_', ' ', $fieldName)); 
                                        ?>
                                        <option value="<?php echo htmlspecialchars($formattedFieldName); ?>" data-original="<?php echo htmlspecialchars($fieldName); ?>"></option>
                                    <?php endforeach; ?>
                                </datalist>
                                <input type="hidden" name="searchField" id="searchField">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fa fa-search"></i> <!-- Search icon -->
                                </button>
                                <button type="button" id="clearSearch" class="btn btn-outline-secondary">
                                    <i class="fa fa-times"></i> <!-- Clear icon -->
                                </button>
                            </div>
                        </form>
                    </div>

                    <hr>

                    <!-- Scrollable container for the table -->
                    <div class="table-container" id="table-container">
                        <table class="table mt-3 table-bordered">
                            <thead>
                                <tr>
                                    <th>Name</th>
                                    <th>Registration Number</th>
                                    <th colspan="2">Changed By</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody id="table-body">
                                <!-- Content loaded dynamically via AJAX -->
                            </tbody>
                        </table>
                    </div>

                    <!-- Loading spinner -->
                    <div id="loading" style="display:none;">
                        <i class="fas fa-spinner fa-spin"></i> Loading...
                    </div>

                    <!-- To indicate end of content -->
                    <div id="end-of-content" style="display:none;">No more records to load</div>
                </div>
            </div>
        </main>
    </div>
</div>








    <!-- User Details Modal -->
    <div class="modal fade" id="userModal" tabindex="-1" aria-labelledby="userModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header web-color text-white">
                    <h5 class="modal-title" id="userModalLabel">User Details</h5>
                    <button type="button" class="btn-danger btn fw-bold" data-bs-dismiss="modal" aria-label="Close">x</button>
                </div>
                <div class="modal-body" id="modalContent">
                    <!-- User details and change logs will be loaded here -->
                </div>
            </div>
        </div>
    </div>

    <script>
        $(document).ready(function() {
            $('#userModal').on('show.bs.modal', function (event) {
                var button = $(event.relatedTarget); // Button that triggered the modal
                var userId = button.data('user-id'); // Extract info from data-* attributes
                var modal = $(this);
                console.log(userId);

                // Load user details and change logs via AJAX
                $.ajax({
                    url: 'users/user_changes_all_db.php',
                    method: 'GET',
                    data: { user_id: userId },
                    success: function(data) {
                        modal.find('#modalContent').html(data);
                    },
                    error: function(xhr, status, error) {
                        modal.find('#modalContent').html('<p>Error loading details.</p>');
                    }
                });
            });
        });

$(document).ready(function () {
    var loading = false; // Flag to prevent multiple AJAX calls
    var page = 1; // Initial page number
    var searchField = ''; // Initialize searchField

    // Function to load more data
    function loadMoreData() {
        if (loading) return; // If already loading, do nothing

        loading = true;
        $('#loading').show(); // Show loading spinner

        $.ajax({
            url: 'users/user_changes_all_byField.php',
            method: 'POST',
            data: {
                searchField: searchField,
                page: page // Send current page number
            },
            success: function (data) {
                if (data.trim() === '') {
                    $('#end-of-content').show(); // Show end of content message
                } else {
                    $('#table-body').append(data); // Append new rows to the table body
                    page++; // Increment page number
                }
                $('#loading').hide(); // Hide loading spinner
                loading = false; // Reset loading flag
            },
            error: function (xhr, status, error) {
                console.error('AJAX Error: ' + error);
                $('#loading').hide(); // Hide loading spinner on error
                loading = false; // Reset loading flag
            }
        });
    }

    // Initial load of data when the page loads
    loadMoreData(); // Load the first page of data

    // Handle form submission
    $('#searchForm').submit(function (e) {
        e.preventDefault(); // Prevent the form from submitting normally

        // Update searchField value from the hidden input
        searchField = $('#searchField').val();
        console.log('Search Field Value:', searchField); // Debugging line

        $('#table-body').empty(); // Clear the table body
        $('#end-of-content').hide(); // Hide end of content message
        page = 1; // Reset page number
        loadMoreData(); // Load initial data
    });

    // Clear button functionality
    $('#clearSearch').on('click', function () {
        $('#searchFieldDisplay').val('');  // Clear the display field
        $('#searchField').val('');         // Clear the hidden field

        searchField = ''; // Clear search field value
        $('#table-body').empty(); // Clear the table body
        $('#end-of-content').hide(); // Hide end of content message
        page = 1; // Reset page number
        loadMoreData(); // Load initial data
    });

    // Infinite scroll
    $(window).on('scroll', function () {
        if ($(window).scrollTop() + $(window).height() > $(document).height() - 100) {
            loadMoreData(); // Load more data when near bottom
        }
    });

    // Set hidden field value based on display input change
    $('#searchFieldDisplay').on('input', function () {
        var selectedField = $(this).val();
        var originalField = $('#fieldNames option[value="' + selectedField + '"]').data('original');
        $('#searchField').val(originalField || '');
    });
});









</script>


    <?php include('../includes/footer.php') ?>
</body>
</html>
