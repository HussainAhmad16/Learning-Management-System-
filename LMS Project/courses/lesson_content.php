<?php
session_start();
include_once("../includes/disable_cache.php");
include_once("../includes/head.php");
include_once("../includes/authentication.php");
?>
<link rel="stylesheet" href="assets/css/lesson_content.css">
</head>

<style>
  /* ===== Theme polish (Bootstrap stays) ===== */
  :root{
    --ddc-accent:#4477CE; --ddc-accent-600:#214e9c;
    --ddc-border:#eef1f4; --ddc-shadow:0 8px 22px rgba(0,0,0,.05);
  }
  .card{ border-radius:12px; border:1px solid var(--ddc-border); box-shadow: var(--ddc-shadow); }
  .btn{ border-radius:10px; }
  .btn-primary{ background-color:var(--ddc-accent); border-color:var(--ddc-accent); }
  .btn-primary:hover,.btn-primary:focus{ background-color:#3867bf; border-color:#3867bf; }

  /* Desktop lesson toolbar (sticky within card) */
  .lesson-toolbar{
    position: sticky; top: 0; z-index: 2;
    background: linear-gradient(180deg,#4b7be9,var(--ddc-accent));
    color:#fff; border-top-left-radius:12px; border-top-right-radius:12px;
    padding:.5rem .75rem; display:flex; align-items:center; gap:.5rem;
  }
  .lesson-toolbar .toolbar-title{
    font-weight:800; letter-spacing:.2px; font-size: .95rem;
  }
  .lesson-toolbar .btn{ border:0; }
  .lesson-toolbar .btn-light{ background:#ffffff; color:#0f172a; }
  .lesson-toolbar .btn-light.disabled,
  .lesson-toolbar .btn-light[aria-disabled="true"]{ opacity:.6; pointer-events:none; }

  /* Iframe + skeleton */
  .iframe-wrap{
    position:relative;
    overflow:hidden;                /* prevent tiny horizontal bleed */
    border-bottom-left-radius:12px; /* match card radius */
    border-bottom-right-radius:12px;
  }
  .responsive-iframe{
    width:100%;
    display:block;
    border:0;
    box-sizing:border-box;          /* include future padding safely */
  }
  .iframe-skeleton{
    position:absolute; inset:0; pointer-events:none;
    background:linear-gradient(90deg,#f5f7fb 0%,#eef2f9 50%,#f5f7fb 100%);
    background-size:400% 100%; animation:shimmer 1.4s ease-in-out infinite;
  }
  @keyframes shimmer{ 0%{background-position:0% 0} 100%{background-position:-200% 0} }

  /* Right list card */
  .unit-content-box .card-header{
    background:linear-gradient(180deg,#4b7be9,var(--ddc-accent));
    color:#fff; border-top-left-radius:12px; border-top-right-radius:12px;
  }
  .hover-effect:hover{ background:#f6f8fb; }
  .lesson-done{ background:#f9fffb; }

  /* Mobile bottom toolbar */
  .mobile-ctrl-bar{
    position:fixed; left:0; right:0; bottom:0; z-index:1030; background:#fff;
    border-top:1px solid var(--ddc-border); box-shadow:0 -8px 22px rgba(0,0,0,.05);
    padding:.5rem calc(env(safe-area-inset-right,0) + .75rem)
            calc(env(safe-area-inset-bottom,0) + .5rem)
            calc(env(safe-area-inset-left,0) + .75rem);
    display:flex; gap:.5rem;
  }
  .mobile-ctrl-bar .btn{ flex:1; }

  /* Make room for mobile bar when active */
  body.has-mobilebar{ padding-bottom:78px; }

  /* Bottom sheet for lessons list (mobile) */
  .lesson-sheet{
    position:fixed; left:0; right:0; bottom:-100%; z-index:1040; background:#fff;
    border-top-left-radius:16px; border-top-right-radius:16px;
    box-shadow:0 -20px 40px rgba(0,0,0,.16); transition:bottom .25s ease;
    max-height:75vh; display:flex; flex-direction:column; border:1px solid var(--ddc-border);
  }
  .lesson-sheet.show{ bottom:0; }
  .lesson-sheet .sheet-header{
    background:linear-gradient(180deg,#4b7be9,var(--ddc-accent)); color:#fff;
    padding:.75rem 1rem; border-top-left-radius:16px; border-top-right-radius:16px;
    display:flex; align-items:center; justify-content:space-between;
  }
  .lesson-sheet .sheet-body{ overflow:auto; }
  .sheet-backdrop{
    position:fixed; inset:0; background:rgba(0,0,0,.35); z-index:1039; display:none;
  }
  .sheet-backdrop.show{ display:block; }

  /* On mobile, hide the desktop right list and use bottom sheet instead */
  @media (max-width: 991.98px){
    .unit-conent-list{ display:none; }
  }

  /* XS phones: icon-only labels in mobile toolbar */
  @media (max-width: 380px){
    .mobile-ctrl-bar .btn span{ display:none; }
    .mobile-ctrl-bar .btn i{ margin:0 !important; }
  }

  /* last-resort guard against horizontal scroll from SCORM themes */
  html, body{ overflow-x:hidden; }
</style>

<?php
/* ====== Original inactivity + lesson/DB logic kept exactly ====== */
if ($role === 'learner') {
    echo '<script>
    const timeoutDuration = 60 * 60 * 1000; 
    let countdown; let timeout; let modalShown = false;
    function redirectToLogout(){ window.location.href = "courses/units/' . $_SESSION['course_id'] . '/' . $_SESSION['user_tab_language'] . '"; }
    function startTimeout(){
      if (!isLessonContentAvailable() && !modalShown){
        clearTimeout(timeout); timeout = setTimeout(displayLogoutConfirmation, timeoutDuration);
      }
    }
    function isLessonContentAvailable(){ const urlParams=new URLSearchParams(window.location.search); return urlParams.has("lesson_content"); }
    function displayLogoutConfirmation(){ startCountdown(); $("#logoutModal").modal("show"); modalShown=true; }
    document.addEventListener("visibilitychange", ()=>{ if (document.visibilityState==="visible") startTimeout(); });
    $(document).on("mousemove keydown touchstart touchmove", startTimeout);
    $(document).ready(()=>{ startTimeout(); });
    </script>';
}

if (isset($_GET['lesson_id'])) {
    $lesson_id = $_GET['lesson_id'];
    $course_id = $_GET['course_id'];
    $_SESSION['course_id_for_time_tracking'] = $course_id;
    $unit_name = $_GET['unit_name'];
    $language = $_SESSION['selected_language'];
    $unit_id = $_GET['unit_id'];
    $lessonContentQuery = "SELECT lesson_content,authoring_tool FROM lessons WHERE lesson_id = '$lesson_id' AND unit_language='$language'";
    $lessonContentResult = mysqli_query($conn, $lessonContentQuery);
    if ($lessonContentResult && mysqli_num_rows($lessonContentResult) > 0) {
        $lessonContentRow = mysqli_fetch_assoc($lessonContentResult);
        $lessonContentPath = $lessonContentRow['lesson_content'];
        $lessonAuthoringTool = $lessonContentRow['authoring_tool'];

        if ($lessonAuthoringTool === 'articulate') {
            if ($lessonContentPath === '') { $storyFilePath = "courses/no_path_found"; }
            else { $storyFilePath = "courses/{$lessonContentPath}/index_lms.html"; }
        } elseif ($lessonAuthoringTool === 'ispring') {
            if ($lessonContentPath === '') { $storyFilePath = "courses/no_path_found"; }
            else { $storyFilePath = "courses/{$lessonContentPath}/res/index.html"; }
        } else { $storyFilePath = "courses/no_path_found"; }

        $currentLessonId = $lesson_id;
        $userTabId = $_SESSION['user_tab_id'];
        $checkLastPlayedQuery = "SELECT * FROM last_played_lesson WHERE user_tab_id = ? AND unit_id = ?";
        $checkLastPlayedStmt = $conn->prepare($checkLastPlayedQuery);
        $checkLastPlayedStmt->bind_param("ii", $userTabId, $unit_id);
        $checkLastPlayedStmt->execute();
        $checkLastPlayedResult = $checkLastPlayedStmt->get_result();
        if ($checkLastPlayedResult && mysqli_num_rows($checkLastPlayedResult) > 0) {
            $updateLastPlayedQuery = "UPDATE last_played_lesson SET last_lesson_id = ? WHERE user_tab_id = ? AND unit_id = ?";
            $updateLastPlayedStmt = $conn->prepare($updateLastPlayedQuery);
            $updateLastPlayedStmt->bind_param("iii", $currentLessonId, $userTabId, $unit_id);
            $updateLastPlayedStmt->execute();
        } else {
            $insertLastPlayedQuery = "INSERT INTO last_played_lesson (user_tab_id, last_lesson_id, unit_id) VALUES (?, ?, ?)";
            $insertLastPlayedStmt = $conn->prepare($insertLastPlayedQuery);
            $insertLastPlayedStmt->bind_param("iii", $userTabId, $currentLessonId, $unit_id);
            $insertLastPlayedStmt->execute();
        }
    } else {
        echo '<div class="alert alert-danger" role="alert">
    <strong>Lesson Content Not Found</strong><br>
    Please visit the page later when the lesson content is available or Rechange the language <a href="home">Home</a>';
        echo '</div>';
        if ($role === 'learner') { header('Location: home'); exit(); }
        else { header('Location: admin_home.'); exit(); }
    }
}
$previous_lesson_id = null;
$next_lesson_id = null;
if (isset($_GET['unit_id'])) {
    $unit_id = $_GET['unit_id'];
    $course_id = $_GET['course_id'];
    $unitContentQuery = "SELECT * FROM lessons WHERE unit_id = ? AND unit_language = ?";
    $unitContentStmt = $conn->prepare($unitContentQuery);
    $unitContentStmt->bind_param("is", $unit_id, $language);
    $unitContentStmt->execute();
    $unitContentResult = $unitContentStmt->get_result();
}
$prevLessonQuery = "SELECT lesson_id FROM lessons WHERE unit_id = ? AND unit_language = ? AND lesson_id < ? ORDER BY lesson_id DESC LIMIT 1";
$prevLessonStmt = $conn->prepare($prevLessonQuery);
$prevLessonStmt->bind_param("isi", $unit_id, $language, $lesson_id);
$prevLessonStmt->execute();
$prevLessonResult = $prevLessonStmt->get_result();
if ($prevLessonResult && mysqli_num_rows($prevLessonResult) > 0) {
    $prevLessonRow = mysqli_fetch_assoc($prevLessonResult);
    $previous_lesson_id = $prevLessonRow['lesson_id'];
}
$nextLessonQuery = "SELECT lesson_id FROM lessons WHERE unit_id = ? AND unit_language = ? AND lesson_id > ? ORDER BY lesson_id ASC LIMIT 1";
$nextLessonStmt = $conn->prepare($nextLessonQuery);
$nextLessonStmt->bind_param("isi", $unit_id, $language, $lesson_id);
$nextLessonStmt->execute();
$nextLessonResult = $nextLessonStmt->get_result();
if ($nextLessonResult && mysqli_num_rows($nextLessonResult) > 0) {
    $nextLessonRow = mysqli_fetch_assoc($nextLessonResult);
    $next_lesson_id = $nextLessonRow['lesson_id'];
}
function getCompletionStatus($lesson_id, $user_tab_id, $conn){
    $completion_status = "";
    $query = "SELECT completion_status FROM lesson_completion WHERE lesson_id = ? AND user_tab_id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("ii", $lesson_id, $user_tab_id);
    $stmt->execute();
    $stmt->bind_result($completion_status);
    if ($stmt->fetch()) { return $completion_status; }
    return null;
}
$_SESSION['back_to'] = 'courses/unit_content/' . $unit_id . '/' . $course_id . '/' . $unit_name . '/' . $language;
?>
<html>
<body oncontextmenu="return false" onkeydown="return false;" onmousedown="return false;">
<?php include_once("../includes/navbar.php"); ?>

<div class="container-fluid mt-0 iframe-main-parent bg-none px-0 px-lg-5 px-xl-5">
  <div class="p-0 p-md-3 p-lg-3 p-xl-3">
    <div class="row w-100 m-0 justify-content-center">
      <!-- Column wrapper (NO container/row on this element) -->
      <div id="iframeContainer" class="col-12 col-lg-8 px-0">

        <!-- Card holds toolbar + iframe -->
        <div class="card card-iframe m-0">

          <!-- DESKTOP toolbar (sticky inside card) -->
          <div id="desktopToolbar" class="lesson-toolbar d-none d-lg-flex" role="toolbar" aria-label="Lesson controls">
            <!-- Left: Prev/Next -->
            <div class="btn-group me-2" role="group" aria-label="Prev Next">
              <?php if ($previous_lesson_id !== null): ?>
                <a class="btn btn-light d-flex align-items-center" href="courses/lesson_content/<?php echo $previous_lesson_id; ?>/<?php echo $unit_id; ?>/<?php echo urlencode($unit_name); ?>/<?php echo $language; ?>/<?php echo $course_id; ?>">
                  <i class="bi bi-arrow-left-circle me-2"></i><span>Previous</span>
                </a>
              <?php else: ?>
                <button class="btn btn-light disabled d-flex align-items-center" type="button" aria-disabled="true">
                  <i class="bi bi-arrow-left-circle me-2"></i><span>Previous</span>
                </button>
              <?php endif; ?>

              <?php if ($next_lesson_id !== null): ?>
                <a class="btn btn-light d-flex align-items-center" href="courses/lesson_content/<?php echo $next_lesson_id; ?>/<?php echo $unit_id; ?>/<?php echo urlencode($unit_name); ?>/<?php echo $language; ?>/<?php echo $course_id; ?>">
                  <span>Next</span><i class="bi bi-arrow-right-circle ms-2"></i>
                </a>
              <?php else: ?>
                <button class="btn btn-light disabled d-flex align-items-center" type="button" aria-disabled="true">
                  <span>Next</span><i class="bi bi-arrow-right-circle ms-2"></i>
                </button>
              <?php endif; ?>
            </div>

            <!-- Title -->
            <div class="toolbar-title text-truncate me-auto" title="<?php echo htmlspecialchars($unit_name); ?>">
              <?php echo htmlspecialchars($unit_name); ?>
            </div>

            <!-- Right: Result / Toggle List / Fullscreen -->
            <div class="btn-group" role="group" aria-label="Actions">
              <a id="viewTestDetailsLink" href="courses/test-details" class="btn btn-success d-flex align-items-center">
                <i class="bi bi-clipboard-data me-2"></i><span>Result</span>
              </a>
              <button id="toggleListBtn" class="btn btn-primary d-flex align-items-center" aria-controls="unitContentList" aria-expanded="true">
                <i class="bi bi-layout-sidebar-inset me-2"></i><span>Toggle List</span>
              </button>
              <button id="fullscreenButton" class="btn btn-primary d-flex align-items-center">
                <i class="bi bi-arrows-expand me-2"></i><span>Full Screen</span>
              </button>
            </div>
          </div>

          <!-- Iframe -->
          <div class="iframe-wrap">
            <iframe id="lessonIframe" class="responsive-iframe"
                    src="<?php echo $storyFilePath; ?>"
                    frameborder="0" scrolling="auto"
                    allowfullscreen webkitallowfullscreen mozallowfullscreen allow="fullscreen"
                    style="margin:0!important;padding:0!important"></iframe>
            <div id="iframeSkeleton" class="iframe-skeleton" aria-hidden="true"></div>
          </div>
        </div>
      </div>

      <!-- Right: Unit Content List (desktop) -->
      <div class="unit-conent-list col-lg-4">
        <div id="unitContentList" class="fs-6 card mt-2 unit-content-box">
          <div class="card-header unit-list-content resp-text-sub-head fw-bold">
            <?php echo $unit_name; ?>
          </div>
          <div class="card-body p-0">
            <?php
            $number = 0;
            $currentlyPlayingLessonHasReport = false;
            while ($contentRow = mysqli_fetch_assoc($unitContentResult)) {
              $number++;
              $lesson_id_comp = $contentRow['lesson_id'];
              $completion_status = getCompletionStatus($lesson_id_comp, $_SESSION['user_tab_id'], $conn);
              $lessonClass = ($completion_status === "completed" || $completion_status === "passed") ? 'lesson-done' : '';
              $isPlayingLesson = ($lesson_id == $lesson_id_comp);
              $report_to_lms = $contentRow['report_to_lms'];
              if ($isPlayingLesson && $report_to_lms === 1) { $currentlyPlayingLessonHasReport = true; }
              $link = "courses/lesson_content/" . $contentRow['lesson_id'] . "/" . $unit_id . "/" . urlencode($unit_name) . "/" . $language . "/" . $course_id;
            ?>
              <a href="<?php echo $link; ?>" class="text-decoration-none">
                <div class="d-flex <?php echo $lessonClass; ?> justify-content-between align-items-center my-0 hover-effect p-3">
                  <div class="d-flex lesson-names align-items-center flex-grow-1">
                    <span class="text-primary resp-text-sub-head fw-bold me-4"><?php echo str_pad($number, 2, '0', STR_PAD_LEFT); ?>.</span>
                    <?php if ($lessonClass): ?>
                      <i class="bi bi-check-circle text-success fs-5 me-3"></i>
                    <?php else: ?>
                      <i class="bi bi-book fs-5 me-3"></i>
                    <?php endif; ?>
                    <span class="fw-bold resp-text-sub-head text-secondary<?php if ($language === 'urdu' || $language === 'arabic') echo ' fs-6'; ?>">
                      <?php echo htmlspecialchars($contentRow['lesson_name']); ?>
                    </span>
                  </div>
                  <div class="fs-lg-4">
                    <?php if ($isPlayingLesson): ?>
                      <i class="bi bi-pause-circle text-primary fs-3"></i>
                    <?php else: ?>
                      <i class="bi bi-play-circle text-primary fs-3"></i>
                    <?php endif; ?>
                  </div>
                </div>
              </a>
              <hr class="my-0">
            <?php } ?>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- ===== Mobile bottom toolbar ===== -->
<div id="mobileCtrlBar" class="mobile-ctrl-bar d-lg-none" role="toolbar" aria-label="Lesson controls">
  <?php if ($previous_lesson_id !== null): ?>
    <a class="btn btn-light d-flex align-items-center justify-content-center"
       href="courses/lesson_content/<?php echo $previous_lesson_id; ?>/<?php echo $unit_id; ?>/<?php echo urlencode($unit_name); ?>/<?php echo $language; ?>/<?php echo $course_id; ?>">
      <i class="bi bi-chevron-left me-1"></i><span>Prev</span>
    </a>
  <?php else: ?>
    <button class="btn btn-light d-flex align-items-center justify-content-center" type="button" disabled aria-disabled="true">
      <i class="bi bi-chevron-left me-1"></i><span>Prev</span>
    </button>
  <?php endif; ?>

  <button id="mobileLessonsBtn" class="btn btn-primary d-flex align-items-center justify-content-center" aria-controls="mobileLessonSheet" aria-expanded="false">
    <i class="bi bi-list me-1"></i><span>Lessons</span>
  </button>

  <a id="viewTestDetailsLinkMobile" href="courses/test-details" class="btn btn-success d-flex align-items-center justify-content-center">
    <i class="bi bi-clipboard-data me-1"></i><span>Result</span>
  </a>

  <button id="fullscreenButtonMobile" class="btn btn-primary d-flex align-items-center justify-content-center">
    <i class="bi bi-arrows-fullscreen me-1"></i><span>Full</span>
  </button>

  <?php if ($next_lesson_id !== null): ?>
    <a class="btn btn-light d-flex align-items-center justify-content-center"
       href="courses/lesson_content/<?php echo $next_lesson_id; ?>/<?php echo $unit_id; ?>/<?php echo urlencode($unit_name); ?>/<?php echo $language; ?>/<?php echo $course_id; ?>">
      <span>Next</span><i class="bi bi-chevron-right ms-1"></i>
    </a>
  <?php else: ?>
    <button class="btn btn-light d-flex align-items-center justify-content-center" type="button" disabled aria-disabled="true">
      <span>Next</span><i class="bi bi-chevron-right ms-1"></i>
    </button>
  <?php endif; ?>
</div>

<!-- Mobile lessons bottom sheet (reusing desktop list node) -->
<div id="sheetBackdrop" class="sheet-backdrop d-lg-none"></div>
<div id="mobileLessonSheet" class="lesson-sheet d-lg-none" role="dialog" aria-modal="true" aria-labelledby="sheetTitle" aria-hidden="true">
  <div class="sheet-header">
    <strong id="sheetTitle"><?php echo htmlspecialchars($unit_name ?? ''); ?></strong>
    <button id="closeSheetBtn" class="btn btn-light btn-sm" aria-label="Close"><i class="bi bi-x-lg"></i></button>
  </div>
  <div id="mobileSheetInner" class="sheet-body"></div>
</div>

<?php
/* ===== SCORM API & tracking (unchanged) ===== */
if ($role === 'learner') {
if ($currentlyPlayingLessonHasReport) {
?>
<script>
var SCORM_API = {
  initialized:false, data:{}, uniqueInteractionIds:new Set(),
  LMSInitialize:function(){ this.initialized=true; return "true"; },
  LMSFinish:function(){ this.initialized=false; return "true"; },
  LMSGetValue:function(k){ return this.data[k] || ""; },
  LMSSetValue:function(key,value){
    this.data[key]=value;
    if(!this.data.interactions){ this.data.interactions={}; }
    const m=key.match(/^cmi\.interactions\.(\d+)\.(.+)$/);
    if(m){
      const field=m[2];
      if(field==="id"){
        this.currentInteractionId=value;
        if(!this.data.interactions[this.currentInteractionId]) this.data.interactions[this.currentInteractionId]={};
        this.data.interactions[this.currentInteractionId].interaction_id=value;
        this.uniqueInteractionIds.add(value);
        return "true";
      }
      if(this.currentInteractionId){
        const it=this.data.interactions[this.currentInteractionId];
        switch(field){
          case "student_response": it.selected=value; break;
          case "correct_responses.0.pattern": it.correct=value; break;
          case "result": it.result=value; break;
          case "weighting": it.weighting=value; break;
          case "latency": it.latency=value; break;
          case "objectives.0.id": it.objective_id=value; break;
          case "description": it.question_text=value; break;
          case "time":
          case "timestamp": it.time=value; break;
          default: it[field]=value;
        }
        return "true";
      }
    }
    return "true";
  },
  LMSCommit:function(){
    const s=this.data['cmi.core.lesson_status']||"unknown";
    if (!["completed","passed"].includes((s||"").toLowerCase())) return "true";
    const interactions=Object.values(this.data.interactions||{});
    const total=this.uniqueInteractionIds.size;
    let correct=0; for(const i of interactions) if(i.result==="correct") correct++;
    const payload={completionStatus:s,lesson_id:<?php echo $lesson_id; ?>,unit_id:<?php echo $unit_id; ?>,totalQuestions:total,correctAnswers:correct,interactions:interactions};
    $.ajax({ type:"POST", url:"courses/progress.php", data:JSON.stringify(payload), contentType:"application/json" });
    return "true";
  },
  LMSGetLastError:function(){ return "0"; },
  LMSGetErrorString:function(){ return "No error"; },
  LMSGetDiagnostic:function(){ return "No diagnostic"; }
};
window.API = SCORM_API;
</script>
<?php } ?>
<script>
  /* Fullscreen (desktop header) */
  (function(){
    const iframeEl = document.getElementById('lessonIframe');
    const btn = document.getElementById('fullscreenButton');
    btn?.addEventListener('click', ()=>{
      if (iframeEl.requestFullscreen) iframeEl.requestFullscreen();
      else if (iframeEl.webkitRequestFullscreen) iframeEl.webkitRequestFullscreen();
      else if (iframeEl.mozRequestFullScreen) iframeEl.mozRequestFullScreen();
      else if (iframeEl.msRequestFullscreen) iframeEl.msRequestFullscreen();
    });
  })();

  /* Remove <script type="text/javascript"> nodes (as in your original) */
  (function removeScriptElements(type){
    var scripts = document.querySelectorAll('script[type="' + type + '"]');
    scripts.forEach(s => s.parentNode.removeChild(s));
  })("text/javascript");

  /* Desktop: Toggle right list visibility */
  (function(){
    const btn = document.getElementById('toggleListBtn');
    if (!btn) return;
    const list = document.getElementById('unitContentList');
    const cont = document.getElementById('iframeContainer');
    btn.addEventListener('click', ()=>{
      const isHidden = getComputedStyle(list).display === 'none';
      list.style.display = isHidden ? 'block' : 'none';
      cont.classList.toggle('col-lg-10', !isHidden);
      cont.classList.toggle('col-lg-8',  isHidden);
      btn.setAttribute('aria-expanded', isHidden ? 'true':'false');
      fitViewport(); /* re-fit iframe height */
    });
  })();

  /* Fit iframe to viewport: subtract navbar + desktop toolbar + (mobile bar when active) */
  const fitViewport = (function(){
    const iframe = document.getElementById('lessonIframe');
    return function(){
      if (!iframe) return;
      const nav = document.getElementById('mainNavigation') || document.querySelector('.navbar');
      const toolbar = document.getElementById('desktopToolbar');
      const mobileBar = document.getElementById('mobileCtrlBar');

      const top = (nav ? nav.getBoundingClientRect().height : 0)
                + (window.matchMedia('(min-width: 992px)').matches && toolbar ? toolbar.getBoundingClientRect().height : 0);
      const bottom = window.matchMedia('(max-width: 991.98px)').matches
                ? (mobileBar ? mobileBar.getBoundingClientRect().height : 0) : 0;

      const h = Math.max(240, Math.floor(window.innerHeight - top - bottom - 16));
      iframe.style.height = h + 'px';
    }
  })();

  /* Skeleton off when iframe loaded */
  (function(){
    const iframe = document.getElementById('lessonIframe');
    const skeleton = document.getElementById('iframeSkeleton');
    iframe.addEventListener('load', ()=>{ if (skeleton) skeleton.style.display='none'; }, {once:true});
  })();

  /* Refit on load/resize/orientation */
  window.addEventListener('load', fitViewport);
  window.addEventListener('resize', fitViewport);
  window.addEventListener('orientationchange', ()=> setTimeout(fitViewport, 250));

  /* Body padding for mobile bar */
  (function(){
    function setPad(){
      document.body.classList.toggle('has-mobilebar', window.matchMedia('(max-width: 991.98px)').matches);
      fitViewport();
    }
    setPad();
    window.matchMedia('(max-width: 991.98px)').addEventListener('change', setPad);
  })();

  /* Mobile bottom sheet (reuse desktop list) */
  (function(){
    const mq = window.matchMedia('(max-width: 991.98px)');
    const listEl = document.getElementById('unitContentList');
    const desktopCol = document.querySelector('.unit-conent-list');
    const placeholder = document.createElement('div'); placeholder.id='unitListPlaceholder';
    const sheet = document.getElementById('mobileLessonSheet');
    const sheetInner = document.getElementById('mobileSheetInner');
    const backdrop = document.getElementById('sheetBackdrop');
    const openBtn = document.getElementById('mobileLessonsBtn');
    const closeBtn = document.getElementById('closeSheetBtn');

    function toMobile(){
      if (!listEl || !sheetInner) return;
      if (!sheetInner.contains(listEl)) {
        if (desktopCol && !desktopCol.contains(placeholder)) desktopCol.insertBefore(placeholder, desktopCol.firstChild);
        sheetInner.appendChild(listEl);
      }
    }
    function toDesktop(){
      if (!listEl || !desktopCol) return;
      if (placeholder && placeholder.parentNode && !desktopCol.contains(listEl)) {
        desktopCol.insertBefore(listEl, placeholder);
        placeholder.remove();
      }
      hideSheet();
    }
    function showSheet(){ sheet.classList.add('show'); backdrop.classList.add('show'); sheet.setAttribute('aria-hidden','false'); openBtn?.setAttribute('aria-expanded','true'); }
    function hideSheet(){ sheet.classList.remove('show'); backdrop.classList.remove('show'); sheet.setAttribute('aria-hidden','true'); openBtn?.setAttribute('aria-expanded','false'); }

    openBtn?.addEventListener('click', ()=>{ toMobile(); showSheet(); });
    closeBtn?.addEventListener('click', hideSheet);
    backdrop?.addEventListener('click', hideSheet);

    function handleMatch(e){ e.matches ? toMobile() : toDesktop(); }
    mq.addEventListener('change', handleMatch); handleMatch(mq);
  })();

  /* Mobile fullscreen */
  (function(){
    const iframe = document.getElementById('lessonIframe');
    document.getElementById('fullscreenButtonMobile')?.addEventListener('click', ()=>{
      if (iframe.requestFullscreen) iframe.requestFullscreen();
      else if (iframe.webkitRequestFullscreen) iframe.webkitRequestFullscreen();
      else if (iframe.mozRequestFullScreen) iframe.mozRequestFullScreen();
      else if (iframe.msRequestFullscreen) iframe.msRequestFullscreen();
    });
  })();
</script>
<?php } else { ?>
<script>
  /* Admin/others: keep fullscreen on desktop button */
  (function(){
    const iframeEl = document.getElementById('lessonIframe');
    document.getElementById('fullscreenButton')?.addEventListener('click', ()=>{
      if (iframeEl.requestFullscreen) iframeEl.requestFullscreen();
      else if (iframeEl.webkitRequestFullscreen) iframeEl.webkitRequestFullscreen();
      else if (iframeEl.mozRequestFullScreen) iframeEl.mozRequestFullScreen();
      else if (iframeEl.msRequestFullscreen) iframeEl.msRequestFullscreen();
    });
  })();
</script>
<?php } ?>

<?php
/* Tracking unchanged */
$sql = "SELECT status FROM completed_courses WHERE user_tab_id = ? AND course_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ii", $_SESSION['user_tab_id'], $_SESSION['course_id_for_time_tracking']);
$stmt->execute();
$result = $stmt->get_result(); 
if ($result->num_rows == 0) { ?>
<script>
function updateTime(){
  $.ajax({ url:"courses/track_time.php", method:"POST",
    success:function(){}, error:function(){ console.error("Request failed."); }});
}
setInterval(updateTime, 3 * 60 * 1000);
</script>
<?php } ?>

<?php include('../includes/footer.php'); ?>
</body>
</html>

<!-- Original commented modal/countdown preserved in your codebase -->
