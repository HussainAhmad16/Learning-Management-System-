<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();

include_once("../includes/head.php");
include_once("../includes/authentication.php");
?>
<link rel="stylesheet" href="assets/css/update_user.css">
</head>
<body>
<?php
$_SESSION['back_to'] = 'js_back';
$userId = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($userId <= 0) { die('Invalid user ID'); }

// --- Fetch user details including profile photo path (prepared) ---
$query = "
    SELECT u.*, p.pic_name AS profile_photo, course_category_erp.category
    FROM users u
    LEFT JOIN profile_photos p ON u.tab_id = p.user_tab_id
    LEFT JOIN course_category_erp ON u.registration_number = course_category_erp.registration_number
    WHERE u.tab_id = ?
";
if (!$stmt = mysqli_prepare($conn, $query)) { die('Prepare failed: '.mysqli_error($conn)); }
mysqli_stmt_bind_param($stmt, 'i', $userId);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$user = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

if (!$user) { die('User not found'); }

// --- Handle POST (update) ---
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Re-fetch existing user for comparison (prepared)
    $existingUserQuery = "SELECT * FROM users WHERE tab_id = ?";
    $stmt = mysqli_prepare($conn, $existingUserQuery);
    mysqli_stmt_bind_param($stmt, 'i', $userId);
    mysqli_stmt_execute($stmt);
    $existingUserRes = mysqli_stmt_get_result($stmt);
    $existingUser = mysqli_fetch_assoc($existingUserRes) ?: [];
    mysqli_stmt_close($stmt);

    $fieldsToUpdate = [
        'name', 'role', 'email', 'learning_permit', 'mob_num', 'registration_number', 'language'
    ];

    $updateStatements = [];
    $changeLogQueries = [];

    foreach ($fieldsToUpdate as $field) {
        if (isset($_POST[$field])) {
            $new = mysqli_real_escape_string($conn, $_POST[$field]);
            $old = isset($existingUser[$field]) ? $existingUser[$field] : '';
            if ($new !== $old) {
                $updateStatements[] = "$field = '$new'";
                $changeLogQueries[] = "INSERT INTO user_change_logs (user_tab_id, changed_by, field_name, old_value, new_value, change_date)
                                       VALUES ($userId, ".intval($_SESSION['user_tab_id'] ?? 0).", '".mysqli_real_escape_string($conn,$field)."', '".mysqli_real_escape_string($conn,$old)."', '$new', NOW())";
            }
        }
    }

   if (!empty($updateStatements)) {
    $updateQuery = "UPDATE users SET ".implode(', ', $updateStatements)." WHERE tab_id = ?";
    
    mysqli_begin_transaction($conn);
    $ok = true;

    // --- Execute the main update ---
    $stmt = mysqli_prepare($conn, $updateQuery);
    mysqli_stmt_bind_param($stmt, 'i', $userId);
    if (!mysqli_stmt_execute($stmt)) { $ok = false; }
    mysqli_stmt_close($stmt);

    // --- Execute the change log queries ---
    if ($ok) {
        foreach ($changeLogQueries as $logQuery) {
            if (!mysqli_query($conn, $logQuery)) { $ok = false; break; }
        }
    }

    // --- Discard lessons/courses/units if reset requested and language changed ---
    if ($ok && isset($_POST['reset_lessons']) && $_POST['reset_lessons'] == "1" && $_POST['language'] !== $existingUser['language']) {
        $tablesToDelete = ['lesson_completion', 'completed_courses', 'completed_units'];
        foreach ($tablesToDelete as $table) {
            $delStmt = mysqli_prepare($conn, "DELETE FROM $table WHERE user_tab_id = ?");
            mysqli_stmt_bind_param($delStmt, 'i', $userId);
            mysqli_stmt_execute($delStmt);
            mysqli_stmt_close($delStmt);
        }

        // Log the reset
        $logResetStmt = mysqli_prepare($conn, "
            INSERT INTO user_change_logs (user_tab_id, changed_by, field_name, old_value, new_value, change_date)
            VALUES (?, ?, ?, ?, ?, NOW())
        ");
        $field = 'language_reset_progress';
        $oldValue = 'All lessons, courses & units discarded';
        $newValue = 'User changed language';
        mysqli_stmt_bind_param($logResetStmt, 'iisss', $userId, $_SESSION['user_tab_id'], $field, $oldValue, $newValue);
        mysqli_stmt_execute($logResetStmt);
        mysqli_stmt_close($logResetStmt);
    }

    // --- Commit or rollback ---
    if ($ok) {
        mysqli_commit($conn);
        echo '<script>
            Swal.fire({
                icon: "success",
                title: "Update Successful",
                text: "User information has been updated.",
                showConfirmButton: false,
                timer: 1000
            }).then(() => { window.history.go(-1); });
        </script>';
    } else {
        mysqli_rollback($conn);
        $err = addslashes(mysqli_error($conn));
        echo '<script>
            Swal.fire({
                icon: "error",
                title: "Update Failed",
                text: "An error occurred while updating user information: '.$err.'",
                confirmButtonColor: "#d33",
                confirmButtonText: "OK"
            });
        </script>';
    }
}

}
?>

<?php include_once("../includes/navbar.php"); ?>

<div class="container resp-margin-top">
  <div class="main-body">
    <div class="row gutters-sm">
      <div class="col-md-4 mb-3">
        <div class="card">
          <div class="card-body">
            <div class="d-flex flex-column align-items-center text-center">
              <div class="d-flex container-fluid">
                <?php if (hasPermission('User Change Logs', $_SESSION['permissions'])) {?>
                  <a href="users/user_changes?id=<?php echo $userId; ?>" class="btn-sm btn text-dark fw-bold text-decoration-underline text-right ms-auto">Changes Made</a>
                <?php }?>
              </div>
              <img class="rounded-circle border border-3 img-fluid me-1" style="width: 150px; object-fit: cover;" alt="Profile Photo" src="<?php echo !empty($user['profile_photo']) ? 'assets/profile_photos/' . $user['profile_photo'] : 'https://bootdey.com/img/Content/avatar/avatar7.png'; ?>">
              <div class="mt-3">
                <h4><?php echo htmlspecialchars($user['name']); ?></h4>
                <p class="text-secondary mb-1" style="text-transform: uppercase;"><?php echo htmlspecialchars($user['role']); ?></p>
                <p class="text-font-size-sm"><?php echo htmlspecialchars($user['email']); ?></p>
                <button class="btn btn-outline-primary">Message</button>
              </div>
            </div>
          </div>
        </div>

        <?php if (hasPermission('Change Category', $_SESSION['permissions'])) {?>
          <button id="changeCategoryButton" user-reg-number="<?php echo htmlspecialchars($user['registration_number']); ?>" class=" my-2 btn w-100 btn-primary">Change Category</button>
        <?php } ?>

        <?php
          $paymentStatus = 0;
          $q = "SELECT payment_status FROM special_training_payments WHERE user_tab_id = ?";
          $stmt = $conn->prepare($q);
          $stmt->bind_param('i', $userId);
          $stmt->execute();
          $res = $stmt->get_result();
          if ($row = $res->fetch_assoc()) { $paymentStatus = (int)$row['payment_status']; }
          $stmt->close();
        ?>
        <div class="card">
          <?php if($role === "super-admin"){ ?>
          <div style="background-color: #4477CE;" class="card-header text-white fs-4">Special Training Payment</div>
          <div class="card-body">
            <p class="text-muted">Payment status for special training.</p>
            <div class="form-check form-switch">
              <input class="form-check-input" type="checkbox" id="togglePayment" role="switch" <?php echo ($paymentStatus === 1) ? 'checked disabled' : ''; ?>>
              <label class="form-check-label" for="togglePayment">
                <i id="toggleIcon" class="bx <?php echo ($paymentStatus === 1) ? 'bx-toggle-right' : 'bx-toggle-left'; ?>"></i>
                <span id="toggleText"><?php echo ($paymentStatus === 1) ? 'Paid' : 'Unpaid'; ?></span>
              </label>
            </div>
          </div>
          <?php } ?>
        </div>
      </div>

      <div class="col-md-8">
        <div class="card mb-3">
          <div style="background-color: #4477CE;" class="">
            <p class="py-2 text-center text-white fs-4">User Profile</p>
          </div>
          <form action="" method="POST" id="updateForm">
            <input type="hidden" name="user_id" value="<?php echo $userId; ?>">
            <div class="card-body">

              <div class="row">
                <div class="col-sm-3"><h6 class="mb-0 text-secondary fw-bold mt-2">Name</h6></div>
                <div class="col-sm-9">
                  <?php $hasPermission = hasPermission('Change Name', $_SESSION['permissions']); ?>
                  <input type="text" class="form-control <?php echo !$hasPermission ? 'muted' : ''; ?>" name="name" value="<?php echo htmlspecialchars($user['name']); ?>" <?php echo !$hasPermission ? 'disabled' : ''; ?>>
                </div>
              </div>
              <hr>

              <div class="row">
                <div class="col-sm-3"><h6 class="mb-0 text-secondary fw-bold mt-2">Email</h6></div>
                <div class="col-sm-9">
                  <?php $hasPermission = hasPermission('Change Email', $_SESSION['permissions']); ?>
                  <input type="email" class="form-control <?php echo !$hasPermission ? 'muted' : ''; ?>" name="email" value="<?php echo htmlspecialchars($user['email']); ?>" <?php echo !$hasPermission ? 'readonly' : ''; ?>>
                </div>
              </div>
              <hr>

              <div class="row">
                <div class="col-sm-3"><h6 class="mb-0 text-secondary fw-bold mt-2">Mobile Number</h6></div>
                <div class="col-sm-9">
                  <?php $hasPermission = hasPermission('Change Mobile Number', $_SESSION['permissions']); ?>
                  <input type="text" class="form-control <?php echo !$hasPermission ? 'muted' : ''; ?>" name="mob_num" value="<?php echo htmlspecialchars($user['mob_num']); ?>" <?php echo !$hasPermission ? 'readonly' : ''; ?>>
                </div>
              </div>
              <hr>

              <div class="row">
                <div class="col-sm-3"><h6 class="mb-0 text-secondary fw-bold mt-2">Learning Permit</h6></div>
                <div class="col-sm-9">
                  <?php
                    $learningPermitValue = htmlspecialchars($user['learning_permit']);
                    $hasPermission = hasPermission('Change Learning Permit', $_SESSION['permissions']);
                    $readonlyAttribute = $hasPermission ? '' : 'readonly';
                    $classAttribute = $hasPermission ? '' : 'muted';
                    echo "<input type='text' class='form-control $classAttribute' name='learning_permit' value='$learningPermitValue' $readonlyAttribute>";
                  ?>
                </div>
              </div>
              <hr>

              <div class="row">
                <div class="col-sm-3"><h6 class="mb-0 text-secondary fw-bold mt-2">Registration Number</h6></div>
                <div class="col-sm-9">
                  <?php
                    $registrationNumberValue = htmlspecialchars($user['registration_number']);
                    $hasPermission = hasPermission('Change Registration Number', $_SESSION['permissions']);
                    $readonlyAttribute = $hasPermission ? '' : 'readonly';
                    $classAttribute = $hasPermission ? '' : 'muted';
                    echo "<input value='$registrationNumberValue' name='registration_number' class='form-control m-0 $classAttribute' $readonlyAttribute>";
                  ?>
                </div>
              </div>
              <hr>

              <div class="row">
                <div class="col-sm-3"><h6 class="mb-0 text-secondary fw-bold mt-2">Language</h6></div>
                <div class="col-sm-9">
                  <?php
                    $hasPermission = hasPermission('Change Language', $_SESSION['permissions']);
                    $disabledAttribute = $hasPermission ? '' : 'disabled';
                    $classAttribute = $hasPermission ? '' : 'muted';
                    echo '<select class="form-control ' . $classAttribute . '" id="language" name="language" ' . $disabledAttribute . '>';
                  ?>
                    <option value="english" <?php if ($user['language'] === 'english') echo 'selected'; ?>>English</option>
                    <option value="urdu" <?php if ($user['language'] === 'urdu') echo 'selected'; ?>>Urdu</option>
                    <option value="arabic" <?php if ($user['language'] === 'arabic') echo 'selected'; ?>>Arabic</option>
                  <?php echo '</select>'; ?>
                </div>
              </div>
              <hr>

         
                                         <?php
if ($role === 'super-admin') {
    // Super Admin can change roles for all
    ?>
    <div class="row">
        <div class="col-sm-3">
            <h6 class="mb-0 text-secondary fw-bold mt-2">Role</h6>
        </div>
        <div class="col-sm-9">
            <select class="form-control" id="role" name="role">
                <option value="learner" <?php if ($user['role'] === 'learner') echo 'selected'; ?>>Learner</option>
                <option value="admin" <?php if ($user['role'] === 'admin') echo 'selected'; ?>>Admin</option>
                <option value="co-admin" <?php if ($user['role'] === 'co-admin') echo 'selected'; ?>>Co-Admin</option>
                <option value="enroller" <?php if ($user['role'] === 'enroller') echo 'selected'; ?>>Enroller</option>
                <option value="receptionist" <?php if ($user['role'] === 'receptionist') echo 'selected'; ?>>Receptionist</option>
            </select>
        </div>
    </div>
    <?php
} elseif ($role === 'admin' || ($role === 'co-admin' && $user['role'] !== 'admin' && $user['role'] !== 'co-admin')) {
    // Admin can change roles for all except Super Admin
    // Co-Admin can change roles for all except Super Admin, Admin, and other Co-Admin
    if ($user['tab_id'] !== '1') {
        ?>
        <div class="row">
            <div class="col-sm-3">
                <h6 class="mb-0 text-secondary fw-bold mt-2">Role</h6>
            </div>
            <div class="col-sm-9">
                <select class="form-control" id="role" name="role">
                    <option value="learner" <?php if ($user['role'] === 'learner') echo 'selected'; ?>>Learner</option>
                    <option value="enroller" <?php if ($user['role'] === 'enroller') echo 'selected'; ?>>Enroller</option>
                    <option value="receptionist" <?php if ($user['role'] === 'receptionist') echo 'selected'; ?>>Receptionist</option>
                </select>
            </div>
        </div>
        <?php
    }
} else {
    // Other roles (learner, enroller, etc.) cannot change roles
    ?>
    <div class="row">
        <div class="col-sm-3">
            <h6 class="mb-0 text-secondary fw-bold mt-2">Role</h6>
        </div>
        <div class="col-sm-9">
            <input style="text-transform: uppercase;" type="text" class="form-control muted" name="role" value="<?php echo $user['role']; ?>" readonly>
        </div>
    </div>
    <?php
}
?>
              <hr>

              <div class="row">
                <div class="col-sm-3"><h6 class="mb-0 text-secondary fw-bold mt-2">Registration Date</h6></div>
                <div class="col-sm-9">
                  <?php
                    $registrationDate = $user['created_at'];
                    $formattedDate = date('F j, Y', strtotime($registrationDate));
                    $hasPermission = hasPermission('Change Registration Date', $_SESSION['permissions']);
                    $readonlyAttribute = $hasPermission ? '' : 'readonly';
                    $classAttribute = $hasPermission ? '' : 'muted';
                    echo "<input type='text' class='form-control $classAttribute' name='created_at' value='".htmlspecialchars($formattedDate)."' $readonlyAttribute>";
                  ?>
                </div>
              </div>
              <hr>

              <div class="row ">
                <div class="col-sm-3"><h6 class="mb-0 text-secondary fw-bold mt-2">Category</h6></div>
                <div class="col-sm-9 d-flex">
                  <input type="text" class="form-control muted" name="category" value="<?php echo htmlspecialchars($user['category']); ?>" readonly>
                </div>
              </div>
              <hr>

              <button class="web-button form-control text-center text-white" name="update" type="submit">Update</button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>

<script src="assets/js/update_user.js"></script>
<script>
// Prevent weird back/forward cache issues
window.addEventListener('beforeunload', function () { history.pushState(null, null, document.URL); });

$(document).ready(function () {
  // ===== Special Training toggle =====
  let paymentStatus = <?php echo (int)$paymentStatus; ?>;
  const userId = "<?php echo $userId; ?>";

  $("#togglePayment").change(function () {
    if (paymentStatus === 1) return; // lock if already paid

    const action = this.checked ? "paid" : "unpaid";
    const paymentDate = new Date().toISOString().slice(0, 19).replace("T", " ");

    Swal.fire({
      text: `Are you sure you want to mark the payment as ${action}? Please note, once marked as Paid, the status will be locked and cannot be changed.`,
      icon: "warning",
      showCancelButton: true,
      confirmButtonText: "Yes",
      cancelButtonText: "No",
      confirmButtonColor: action === "paid" ? "#28a745" : "#d33",
      cancelButtonColor: "#6c757d",
    }).then((result) => {
      if (result.isConfirmed) {
        $.ajax({
          url: "users/update_payment_status.php",
          type: "POST",
          data: { user_tab_id: userId, action: action, payment_date: paymentDate },
          dataType: "json",
          success: function (response) {
            if (response.status === "success") {
              paymentStatus = 1; // lock after paid
              $("#togglePayment").prop("disabled", true);
              updateUI(paymentStatus);
              Swal.fire({ title: "Success!", text: response.message, icon: "success", confirmButtonColor: "#3085d6" });
            } else {
              Swal.fire({ title: "Error!", text: response.message, icon: "error", confirmButtonColor: "#d33" });
            }
          },
          error: function () {
            Swal.fire({ title: "Oops!", text: "An error occurred. Please try again.", icon: "error", confirmButtonColor: "#d33" });
          }
        });
      } else {
        $("#togglePayment").prop("checked", paymentStatus === 1);
      }
    });
  });

  function updateUI(status) {
    $("#toggleIcon").attr("class", status === 1 ? "bx bx-toggle-right" : "bx bx-toggle-left");
    $("#toggleText").text(status === 1 ? "Paid" : "Unpaid");
  }

  // ===== Category modal =====
  const modal = $('#categoryModal');
  const btn = $('#changeCategoryButton');
  const saveButton = $('#saveCategoryButton');
  const categoryList = $('#categoryList');
  const categoryInput = $('input[name="category"]');
  const categories = ["Automatic - Light", "Manual - Light", "Heavy Bus", "Heavy Truck", "Fork Lift", "Motor Cycle", "Heavy Forklift"];

  btn.on('click', function() {
    const registrationNumber = $(this).attr('user-reg-number');
    $.ajax({
      url: `users/change_category?registration_number=${registrationNumber}`,
      method: 'GET',
      dataType: 'json',
      success: function(data) {
        categoryList.empty();
        if (data.status === 'error') {
          Swal.fire({ icon: 'error', title: 'Error', text: data.message || 'An unexpected error occurred.' });
          return;
        }
        if (data.status === 'no_record') {
          Swal.fire({
            icon: 'warning',
            title: 'No Category Found',
            text: data.message || 'Would you like to add a category for this user?',
            showCancelButton: true,
            confirmButtonText: 'Yes, Add Category',
            cancelButtonText: 'Cancel'
          }).then((result) => {
            if (result.isConfirmed) {
              categories.forEach(category => {
                const li = $(`<li class="list-group-item">${category}</li>`);
                li.on('click', function() {
                  $('.list-group-item').removeClass('active');
                  $(this).addClass('active');
                  saveButton.show();
                });
                categoryList.append(li);
              });
              modal.modal('show');
            }
          });
          return;
        }
        categories.forEach(category => {
          const li = $(`<li class="list-group-item">${category}</li>`);
          if (data.category === category) {
            li.addClass('active');
            li.prepend('<strong>Enrolled In: </strong>');
          }
          li.on('click', function() {
            $('.list-group-item').removeClass('active');
            $(this).addClass('active');
            saveButton.show();
          });
          categoryList.append(li);
        });
        modal.modal('show');
      },
      error: function(jqXHR) {
        const errorMessage = (jqXHR.responseJSON && jqXHR.responseJSON.message) ? jqXHR.responseJSON.message : 'An unexpected error occurred.';
        Swal.fire({ icon: 'error', title: 'Error', text: errorMessage });
      }
    });
  });

  saveButton.on('click', function() {
    const selectedCategory = $('.list-group-item.active').text();
    const registrationNumber = btn.attr('user-reg-number');
    if (selectedCategory && registrationNumber) {
      $.ajax({
        url: 'users/change_category',
        method: 'POST',
        contentType: 'application/json',
        data: JSON.stringify({ registration_number: registrationNumber, new_category: selectedCategory }),
        success: function(data) {
          if (data.status === "success") {
            categoryInput.val(selectedCategory);
            Swal.fire({
              icon: 'success',
              title: 'Category Updated',
              text: `Category successfully changed to: ${selectedCategory}`,
              confirmButtonText: 'OK'
            }).then(() => { modal.modal('hide'); });
          } else {
            Swal.fire({ icon: 'error', title: 'Error', text: data.message || 'An unexpected error occurred.' });
          }
        },
        error: function(xhr) {
          const errorMessage = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'An unexpected error occurred.';
          Swal.fire({ icon: 'error', title: 'Failed to Update', text: errorMessage });
        }
      });
    } else {
      Swal.fire({ icon: 'warning', title: 'Warning', text: 'Please select a category before saving.' });
    }
  });
});
</script>
<script>
$(document).ready(function () {
    const originalLanguage = "<?php echo $user['language']; ?>"; // Current language

    $("#updateForm").on("submit", function (e) {
        const newLanguage = $("#language").val();

        // Only trigger confirmation if language has changed
        if (originalLanguage !== newLanguage) {
            e.preventDefault(); // Stop form submit

            Swal.fire({
                title: "Are you sure?",
                text: "Changing the language will discard all progress. If you still want to discard it, type 'Discard' below.",
                icon: "warning",
                input: "text",
                inputPlaceholder: "Type Discard here...",
                showCancelButton: true,
                confirmButtonText: "OK",
                cancelButtonText: "Cancel",
                preConfirm: (inputValue) => {
                    if (inputValue !== "Discard") {
                        Swal.showValidationMessage("You must type 'Discard' to continue.");
                        return false;
                    }
                    return true;
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    // Add hidden input to tell PHP to reset lessons
                    $("<input>").attr({
                        type: "hidden",
                        name: "reset_lessons",
                        value: "1"
                    }).appendTo("#updateForm");

                    // Resubmit form
                    $("#updateForm")[0].submit();
                }
            });
        }
    });
});
</script>

<!-- Category Modal -->
<div class="modal fade" id="categoryModal" tabindex="-1" aria-labelledby="categoryModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="categoryModalLabel">Select a Category</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <ul id="categoryList" class="list-group"></ul>
      </div>
      <div class="modal-footer">
        <button id="saveCategoryButton" class="btn btn-success" style="display: none;">Save</button>
      </div>
    </div>
  </div>
</div>

</body>