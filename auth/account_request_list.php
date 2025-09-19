<?php
// Uncomment for debugging
// error_reporting(E_ALL);
// ini_set('display_errors', 1);

session_start();
include_once("../includes/head.php");
include_once("../includes/authentication.php");
$_SESSION['back_to']='admin_home.php';
if ($role === 'learner') {
    header('Location: no_access');
    exit;
}

// Establish database connection
require_once('../includes/config.php');

// Get the current date and time
$now = new DateTime();
$oneDayAgo = $now->sub(new DateInterval('P1D'))->format('Y-m-d H:i:s');

// Fetch account requests from the database
$query = "SELECT id, employee_id, full_name, mobile_number, email, request_date, status,
                 CASE 
                     WHEN status = 'pending' AND request_date >= ? THEN 'New'
                     ELSE 'Old'
                 END AS request_type
          FROM employee_access_requests 
          ORDER BY 
            CASE 
              WHEN status = 'pending' THEN 1 
              ELSE 2 
            END, 
            request_date DESC";

// Prepare and execute the query with the parameter for one day ago
$stmt = $conn->prepare($query);
$stmt->bind_param('s', $oneDayAgo);
$stmt->execute();
$result = $stmt->get_result();

if (!$result) {
    die("Query failed: " . $conn->error);
}
?>

<style>
    .table-wrapper {
        position: relative;
    }

    .status-container {
        position: relative;
        padding: 10px;
    }

    .status-container.new::before {
        content: 'New';
        position: absolute;
        top: 10px;
        right: 13px;
        background-color: #f44336; /* Red color */
        color: white;
        padding: 2px 5px;
        border-radius: 3px;
        font-size: 0.65rem;
    }
    table{
        font-size:13px !important;
        font-weight:bold;
        color:lightgrey !important;
    }
    table td{
        color:grey !important;
    }
</style>

<body>
    <?php include("../includes/navbar.php"); ?>
    <div class="container-fluid resp-margin-top" id="wrapper">
        <div class="row p-3">
            <?php include_once("../includes/admin_panel_sidebar.php"); ?>
            <main class="col-md-9 ms-sm-auto col-lg-9 px-md-3 container-fluid" id="content_wrapper">
                <div class="card">
                    <div class="card-head web-color text-white text-center p-3">
                        <h2>Account Requests</h2>
                    </div>
                    <div class="card-body">
                        <div class="table-wrapper">
                            <table class="table table-striped table-bordered">
                                <thead>
                                    <tr>
                                        <th colspan="2">Request Number:</th>
                                        <th>Employee ID</th>
                                        <th>Full Name</th>
                                        <th>Mobile Number</th>
                                        <th>Email</th>
                                        <th>Request Date</th>
                                        <th>Status</th>
                                        <th colspan="2">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php while ($row = $result->fetch_assoc()): ?>
                                        <tr id="request-<?php echo htmlspecialchars($row['id']); ?>">
                                            <td class="status-container <?php echo htmlspecialchars($row['request_type']) === 'New' ? 'new' : ''; ?>"></td>
                                            <td><?php echo htmlspecialchars($row['id']); ?></td>
                                            <td><?php echo htmlspecialchars($row['employee_id']); ?></td>
                                            <td><?php echo htmlspecialchars($row['full_name']); ?></td>
                                            <td><?php echo htmlspecialchars($row['mobile_number']); ?></td>
                                            <td><?php echo htmlspecialchars($row['email']); ?></td>
                                            <td><?php echo htmlspecialchars($row['request_date']); ?></td>
                                            <td class="status">
                                                <?php
                                                $status = htmlspecialchars($row['status']);
                                                if ($status === 'created') {
                                                    echo '<i class="fas fa-check-circle text-success"></i> Created';
                                                } elseif ($status === 'hold') {
                                                    echo '<i class="fas fa-pause-circle text-warning"></i> Hold';
                                                } elseif ($status === 'rejected') {
                                                    echo '<i class="fas fa-times-circle text-danger"></i> Rejected';
                                                } else {
                                                    echo '<i class="fas fa-hourglass-half text-secondary"></i> Pending';
                                                }
                                                ?>
                                            </td>
                                            <td>
    <button class="btn fw-bold btn-sm" data-bs-toggle="modal" data-bs-target="#statusModal" data-id="<?php echo htmlspecialchars($row['id']); ?>">
        <i class="fas fa-pencil-alt"></i>
    </button>
</td>

                                            <td>
                                                <a href="auth/add_user.php?employee_id=<?php echo urlencode($row['employee_id']); ?>&full_name=<?php echo urlencode($row['full_name']); ?>&mobile_number=<?php echo urlencode($row['mobile_number']); ?>&email=<?php echo urlencode($row['email']); ?>" class="btn btn-primary btn-sm">Add</a>
                                            </td>
                                        </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <!-- Status Update Modal -->
    <div class="modal fade" id="statusModal" tabindex="-1" aria-labelledby="statusModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="statusModalLabel">Update Status</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="statusForm">
                        <input type="hidden" id="requestId" name="request_id">
                        <div class="mb-3">
                            <label for="statusSelect" class="form-label">Status</label>
                            <select class="form-select" id="statusSelect" name="status" required>
                                <option value="created">Resolve</option>
                                <option value="hold">Hold Request</option>
                                <option value="rejected">Reject Request</option>
                            </select>
                        </div>
                        <button type="submit" class="btn btn-primary">Save changes</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- jQuery -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>

    <script>
        $(document).ready(function() {
            // When the modal is shown, set the request ID in the form
            $('#statusModal').on('show.bs.modal', function(event) {
                var button = $(event.relatedTarget); // Button that triggered the modal
                var requestId = button.data('id'); // Extract info from data-* attributes
                var modal = $(this);
                modal.find('#requestId').val(requestId);
            });

            // Handle form submission
            $('#statusForm').on('submit', function(event) {
                event.preventDefault(); // Prevent the form from submitting normally

                $.ajax({
                    url: 'auth/update_status.php', // Path to your PHP script
                    type: 'POST',
                    data: $(this).serialize(),
                    success: function(response) {
                        var result = JSON.parse(response);
                        if (result.status === 'success') {
                            Swal.fire({
                                icon: 'success',
                                title: 'Status Updated',
                                text: result.message,
                                showConfirmButton: false,
                                timer: 1000,
                                timerProgressBar: true
                            }).then(function() {
                                // Update the status in the table row with the appropriate text and icon
                                var requestId = $('#requestId').val();
                                var newStatus = $('#statusSelect').val();
                                var statusHtml = '';

                                if (newStatus === 'created') {
                                    statusHtml = '<i class="fas fa-check-circle text-success"></i> Created';
                                } else if (newStatus === 'hold') {
                                    statusHtml = '<i class="fas fa-pause-circle text-warning"></i> Hold';
                                } else if (newStatus === 'rejected') {
                                    statusHtml = '<i class="fas fa-times-circle text-danger"></i> Rejected';
                                } else {
                                    statusHtml = '<i class="fas fa-hourglass-half text-secondary"></i> Pending';
                                }

                                // Check if the status was "New" and needs to be removed
                                if ($('#request-' + requestId + ' .status-container').hasClass('new')) {
                                    $('#request-' + requestId + ' .status-container').removeClass('new');
                                }

                                // Update the row
                                $('#request-' + requestId + ' .status').html(statusHtml);
                                $('#statusModal').modal('hide');
                            });
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Update Failed',
                                text: result.message,
                            });
                        }
                    },
                    error: function() {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: 'An error occurred while updating the status.',
                        });
                    }
                });
            });
        });
    </script>
</body>
</html>
<?php $conn->close(); ?>
