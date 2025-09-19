<?php 
include_once("head.php");
?>

<!-- THEMED ADMIN NAVBAR (DDC) -->
<link rel="stylesheet" href="/assets/css/admin-theme.css"><!-- uses theme tokens -->

<!-- Google Translate (desktop + mobile) -->
<script type="text/javascript">
  // Initialize both desktop and mobile widgets, keep UI in English
  function initDDCTranslate() {
    try {
      const opts = { pageLanguage: 'en', includedLanguages: 'en,ur,ar,hi,bn,ml' };
      if (document.getElementById('google_element_desktop')) {
        new google.translate.TranslateElement(opts, 'google_element_desktop');
      }
      if (document.getElementById('google_element_mob')) {
        new google.translate.TranslateElement(opts, 'google_element_mob');
      }
      // Rename "Select Language" -> "Translate Page" if present
      setTimeout(() => {
        document.querySelectorAll('.goog-te-combo').forEach(sel => {
          const opt = Array.from(sel.options).find(o => o.text.trim().toLowerCase() === 'select language');
          if (opt) opt.text = 'Translate Page';
        });
      }, 800);
    } catch (e) { /* silent */ }
  }
  (function () {
    const s = document.createElement('script');
    s.type = 'text/javascript';
    s.src  = 'https://translate.google.com/translate_a/element.js?cb=initDDCTranslate&hl=en';
    document.head.appendChild(s);
    try { document.documentElement.setAttribute('lang','en'); } catch(e){}
  })();
</script>

<style>
  /* ===== Generic ===== */
  #content { transition: .6s; }

  /* ===== Translate inside dropdown ===== */
  .dropdown-translate {
    padding:.5rem .75rem;
    min-width: 260px;              /* ensures comfortable width */
  }
  .dropdown-translate .label {
    display:flex; align-items:center; gap:.4rem;
    font-weight:700; font-size:.85rem; color:#0f172a; margin-bottom:.35rem;
  }
  .dropdown-translate .translate-box {
    display:flex; align-items:center; gap:.4rem;
    border:1px solid var(--ddc-border,#eef1f4);
    border-radius:10px; background:#fff;
    padding:.2rem .5rem; height:36px;
  }
  /* Google markup tidy */
  #google_element_desktop .goog-te-gadget { margin:0; }
  #google_element_desktop .goog-te-gadget > span { vertical-align:middle; }
  #google_element_desktop .goog-te-combo,
  #google_element_mob .goog-te-combo {
    border:0; outline:0; background:#fff; color:#333;
    height:32px; padding:.25rem .5rem; margin:0;
    font-size:.9rem; border-radius:8px;
  }
  #google_element_desktop .goog-te-combo:focus,
  #google_element_mob .goog-te-combo:focus {
    box-shadow:0 0 5px rgba(68,119,206,.35);
  }

  /* ===== DDC Themed Navbar ===== */
  .ddc-navbar {
    background:#fff;
    border-bottom:1px solid var(--ddc-border,#eef1f4);
    box-shadow: var(--ddc-shadow, 0 8px 22px rgba(0,0,0,.05));
  }
  .ddc-navbar .brand { display:flex; align-items:center; gap:.6rem; padding:.4rem .75rem; }
  .ddc-navbar .brand img { height:38px; width:auto; }
  .ddc-navbar .brand .title { font-weight:800; letter-spacing:.2px; font-size:.95rem; color:#0f172a; }

  .ddc-navlink {
    display:inline-flex; align-items:center; gap:.5rem;
    padding:.5rem .75rem; border-radius:10px; font-weight:600; color:#1f2937; text-decoration:none;
  }
  .ddc-navlink:hover { background:#f6f8fb; color:var(--ddc-accent-600,#214e9c); }
  .ddc-divider { width:1px; height:28px; background:#eef1f4; margin:0 10px; }

  .ddc-avatar { width:44px; height:44px; object-fit:cover; border-radius:50%; border:3px solid #eef1f4; }
  .ddc-chip { background:linear-gradient(180deg,#4b7be9,var(--ddc-accent,#4477CE)); color:#fff; border-radius:999px; padding:.3rem .6rem; font-weight:700; font-size:.8rem; }

  /* ===== Mobile Drawer ===== */
  #menuDrawer { display:none; }
  .offcanvas-ddc-header {
    background:linear-gradient(180deg,#4b7be9,var(--ddc-accent,#4477CE));
    color:#fff; display:flex; align-items:center; gap:.75rem; padding:1rem;
  }
  .offcanvas-ddc-header img { height:48px; width:48px; border-radius:50%; border:3px solid rgba(255,255,255,.35); object-fit:cover; }
  .nav-menu-item { display:flex; align-items:center; gap:.8rem; padding:.9rem 1.1rem; text-decoration:none; color:#111827; font-weight:600; }
  .nav-menu-item:hover { background:#f6f8fb; color:var(--ddc-accent-600,#214e9c); }

  @media (max-width: 600px) {
    #google_element_mob .goog-te-combo { transform: scale(.95); transform-origin: right center; }
  }
</style>

<nav class="navbar navbar-expand-lg sticky-top ddc-navbar" id="mainNavigation">
  <div class="container-fluid">

    <!-- Left: brand + back/home -->
    <div class="d-flex align-items-center gap-1">

      <!-- Brand -->
      <a class="brand ms-1" href="<?php echo ($role==='learner'?'home':'admin_home'); ?>">
        <img src="https://ddcibih.ae/img/ddc-logo.png" alt="DDC">
        <span class="title">DDC LMS</span>
      </a>

      <!-- Back -->
      <?php
      function generateNavLink($urlName){
        $url = $urlName;
        echo '<a href="/'.$url.'" class="ddc-navlink ms-1"><i class="bi bi-arrow-left-circle"></i><span>Back</span></a>';
      }
      if (!isset($_SESSION['back_to']) || empty($_SESSION['back_to']) || $_SESSION['back_to']=='js_back'){
          $referringPage = $_SERVER['HTTP_REFERER'] ?? '';
          $loginPage = 'login';
          if (strpos($referringPage, $loginPage) === false) {
            echo '<a href="javascript:history.back()" class="ddc-navlink ms-1"><i class="bi bi-arrow-left-circle"></i><span>Back</span></a>';
          } else {
            echo '<span class="ddc-navlink ms-1 disabled" aria-disabled="true"><i class="bi bi-arrow-left-circle"></i><span>Back</span></span>';
          }
      } else {
        generateNavLink($_SESSION['back_to']);
      }
      ?>

      <!-- Home -->
      <a href="<?php echo ($role==='learner'?'home':'admin_home'); ?>" class="ddc-navlink">
        <i class="bi bi-house-door"></i><span>Home</span>
      </a>
    </div>

    <!-- Right: profile (translator inside dropdown) -->
    <div class="d-flex align-items-center ms-auto">
      <?php if (isset($_SESSION['loggedin'])): ?>
        <div class="dropdown" data-bs-auto-close="outside">
          <button class="btn d-flex align-items-center dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
            <?php if (empty($_SESSION['profile_photo'])): ?>
              <i class="bi bi-person-circle fs-2 text-primary me-2"></i>
            <?php else: ?>
              <img class="ddc-avatar me-2" src="assets/profile_photos/<?php echo $_SESSION['profile_photo']; ?>" alt="Profile">
            <?php endif; ?>
            <span class="fw-bold d-none d-sm-inline"><?php echo $_SESSION["name"]; ?></span>
          </button>

          <ul class="dropdown-menu dropdown-menu-end">
            <li>
              <a class="dropdown-item d-flex align-items-center" href="users/profile?id=<?= $_SESSION['user_tab_id']; ?>">
                <i class="bi bi-person me-2"></i> Profile
              </a>
            </li>
            <li>
              <a class="dropdown-item d-flex align-items-center" href="users/profile_settings">
                <i class="bi bi-gear me-2"></i> Profile Settings
              </a>
            </li>

            <!-- Translator in dropdown -->
            <li><hr class="dropdown-divider"></li>
            <li class="dropdown-translate">
              <div class="label"><i class="bi bi-translate"></i> Translate</div>
              <div class="translate-box">
                <div id="google_element_desktop"></div>
              </div>
            </li>

            <li><hr class="dropdown-divider"></li>
            <li>
              <a class="dropdown-item d-flex align-items-center justify-content-center text-danger" href="auth/logout">
                <i class="bi bi-power me-2"></i> Logout
              </a>
            </li>
          </ul>
        </div>
      <?php endif; ?>
    </div>

  </div>
</nav>

<!-- Mobile quick bar: keep translator here for convenience -->
<div class="d-lg-none d-flex align-items-center justify-content-between px-3 py-2">
  <span class="ddc-chip"><?php echo ($role==='learner'?'Learner':'Admin'); ?></span>
  <div id="google_element_mob"></div>
</div>

<!-- Drawer -->
<div id="menuDrawer" class="bg-white" style="z-index:12000;">
  <div class="offcanvas-ddc-header">
    <?php if (isset($_SESSION['loggedin'])): ?>
      <?php if (empty($_SESSION['profile_photo'])): ?>
        <i class="bi bi-person-circle fs-1"></i>
      <?php else: ?>
        <img src="assets/profile_photos/<?php echo $_SESSION['profile_photo']; ?>" alt="Avatar">
      <?php endif; ?>
      <div class="fw-bold"><?php echo $_SESSION["name"]; ?></div>
      <button class="btn btn-light ms-auto" onClick="menuToggle();" aria-label="Close"><i class="bi bi-x-lg"></i></button>
    <?php endif; ?>
  </div>

  <?php if (isset($_SESSION['loggedin']) && in_array($role, ['admin','co-admin','super-admin'])): ?>
    <a href="admin_home" class="nav-menu-item"><i class="bi bi-gear"></i> Admin Panel</a>
  <?php endif; ?>

  <?php if (isset($_SESSION['loggedin'])): ?>
    <a class="nav-menu-item" href="users/profile?id=<?= $_SESSION['user_tab_id']; ?>">
      <i class="bi bi-person"></i> Profile
    </a>
  <?php endif; ?>

  <a class="nav-menu-item text-danger" href="auth/logout">
    <i class="bi bi-power"></i> Logout
  </a>

  <div class="p-3 text-center">
    <div id="google_element_mob"></div>
    <p class="m-2 text-muted small">Dubai Driving Center IT</p>
  </div>
</div>

<!-- Optional: your existing navbar.js, with a fallback below -->
<script src="assets/js/navbar.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js"
  integrity="sha384-HwwvtgBNo3bZJJLYd8oVXjrBZt8cqVSpeBNS5n7C8IVInixGAoxmnlMuBnhbgrkm" crossorigin="anonymous"></script>

<script>
  /* Drawer fallback if assets/js/navbar.js isn't present */
  if (typeof menuToggle !== 'function') {
    window.menuToggle = function () {
      const el = document.getElementById('menuDrawer');
      if (!el) return;
      el.style.display = (el.style.display === 'block') ? 'none' : 'block';
    }
  }

  // Update footer year if present
  (function(){
    const y = document.getElementById("year");
    if (y) y.textContent = new Date().getFullYear();
  })();
</script>

<?php
// Idle logout (disabled on lesson_content for learners)
if (strpos($_SERVER['REQUEST_URI'], 'lesson_content') === false || $role != 'learner') {
echo <<<JS
<script>
  const timeoutDuration = 30 * 60 * 1000; // 30 minutes
  let timeout;
  function redirectToLogout(){ window.location.href = "auth/logout"; }
  function startTimeout(){ clearTimeout(timeout); timeout = setTimeout(redirectToLogout, timeoutDuration); }
  startTimeout();
  document.addEventListener("visibilitychange", function(){
    if (document.visibilityState === "visible") startTimeout();
  });
  ["mousemove","keydown","touchstart","touchmove"].forEach(ev=>{
    document.addEventListener(ev, startTimeout, {passive:true});
  });
</script>
JS;
}
?>
