<?php
session_start();
include_once("../includes/head.php");
include_once("../includes/authentication.php");

?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Student Completion Report</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body class="bg-light">
<?php include_once("../includes/navbar.php"); ?>
<div class="container-fluid" style="margin-top:100px;">
  <div class="row p-3">
    <?php include_once("../includes/admin_panel_sidebar.php"); ?>
    <main class="col-md-9 ms-sm-auto col-lg-9 px-md-3 container-fluid">
      <div class="card shadow-sm">
          <div class="card-head fs-4 text-white web-color p-3 text-center">Training Info Logs</div>
        <div class="card-body">
          
          <div class="mb-3">
            <label class="form-label">Student (Reg No / LP No / Name)</label>
            <div class="input-group">
              <input type="text" id="studentSearch" class="form-control" placeholder="Enter student details">
              <button type="button" id="searchBtn" class="btn btn-secondary">Search</button>
            </div>
            <input type="hidden" id="user_tab_id">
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

          <!-- Completed Courses & Units -->
          <div id="completionReport" class="card mt-3 d-none">
            <div class="card-body">
              <h5 class="card-title">Completed Courses & Units</h5>
              <table class="table table-bordered table-striped text-center">
                <thead class="table-light">
                  <th>Course Name</th>
                  <th>Unit Name</th>
                  <th>Actor</th>
                  <th>Completed At</th>
                </thead>
                <tbody id="reportBody"></tbody>
              </table>

              <!-- 🔹 Remarks Section -->
              <div id="remarksSection" class="mt-3 d-none">
                <h6>Remarks</h6>
                <p id="remarksText" class="text-muted"></p>
              </div>

            </div>
          </div>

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

  $.get("reports/all_reports/training_info_report_server.php", {q: keyword}, function(data) {
    let res;
    try {
      res = (typeof data === 'object') ? data : JSON.parse(data);
    } catch (e) {
      console.error("Server response:", data);
      alert("❌ JSON parse error: " + e.message);
      return;
    }

    if (res.status === "ok") {
      $("#user_tab_id").val(res.user_tab_id);

      // Show student info
      $("#infoReg").text(res.registration_number);
      $("#infoLP").text(res.learning_permit);
      $("#infoName").text(res.name);
      $("#infoMobile").text(res.mob_num);
      $("#studentInfo").removeClass("d-none");

      // Show completion report
      let rows = "";
      res.completions.forEach(function(c) {
        rows += `<tr>
          <td>${c.course_name}</td>
          <td>${c.unit_name}</td>
          <td>${c.actor}</td>
          <td>${c.completed_at}</td>
        </tr>`;
      });
      $("#reportBody").html(rows);
      $("#completionReport").removeClass("d-none");

      // Show remarks paragraph (outside table)
      if (res.remarks && res.remarks.trim() !== "") {
        $("#remarksText").text(res.remarks);
        $("#remarksSection").removeClass("d-none");
      } else {
        $("#remarksSection").addClass("d-none");
      }

    } else {
      alert("❌ Error: " + (res.message || "Unknown server error"));
      $("#user_tab_id").val("");
      $("#studentInfo").addClass("d-none");
      $("#completionReport").addClass("d-none");
    }
  }).fail(function(jqXHR, textStatus, errorThrown){
      console.error("AJAX fail:", jqXHR.responseText);
      alert("❌ AJAX error: " + textStatus + " - " + errorThrown);
  });
}

$("#searchBtn").on("click", searchStudent);
</script>

</body>
</html>
