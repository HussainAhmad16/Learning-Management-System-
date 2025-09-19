<?php
// error_reporting(E_ALL);
// ini_set('display_errors',1);
session_start();
include_once("includes/head.php");
include_once("includes/authentication.php");
if ($role === 'learner') {
  header('Location: no_access');
  exit;
}
?>

<!-- Disable caching -->
<meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate">
<meta http-equiv="Pragma" content="no-cache">
<meta http-equiv="Expires" content="0">

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

<style>
  :root {
    --brand: #0d6efd;           /* Bootstrap primary */
    --brand-ink: #214e9c;       /* Darker brand ink */
    --muted: #6c757d;
    --card-border: #e9ecef;
    --card-bg: #fff;
    --accent-bar: #ffde59;      /* matches your legacy yellow line */
  }
  body { background-color: #f6f8fb; }
  .page-header {
    position: sticky; top: 0; z-index: 1020; background: #fff;
    border-bottom: 1px solid #eef1f4;
  }
  .breadcrumbs { color: var(--muted); font-size: .9rem; }
  .breadcrumbs i { opacity: .7; }

  /* Sidebar keeps your existing include; just small polish */
  #content_wrapper { min-height: 70vh; }

  /* KPI card — clean, simple, legacy-friendly */
  .kpi-card {
    background: var(--card-bg);
    border: 1px solid var(--card-border);
    border-radius: 14px;
    box-shadow: 0 6px 14px rgba(0,0,0,.04);
    transition: transform .12s ease, box-shadow .12s ease, border-color .12s ease;
  }
  .kpi-card:hover { transform: translateY(-2px); box-shadow: 0 10px 24px rgba(0,0,0,.08); }
  .kpi-topbar { height: 6px; background: var(--accent-bar); border-top-left-radius: 14px; border-top-right-radius: 14px; }
  .kpi-body { padding: 18px 20px; }
  .kpi-title { color: var(--brand-ink); font-weight: 700; }
  .kpi-value { font-size: clamp(1.25rem, 2.2vw, 1.75rem); font-weight: 800; color: #1f2937; }
  .kpi-icon {
    width: 44px; height: 44px; display: grid; place-items: center;
    border-radius: 10px; background: #eef4ff; color: var(--brand);
  }
  .kpi-note { color: var(--muted); font-size: .9rem; }
  .online-dot { color: #28c76f; font-size: .8rem; vertical-align: middle; }
  .card-link { text-decoration: none; color: inherit; }
  .card-link:focus-visible { outline: 3px solid #9ec5fe; outline-offset: 2px; border-radius: 14px; }

  /* Layout grid — keeps your legacy 3-across look on large screens */
  .kpi-grid { display: grid; gap: 16px; }
  @media (min-width: 768px) { .kpi-grid { grid-template-columns: repeat(6, 1fr); } }
  @media (min-width: 1200px) { .kpi-grid { grid-template-columns: repeat(12, 1fr); } }
  .span-4 { grid-column: span 6; }
  @media (min-width: 1200px){ .span-4 { grid-column: span 4; } }
</style>
</head>

<script>
  // Prevent back/forward cache glitches
  window.onbeforeunload = function(){ window.history.forward(); };
</script>
<?php
// ===== Data Queries =====
$query = "SELECT (SELECT COUNT(*) FROM users) + (SELECT COUNT(*) FROM archive_users) AS total_users";
$result = mysqli_query($conn, $query);
$row = mysqli_fetch_assoc($result);
$totalUsers = (int)($row['total_users'] ?? 0);

$query_courses = "SELECT COUNT(*) as total_courses FROM courses";
$result_courses = mysqli_query($conn, $query_courses);
$row_courses = mysqli_fetch_assoc($result_courses);
$totalCourses = (int)($row_courses['total_courses'] ?? 0);

$currentTimestamp = time();
$totalRecordsQuery = "SELECT COUNT(*) as total_records FROM user_log_history WHERE online_tracking_time > $currentTimestamp";
$totalRecordsResult = mysqli_query($conn, $totalRecordsQuery);
$totalActiveUsers = (int)(mysqli_fetch_assoc($totalRecordsResult)['total_records'] ?? 0);
?>

<link rel="stylesheet" href="assets/css/admin_home.css">

<body>
  <?php include("includes/navbar.php"); ?>

  <div class="container-fluid" id="wrapper" style="margin-top:5%;margin-bottom:5%;" >
    <div class="row p-3">
      <?php include_once("includes/admin_panel_sidebar.php"); ?>
      <main class="col-md-9 ms-sm-auto col-lg-9 px-md-3 container-fluid" id="content_wrapper" aria-live="polite">

        <div class="kpi-grid">
          <?php if (hasPermission('Users Pannel', $_SESSION['permissions'])) { ?>
          <div class="span-4">
            <a href="users/users" class="card-link">
              <div class="kpi-card">
                <div class="kpi-topbar"></div>
                <div class="kpi-body d-flex align-items-center justify-content-between">
                  <div class="d-flex align-items-center gap-3">
                    <div class="kpi-icon"><i class="bi bi-people-fill fs-5"></i></div>
                    <div>
                      <div class="kpi-title">Users</div>
                      <div class="kpi-note">All active + archived</div>
                    </div>
                  </div>
                  <div class="kpi-value js-count" data-target="<?= (int)$totalUsers ?>"><?= number_format((int)$totalUsers) ?></div>
                </div>
              </div>
            </a>
          </div>
          <?php } ?>

          <?php if (hasPermission('Online Users Pannel', $_SESSION['permissions'])) { ?>
          <div class="span-4">
            <a href="users/online_users" class="card-link">
              <div class="kpi-card">
                <div class="kpi-topbar"></div>
                <div class="kpi-body d-flex align-items-center justify-content-between">
                  <div class="d-flex align-items-center gap-3">
                    <div class="kpi-icon"><i class="bi bi-person-fill fs-5"></i></div>
                    <div>
                      <div class="kpi-title">Online Users <i class="bi bi-circle-fill online-dot"></i></div>
                      <div class="kpi-note">Live sessions</div>
                    </div>
                  </div>
                  <div class="kpi-value js-count" data-target="<?= (int)$totalActiveUsers ?>"><?= number_format((int)$totalActiveUsers) ?></div>
                </div>
              </div>
            </a>
          </div>
          <?php } ?>

          <?php if (hasPermission('Courses Pannel', $_SESSION['permissions'])) { ?>
          <div class="span-4">
            <a href="courses/courses" class="card-link">
              <div class="kpi-card">
                <div class="kpi-topbar"></div>
                <div class="kpi-body d-flex align-items-center justify-content-between">
                  <div class="d-flex align-items-center gap-3">
                    <div class="kpi-icon"><i class="bi bi-book-fill fs-5"></i></div>
                    <div>
                      <div class="kpi-title">Courses</div>
                      <div class="kpi-note">Total available</div>
                    </div>
                  </div>
                  <div class="kpi-value js-count" data-target="<?= (int)$totalCourses ?>"><?= number_format((int)$totalCourses) ?></div>
                </div>
              </div>
            </a>
          </div>
          <?php } ?>

          <?php if (hasPermission('Reports Pannel', $_SESSION['permissions'])) { ?>
          <div class="span-4">
            <a href="reports/reports_panel" class="card-link">
              <div class="kpi-card">
                <div class="kpi-topbar"></div>
                <div class="kpi-body d-flex align-items-center justify-content-between">
                  <div class="d-flex align-items-center gap-3">
                    <div class="kpi-icon"><i class="bi bi-bar-chart-line-fill fs-5"></i></div>
                    <div>
                      <div class="kpi-title">Reports</div>
                      <div class="kpi-note">Insights & exports</div>
                    </div>
                  </div>
                  <div class="kpi-value">5</div>
                </div>
              </div>
            </a>
          </div>
          <?php } ?>

          <?php if (hasPermission('Settings Pannel', $_SESSION['permissions'])) { ?>
          <div class="span-4">
            <a href="settings/system_settings" class="card-link">
              <div class="kpi-card">
                <div class="kpi-topbar"></div>
                <div class="kpi-body d-flex align-items-center justify-content-between">
                  <div class="d-flex align-items-center gap-3">
                    <div class="kpi-icon"><i class="bi bi-gear-fill fs-5"></i></div>
                    <div>
                      <div class="kpi-title">Settings</div>
                      <div class="kpi-note">System configuration</div>
                    </div>
                  </div>
                  <div class="kpi-value">6</div>
                </div>
              </div>
            </a>
          </div>
          <?php } ?>

          <?php if (hasPermission('Student Summary', $_SESSION['permissions'])) { ?>
          <div class="span-4">
            <a href="users/summary" class="card-link">
              <div class="kpi-card">
                <div class="kpi-topbar"></div>
                <div class="kpi-body d-flex align-items-center justify-content-between">
                  <div class="d-flex align-items-center gap-3">
                    <div class="kpi-icon"><i class="bi bi-graph-up-arrow fs-5"></i></div>
                    <div>
                      <div class="kpi-title">Quick Report</div>
                      <div class="kpi-note">Student summary</div>
                    </div>
                  </div>
                  <div class="kpi-value"><i class="bi bi-lightning-charge"></i></div>
                </div>
              </div>
            </a>
          </div>
          <?php } ?>

          <?php if (hasPermission('Archives', $_SESSION['permissions'])) { ?>
          <div class="span-4">
            <a href="archives/archive_panel" class="card-link">
              <div class="kpi-card">
                <div class="kpi-topbar"></div>
                <div class="kpi-body d-flex align-items-center justify-content-between">
                  <div class="d-flex align-items-center gap-3">
                    <div class="kpi-icon"><i class="bi bi-archive-fill fs-5"></i></div>
                    <div>
                      <div class="kpi-title">Archives</div>
                      <div class="kpi-note">Previous records</div>
                    </div>
                  </div>
                  <div class="kpi-value">2</div>
                </div>
              </div>
            </a>
          </div>
          <?php } ?>

          <?php if (hasPermission('Account Requests', $_SESSION['permissions'])) { ?>
          <div class="span-4">
            <a href="auth/account_request_list" class="card-link">
              <div class="kpi-card">
                <div class="kpi-topbar"></div>
                <div class="kpi-body d-flex align-items-center justify-content-between">
                  <div class="d-flex align-items-center gap-3">
                    <div class="kpi-icon"><i class="bi bi-person-check-fill fs-5"></i></div>
                    <div>
                      <div class="kpi-title">Account Requests</div>
                      <div class="kpi-note">Pending approvals</div>
                    </div>
                  </div>
                  <div class="kpi-value" id="pending-requests">0</div>
                </div>
              </div>
            </a>
          </div>
          <?php } ?>
        </div>

      </main>
    </div>
  </div>

  <script>
    document.addEventListener('DOMContentLoaded', function(){
      // Show login toast if set
      <?php if (isset($_SESSION['showLoginAlert']) && $_SESSION['showLoginAlert'] === true) { ?>
        const Toast = Swal.mixin({ toast:true, position:'bottom-end', background:'#4477CE', color:'#fff', showConfirmButton:false, timer:3000, timerProgressBar:true });
        Toast.fire({ icon:'success', title:'Signed in successfully' });
      <?php unset($_SESSION['showLoginAlert']); } ?>

      // Fetch pending requests (kept from your code)
      const pendingEl = document.getElementById('pending-requests');
      if (pendingEl) {
        fetch('auth/fetch_request_count.php')
          .then(r=>r.json())
          .then(d=>{ if (Number.isFinite(+d.pending_requests)) pendingEl.textContent = d.pending_requests; })
          .catch(()=>{});
      }

      // Optional count-up animation (subtle)
      document.querySelectorAll('.js-count').forEach(el => {
        const target = parseInt(el.dataset.target || '0', 10);
        if (!Number.isFinite(target)) return;
        const start = performance.now();
        const dur = 500;
        const step = now => {
          const p = Math.min(1, (now - start)/dur);
          el.textContent = Math.round(target * p).toLocaleString();
          if (p < 1) requestAnimationFrame(step);
        };
        requestAnimationFrame(step);
      });
    });
  </script>

  <?php include_once('includes/footer.php'); ?>
  
</body>
</html>