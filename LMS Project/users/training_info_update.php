<?php 
session_start();
include_once("../includes/head.php");
include_once("../includes/authentication.php");

$success = "";
$error   = "";

// Handle completion submit
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['complete_units'])) {
    $user_tab_id = intval($_POST['user_tab_id']);
    $course_id   = intval($_POST['course_id']);
    $actor       = $_POST['actor'] ?: $_SESSION['user_tab_id'];
    $selected_units = isset($_POST['unit_ids']) ? $_POST['unit_ids'] : [];
    $remarks = mysqli_real_escape_string($conn, $_POST['remarks'] ?? '');
    $now = date("Y-m-d H:i:s");

    if ($user_tab_id && $course_id && !empty($selected_units)) {
        mysqli_begin_transaction($conn);
        try {
            // 🔹 STEP 1: Validate time tracking before anything
            $regRes = mysqli_query($conn, "SELECT created_at FROM users WHERE tab_id=$user_tab_id LIMIT 1");
            if ($regRes && mysqli_num_rows($regRes) > 0) {
                $regRow = mysqli_fetch_assoc($regRes);
                $registration_date = strtotime($regRow['created_at']);
                $now_ts = time();

                // Calculate time since registration
                $time_since_reg = $now_ts - $registration_date;

                // RULE 1: Must be registered at least 10 hours
                if ($time_since_reg < (10 * 3600)) {
                    throw new Exception("❌ Student registered less than 10 hours ago. Cannot update.");
                }

                // Random time between 9h and 15h in seconds
                $min = 9 * 3600;   // 32400 sec
                $max = 15 * 3600;  // 54000 sec

                // Adjust max so it does not exceed time since registration
                if ($max > $time_since_reg) $max = $time_since_reg;

                // Generate random time respecting min/max
                if ($max >= $min) {
                    $time_str = rand($min, $max);
                } else {
                    // If time since registration is less than min, just use total time since registration
                    $time_str = $time_since_reg;
                }

                // Insert/Update time_tracking
                $chk = mysqli_query($conn, "SELECT 1 FROM time_tracking WHERE user_tab_id=$user_tab_id AND course_id=$course_id");
                if (mysqli_num_rows($chk) == 0) {
                    mysqli_query($conn, "INSERT INTO time_tracking (user_tab_id, course_id, total_time_spent) 
                        VALUES ($user_tab_id, $course_id, '$time_str')");
                } else {
                    mysqli_query($conn, "UPDATE time_tracking SET total_time_spent='$time_str' 
                        WHERE user_tab_id=$user_tab_id AND course_id=$course_id");
                }
                mysqli_free_result($chk);
            } else {
                throw new Exception("❌ Student not found or missing registration date.");
            }

            // 🔹 STEP 2: Continue with lesson + unit completion
            foreach ($selected_units as $unit_id) {
                $unit_id = intval($unit_id);

                // Fetch lessons for this unit
                $lessons = [];
                $res = mysqli_query($conn, "SELECT lesson_id FROM lessons WHERE unit_id=$unit_id");
                while ($r = mysqli_fetch_assoc($res)) $lessons[] = $r['lesson_id'];
                mysqli_free_result($res);

                // Insert/update lesson_completion
                foreach ($lessons as $lesson_id) {
                    $lesson_id = intval($lesson_id);
                    $chk = mysqli_query($conn, "SELECT 1 FROM lesson_completion WHERE user_tab_id=$user_tab_id AND lesson_id=$lesson_id");
                    if (mysqli_num_rows($chk) == 0) {
                        mysqli_query($conn, "INSERT INTO lesson_completion 
                          (user_tab_id, lesson_id, unit_id, completion_status, created_at, completion_actor) 
                          VALUES ($user_tab_id, $lesson_id, $unit_id, 'completed', '$now', '$actor')");
                    } else {
                        mysqli_query($conn, "UPDATE lesson_completion 
                          SET completion_status='completed', completion_actor='$actor', created_at='$now' 
                          WHERE user_tab_id=$user_tab_id AND lesson_id=$lesson_id");
                    }
                    mysqli_free_result($chk);
                }

                // Mark unit complete
                $chk = mysqli_query($conn, "SELECT 1 FROM completed_units WHERE user_tab_id=$user_tab_id AND unit_id=$unit_id");
                if (mysqli_num_rows($chk) == 0) {
                    mysqli_query($conn, "INSERT INTO completed_units (user_tab_id, unit_id, completion_status, created_at) 
                        VALUES ($user_tab_id, $unit_id, 'completed', '$now')");
                } else {
                    mysqli_query($conn, "UPDATE completed_units SET completion_status='completed', created_at='$now' 
                        WHERE user_tab_id=$user_tab_id AND unit_id=$unit_id");
                }
                mysqli_free_result($chk);
            }

            // 🔹 STEP 3: If all units complete → mark course complete
            $all_units = [];
            $res = mysqli_query($conn, "SELECT unit_id FROM units WHERE course_id=$course_id");
            while ($r = mysqli_fetch_assoc($res)) $all_units[] = $r['unit_id'];
            mysqli_free_result($res);

            $completed_count = 0;
            foreach ($all_units as $u) {
                $u = intval($u);
                $res = mysqli_query($conn, "SELECT 1 FROM completed_units 
                           WHERE user_tab_id=$user_tab_id AND unit_id=$u AND completion_status='completed'");
                if (mysqli_num_rows($res) > 0) $completed_count++;
                mysqli_free_result($res);
            }

            if ($completed_count == count($all_units) && count($all_units) > 0) {
                // Mark course complete
                $chk = mysqli_query($conn, "SELECT 1 FROM completed_courses WHERE user_tab_id=$user_tab_id AND course_id=$course_id");
                if (mysqli_num_rows($chk) == 0) {
                   mysqli_query($conn, "INSERT INTO completed_courses (user_tab_id, course_id, status, remarks, created_at) 
    VALUES ($user_tab_id, $course_id, 'completed', '$remarks', '$now')");

                } else {
                   mysqli_query($conn, "UPDATE completed_courses 
    SET status='completed', remarks='$remarks', created_at='$now' 
    WHERE user_tab_id=$user_tab_id AND course_id=$course_id");

                }
                mysqli_free_result($chk);
            }

            mysqli_commit($conn);
            $success = "✅ Training Info Updated";
        } catch (Exception $e) {
            mysqli_rollback($conn);
            $error = "Error: " . $e->getMessage();
        }
    } else {
        $error = "Please select student, course, and at least one unit.";
    }
}
?>



<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Manual Completion</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body class="bg-light">
<?php include_once("../includes/navbar.php"); ?>
<div style="margin-top:100px;" class="container-fluid" id="wrapper">
  <div class="row p-3">
    <?php include_once("../includes/admin_panel_sidebar.php"); ?>
    <main class="col-md-9 ms-sm-auto col-lg-9 px-md-3 container-fluid" id="content_wrapper">
      <div class="card shadow-sm">
           <div class="card-head fs-4 text-white web-color p-3 text-center">Training Info Update</div>
        <div class="card-body">
          <?php if ($error): ?><div class="alert alert-danger"><?= $error ?></div><?php endif; ?>
          <?php if ($success): ?><div class="alert alert-success"><?= $success ?></div><?php endif; ?>

          <form method="post">
            <div class="mb-3">
              <label class="form-label">Student (Reg No / LP No / Name)</label>
              <div class="input-group">
                <input type="text" id="studentSearch" class="form-control" placeholder="Enter student details" required>
                <button type="button" id="searchBtn" class="btn btn-secondary">Search</button>
              </div>
              <input type="hidden" name="user_tab_id" id="user_tab_id">
            </div>

            <!-- Student Info Table -->
            <div id="studentInfo" class="card mt-3 d-none">
              <div class="card-body">
                <h5 class="card-title">Student Details</h5>
                <table class="table table-bordered text-center">
                  <thead class="table-light">
                      <th>Reg. No</th>
                      <th>LP No</th>
                      <th>Name</th>
                    
                      <th>Mobile</th>
                  </thead>
                  <tbody>
                    <tr>
                      <td id="infoReg"></td>
                      <td id="infoLP"></td>
                      <td id="infoName"></td>
                    
                      <td id="infoMobile"></td>
                    </tr>
                  </tbody>
                </table>
              </div>
            </div>

            <div class="mb-3 mt-3">
              <label class="form-label">Enrolled Courses</label>
              <select name="course_id" id="courseSelect" class="form-select" required>
                <option value="">-- Select Course --</option>
              </select>
            </div>
<div class="mb-3">
  <label class="form-label">Remarks</label>
  <textarea name="remarks" id="remarks" class="form-control" rows="3" placeholder="Enter remarks (optional)"></textarea>
</div>

            <div id="unitList" class="mb-3"></div>

            <button type="submit" name="complete_units" class="btn btn-primary">Update Completion</button>
          </form>
        </div>
      </div>
    </main>
  </div>
</div>

<script>
function searchStudent() {
  var keyword = $("#studentSearch").val().trim();
  if (!keyword) {
    alert("Please enter student Reg No / LP No / Name");
    return;
  }

  $.get("users/student_lookup_ajax.php", {q: keyword}, function(data) {
    try {
      let res = JSON.parse(data);
      if (res.status === "ok") {
        $("#user_tab_id").val(res.user_tab_id);

        // Show student info
        $("#infoReg").text(res.registration_number);
        $("#infoLP").text(res.learning_permit);
        $("#infoName").text(res.name);
        $("#infoEmail").text(res.email);
        $("#infoMobile").text(res.mob_num);
        $("#studentInfo").removeClass("d-none");

        // Reset courses + units
        $("#courseSelect").html("<option value=''>-- Select Course --</option>");
        $("#unitList").html("");

        // Load enrolled courses
        $.get("users/enrolled_courses_ajax.php", {user_tab_id: res.user_tab_id}, function(courses) {
          $("#courseSelect").html(courses);
        });

      } else {
        alert("❌ Student not found!");
        $("#user_tab_id").val("");
        $("#studentInfo").addClass("d-none");
        $("#courseSelect").html("<option value=''>-- Select Course --</option>");
        $("#unitList").html("");
      }
    } catch (e) {
      alert("Error reading response");
    }
  });
}

$("#searchBtn").on("click", searchStudent);

// load units when course selected
$("#courseSelect").on("change", function() {
  var cid = $(this).val();
  if (!cid) { $("#unitList").html(""); return; }
  $.get("users/units_ajax.php", {course_id: cid}, function(data) {
    $("#unitList").html(data);
  });
});
</script>
</body>
</html>
