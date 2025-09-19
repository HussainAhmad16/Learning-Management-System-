<div class="card-header p-3 web-color text-white">
              <div class="row align-items-center justify-content-center">
<div class="">
    <div class="pt-3 px-3 ">
        <ul class="nav nav-tabs ">
  <li class="nav-item">
    <a class="nav-link fw-bold <?php if(strpos($_SERVER['REQUEST_URI'], 'user_summary_report')){echo 'active text-dark';}else{echo 'text-white';} ?> " aria-current="page" href="reports/all_reports/user_summary_report">Users</a>
  </li>
  <li class="nav-item">
    <a class="nav-link fw-bold <?php if(strpos($_SERVER['REQUEST_URI'], 'course_summary_report')){echo 'active text-dark';}else{echo 'text-white';} ?> " href="reports/all_reports/course_summary_report">Courses</a>
  </li>
  <li class="nav-item">
    <a class="nav-link fw-bold <?php if(strpos($_SERVER['REQUEST_URI'], 'certificates')){echo 'active text-dark';}else{echo 'text-white';} ?> " href="reports/all_reports/certificates">Certificates</a>
  </li>
  <li class="nav-item">
    <a class="nav-link fw-bold <?php if(strpos($_SERVER['REQUEST_URI'], 'time_lin')){echo 'active text-dark';}else{echo 'text-white';} ?> " href="reports/all_reports/time_line">Timeline</a>
  </li>

</ul>
</div>
</div></div></div>