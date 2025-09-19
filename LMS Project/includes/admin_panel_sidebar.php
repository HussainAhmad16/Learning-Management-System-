<link rel="stylesheet" href="assets/css/admin_panel_sidebar.css">

<?php
// ===== helpers =====
function isActive($needle) {
  return strpos($_SERVER['REQUEST_URI'], $needle) !== false;
}
$inReports  = isActive('reports');
$inSettings = isActive('settings') || isActive('certificates/') || isActive('users/role_permissions');
$inArchives = isActive('archives');

// Unique IDs for collapses
$reportsMenuId  = 'reportsMenu';
$settingsMenuId = 'settingsMenu';
$archivesMenuId = 'archivesMenu';
?>

<style>
  /* Sidebar Base */
  .sidebar {
    --accent: #4477CE; /* DDC blue */
    position: sticky; top: 84px; max-height: calc(100vh - 84px);
    overflow-y: auto; padding-right: .5rem;
    transition: transform 0.3s ease-in-out;
  }
  .side-card {
    background: #fff; border: 1px solid #eef1f4; border-radius: 12px;
    box-shadow: 0 8px 22px rgba(0,0,0,.05);
  }
  .side-title {
    background: linear-gradient(180deg,#4b7be9,#4477CE);
    color: #fff; border-top-left-radius: 12px; border-top-right-radius: 12px;
    padding: .8rem 1rem; font-weight: 700; letter-spacing:.3px;
    display:flex; align-items:center; gap:.5rem;
  }
  .side-list { padding: .35rem .35rem  .6rem; }
  .side-item {
    display:flex; align-items:center; gap:.6rem;
    padding: .55rem .7rem; border-radius:10px; color:#1f2937;
    text-decoration:none; font-weight:600;
  }
  .side-item .bi { font-size: 1.05rem; }
  .side-item:hover { background:#f6f8fb; color:#214e9c; }
  .side-item.active {
    background: #f0f6ff; color:#214e9c; position:relative;
  }
  .side-item.active::before {
    content:''; position:absolute; left:-6px; top:10%; bottom:10%;
    width:4px; border-radius:4px; background: var(--accent);
  }

  /* Submenus */
  .submenu-btn {
    width:100%; text-align:left; border:0; background:#f8fafc; color:#1f2937;
    padding:.6rem .8rem; border-radius:10px; font-weight:700;
    display:flex; align-items:center; gap:.6rem;
  }
  .submenu-btn:hover { background:#eef4ff; color:#214e9c; }
  .submenu .side-item { padding-left: 2.2rem; font-weight:600; }
  .submenu .bullet {
    width: 8px; height: 8px; border-radius: 50%; background:#a5b4fc; display:inline-block; margin-right:.5rem;
  }

  .online-dot { color:#28c76f; font-size:.7rem; vertical-align: middle; }

  /* ===== Mobile Styles ===== */
  @media (max-width: 991.98px) {
    .sidebar {
      position: fixed;
      top: 0; left: 0; bottom: 0;
      width: 260px;
      max-height: 100vh;
      background: #fff;
      transform: translateX(-100%);
      z-index: 1050;
      padding-right: 0;
    }
    .sidebar.show {
      transform: translateX(0);
    }
    .sidebar-overlay {
      display: none;
      position: fixed;
      inset: 0;
      background: rgba(0,0,0,0.4);
      z-index: 1040;
    }
    .sidebar-overlay.show {
      display: block;
    }
    /* Adjust top spacing inside mobile drawer */
    .side-title { border-radius: 0; }
  }

  /* Hamburger button */
  .sidebar-toggle {
    display: none;
    border: none;
    background: transparent;
    font-size: 1.5rem;
    margin-left: 10px;
  }
  @media (max-width: 991.98px) {
    .sidebar-toggle { display: inline-block; }
  }
</style>


<!-- Overlay for mobile -->
<div class="sidebar-overlay" id="sidebarOverlay"></div>

<!-- Sidebar -->
<div class="col-md-3 d-md-block sidebar" id="adminSidebar">
  <div class="side-card">

    <!-- Title -->
    <div class="side-title">
      <i class="bi bi-gear-fill fs-6"></i>
      <span>Admin Panel</span>
    </div>

    <!-- Main list -->
    <div class="side-list">

      <!-- Panel -->
      <a class="side-item <?php echo isActive('admin_home') ? 'active' : ''; ?>" href="admin_home">
        <i class="bi bi-sliders"></i> <span>Panel</span>
      </a>

      <!-- Users (permission) -->
      <?php if (hasPermission('Users Pannel', $_SESSION['permissions'])) { ?>
      <a class="side-item <?php echo isActive('users/users') ? 'active' : ''; ?>" href="users/users">
        <i class="bi bi-people-fill"></i> <span>Users</span>
      </a>
      <?php } ?>

      <!-- Online Users -->
      <a class="side-item <?php echo isActive('users/online_users') ? 'active' : ''; ?>" href="users/online_users">
        <i class="bi bi-person-fill"></i>
        <span>Online Users <i class="bi bi-circle-fill online-dot ms-1"></i></span>
      </a>

      <!-- Courses (permission) -->
      <?php if (hasPermission('Courses Pannel', $_SESSION['permissions'])) { ?>
      <a class="side-item <?php echo (isActive('courses') && !isActive('reports')) ? 'active' : ''; ?>" href="courses/courses">
        <i class="bi bi-book"></i> <span>Courses</span>
      </a>
      <?php } ?>

      <!-- Quick Report -->
      <a class="side-item <?php echo isActive('summary') ? 'active' : ''; ?>" href="users/summary">
        <i class="bi bi-eye"></i> <span>Quick Report</span>
      </a>

 <!-- ===================== REPORTS ===================== -->
<?php if (hasPermission('Reports Pannel', $_SESSION['permissions'])): ?>
    <?php 
        // Determine if menu should be expanded
        $trainingInfoActive = isActive('users/training_info_report') || isActive('users/training_info_update');
        $menuExpanded = $inReports || $trainingInfoActive;
    ?>

    <?php if (!$inReports && !$trainingInfoActive): ?>
        <a class="side-item" href="reports/reports_panel">
            <i class="bi bi-bar-chart"></i> <span>Detail Reports</span>
        </a>
    <?php else: ?>
        <button class="submenu-btn mb-1" data-bs-toggle="collapse" data-bs-target="#<?php echo $reportsMenuId; ?>" aria-expanded="<?php echo $menuExpanded ? 'true' : 'false'; ?>" aria-controls="<?php echo $reportsMenuId; ?>">
            <i class="bi bi-bar-chart"></i> <span>Reports</span>
            <i class="bi bi-chevron-down ms-auto"></i>
        </button>

        <div id="<?php echo $reportsMenuId; ?>" class="collapse <?php echo $menuExpanded ? 'show' : ''; ?> submenu">
            <a class="side-item <?php echo isActive('reports_panel') ? 'active' : ''; ?>" href="reports/reports_panel">
                <span class="bullet"></span><i class="bi bi-clipboard-data"></i> <span>Reports Panel</span>
            </a>

            <?php if (hasPermission('Roles Accesses', $_SESSION['permissions'])): ?>
            <a class="side-item <?php echo isActive('assigned_courses') ? 'active' : ''; ?>" href="reports/assigned_courses">
                <span class="bullet"></span><i class="bi bi-list-check"></i> <span>Assigned Courses</span>
            </a>
            <?php endif; ?>

            <?php if (hasPermission('Completed Units', $_SESSION['permissions'])): ?>
            <a class="side-item <?php echo isActive('units_completions') ? 'active' : ''; ?>" href="reports/units_completions">
                <span class="bullet"></span><i class="bi bi-card-checklist"></i> <span>Completed Units</span>
            </a>
            <?php endif; ?>

            <?php if (hasPermission('Completed Lessons', $_SESSION['permissions'])): ?>
            <a class="side-item <?php echo isActive('lesson_completions') ? 'active' : ''; ?>" href="reports/lesson_completions">
                <span class="bullet"></span><i class="bi bi-pie-chart"></i> <span>Completed Lessons</span>
            </a>
            <?php endif; ?>

            <?php if (hasPermission('Completed Courses', $_SESSION['permissions'])): ?>
            <a class="side-item <?php echo isActive('course_completions') ? 'active' : ''; ?>" href="reports/course_completions">
                <span class="bullet"></span><i class="bi bi-check-circle"></i> <span>Completed Courses</span>
            </a>
            <?php endif; ?>

            <?php if (hasPermission('Summary Reports', $_SESSION['permissions'])): ?>
            <a class="side-item <?php echo isActive('all_reports') ? 'active' : ''; ?>" href="reports/all_reports/all_reports">
                <span class="bullet"></span><i class="bi bi-folder"></i> <span>Summary Reports</span>
            </a>
            <?php endif; ?>

            <?php if (hasPermission('Theory Attendance', $_SESSION['permissions'])): ?>
            <a class="side-item <?php echo isActive('theory_attendance') ? 'active' : ''; ?>" href="reports/theory_attendance">
                <span class="bullet"></span><i class="bi bi-calendar-check"></i> <span>Theory Attendance</span>
            </a>
            <?php endif; ?>

            <?php if (hasPermission('Training Info Update', $_SESSION['permissions'])): ?>
            <a class="side-item <?php echo isActive('users/training_info_update') ? 'active' : ''; ?>" href="users/training_info_update">
                <span class="bullet"></span><i class="bi bi-check-circle"></i> <span>Error Training Update</span>
            </a>
            <?php endif; ?>

            <?php if (hasPermission('Training Info Report', $_SESSION['permissions'])): ?>
            <a class="side-item <?php echo isActive('users/training_info_report') ? 'active' : ''; ?>" href="users/training_info_report">
                <span class="bullet"></span><i class="bi bi-calendar-check"></i> <span>Training Info Report</span>
            </a>
            <?php endif; ?>
        </div>
    <?php endif; ?>
<?php endif; ?>


      <!-- ===================== SETTINGS ===================== -->
      <?php if (hasPermission('Settings Pannel', $_SESSION['permissions'])) { ?>
        <?php if (!$inSettings) { ?>
          <a class="side-item <?php echo isActive('system_settings') ? 'active' : ''; ?>" href="settings/system_settings">
            <i class="bi bi-gear-wide-connected"></i> <span>Settings</span>
          </a>
        <?php } else { ?>
          <button class="submenu-btn mb-1" data-bs-toggle="collapse" data-bs-target="#<?php echo $settingsMenuId; ?>" aria-expanded="true" aria-controls="<?php echo $settingsMenuId; ?>">
            <i class="bi bi-gear-wide-connected"></i> <span>Settings</span>
            <i class="bi bi-chevron-down ms-auto"></i>
          </button>

          <div id="<?php echo $settingsMenuId; ?>" class="collapse show submenu">
            <a class="side-item <?php echo isActive('system_settings') ? 'active' : ''; ?>" href="settings/system_settings">
              <span class="bullet"></span><i class="bi bi-gear"></i> <span>Settings Panel</span>
            </a>

            <?php if (hasPermission('Manage OTP', $_SESSION['permissions'])) { ?>
            <a class="side-item <?php echo isActive('manage_otp') ? 'active' : ''; ?>" href="settings/manage_otp">
              <span class="bullet"></span><i class="bi bi-key"></i> <span>Manage OTP</span>
            </a>
            <?php } ?>

            <?php if (hasPermission('OTP LOGS', $_SESSION['permissions'])) { ?>
            <a class="side-item <?php echo isActive('otp_change_logs') ? 'active' : ''; ?>" href="settings/otp_change_logs">
              <span class="bullet"></span><i class="bi bi-clock-history"></i> <span>OTP Change Logs</span>
            </a>
            <?php } ?>

            <?php if (hasPermission('Manage Certificates', $_SESSION['permissions'])) { ?>
            <a class="side-item <?php echo isActive('manage_certificates') ? 'active' : ''; ?>" href="certificates/manage_certificates">
              <span class="bullet"></span><i class="bi bi-award"></i> <span>Manage Certificates</span>
            </a>
            <?php } ?>

            <?php if (hasPermission('Lessons Settings', $_SESSION['permissions'])) { ?>
            <a class="side-item <?php echo isActive('lessons_settings') ? 'active' : ''; ?>" href="settings/lessons_settings">
              <span class="bullet"></span><i class="bi bi-book"></i> <span>Lessons Settings</span>
            </a>
            <?php } ?>

            <?php if (hasPermission('Application Sources', $_SESSION['permissions'])) { ?>
            <a class="side-item <?php echo isActive('application_sources') ? 'active' : ''; ?>" href="settings/application_sources">
              <span class="bullet"></span><i class="bi bi-list"></i> <span>Application Sources</span>
            </a>
            <?php } ?>

            <?php if (hasPermission('Roles Accesses', $_SESSION['permissions'])) { ?>
            <a class="side-item <?php echo isActive('role_permissions') ? 'active' : ''; ?>" href="users/role_permissions">
              <span class="bullet"></span><i class="bi bi-person-lock"></i> <span>Roles & Accesses</span>
            </a>
            <?php } ?>
          </div>
        <?php } ?>
      <?php } ?>

      <!-- ===================== ARCHIVES ===================== -->
      <?php if (hasPermission('Archives', $_SESSION['permissions'])) { ?>
        <?php if (!$inArchives) { ?>
          <a class="side-item <?php echo isActive('archives/archive_panel') ? 'active' : ''; ?>" href="archives/archive_panel">
            <i class="bi bi-box"></i> <span>Archives</span>
          </a>
        <?php } else { ?>
          <button class="submenu-btn mb-1" data-bs-toggle="collapse" data-bs-target="#<?php echo $archivesMenuId; ?>" aria-expanded="true" aria-controls="<?php echo $archivesMenuId; ?>">
            <i class="bi bi-box"></i> <span>Archives</span>
            <i class="bi bi-chevron-down ms-auto"></i>
          </button>

          <div id="<?php echo $archivesMenuId; ?>" class="collapse show submenu">

            <?php if (hasPermission('Archives', $_SESSION['permissions'])) { ?>
            <a class="side-item <?php echo isActive('archives/archive_panel') ? 'active' : ''; ?>" href="archives/archive_panel">
              <span class="bullet"></span><i class="bi bi-inboxes"></i> <span>Archive Panel</span>
            </a>
            <?php } ?>

            <?php if (hasPermission('In Active History', $_SESSION['permissions'])) { ?>
            <a class="side-item <?php echo isActive('archives/move_to_archive') ? 'active' : ''; ?>" href="archives/move_to_archive">
              <span class="bullet"></span><i class="bi bi-clock-history"></i> <span>In-Active History</span>
            </a>
            <?php } ?>

            <?php if (hasPermission('Archived Users', $_SESSION['permissions'])) { ?>
            <a class="side-item <?php echo isActive('archives/archives') ? 'active' : ''; ?>" href="archives/archives">
              <span class="bullet"></span><i class="bi bi-people"></i> <span>Archived Users</span>
            </a>
            <?php } ?>

          </div>
        <?php } ?>
      <?php } ?>

    </div><!-- /side-list -->
  </div><!-- /side-card -->
</div>

<script>
  // Rotate caret on collapse toggle
  document.querySelectorAll('[data-bs-toggle="collapse"]').forEach(btn => {
    const icon = btn.querySelector('.bi-chevron-down');
    if (!icon) return;
    btn.addEventListener('click', () => {
      setTimeout(() => {
        const target = document.querySelector(btn.getAttribute('data-bs-target'));
        if (target?.classList.contains('show')) icon.style.transform = 'rotate(0deg)';
        else icon.style.transform = 'rotate(-180deg)';
        icon.style.transition = 'transform .2s';
      }, 10);
    });
  });

  // Mobile sidebar toggle
  const sidebar = document.getElementById('adminSidebar');
  const overlay = document.getElementById('sidebarOverlay');
  const toggleBtn = document.getElementById('sidebarToggle');

  toggleBtn.addEventListener('click', () => {
    sidebar.classList.toggle('show');
    overlay.classList.toggle('show');
  });
  overlay.addEventListener('click', () => {
    sidebar.classList.remove('show');
    overlay.classList.remove('show');
  });
</script>
