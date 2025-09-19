<?php
session_start();
include_once("../includes/disable_cache.php");
include_once("../includes/head.php");
include_once("../includes/authentication.php");
?>
<link rel="stylesheet" href="assets/css/lesson_content.css">
</head>
<style>
</style>
<?php
if ($role === 'learner') {
    echo '<script>
    const timeoutDuration = 60 * 60 * 1000; 
    let countdown;
    let timeout;
    let modalShown = false;
     function redirectToLogout() {
        window.location.href = "courses/units/' . $_SESSION['course_id'] . '/' . $_SESSION['user_tab_language'] . '";
    }
    function startTimeout() {
        if (!isLessonContentAvailable() && !modalShown) {
            clearTimeout(timeout);
            timeout = setTimeout(displayLogoutConfirmation, timeoutDuration);
        }
    }
    function isLessonContentAvailable() {
        const urlParams = new URLSearchParams(window.location.search);
        return urlParams.has("lesson_content");
    }
    function displayLogoutConfirmation() {
        startCountdown();
        $("#logoutModal").modal("show");
        modalShown = true;
    }
    // Handle page visibility changes
    document.addEventListener("visibilitychange", function() {
        if (document.visibilityState === "visible") {
            // Page is visible, restart the timeout
            startTimeout();
        }
    });
    // Initial setup
    $(document).on("mousemove keydown touchstart touchmove", startTimeout);
    $(document).ready(function () {
        startTimeout();
    });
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
            if ($lessonContentPath === '') {
                $storyFilePath = "courses/no_path_found";
            } else {
                $storyFilePath = "courses/{$lessonContentPath}/index_lms.html";
            }
        } elseif ($lessonAuthoringTool === 'ispring') {
            if ($lessonContentPath === '') {
                $storyFilePath = "courses/no_path_found";
            } else {
                $storyFilePath = "courses/{$lessonContentPath}/res/index.html";
            }
        } else {
            $storyFilePath = "courses/no_path_found";
        }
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
// include('../includes/language.php');
echo '</div>';
// Check the user's role and redirect accordingly
if ($role === 'learner') {
    header('Location: home'); // Redirect learners to home.php
    exit();
} else {
    header('Location: admin_home.'); // Redirect others to admin_home.php
    exit();
}


    }
}
$previous_lesson_id = null;
$next_lesson_id = null;
if (isset($_GET['unit_id'])) {
    $unit_id = $_GET['unit_id'];
    $course_id = $_GET['course_id'];
    // Filter the unit content by language
    $unitContentQuery = "SELECT * FROM lessons WHERE unit_id = ? AND unit_language = ?";
    $unitContentStmt = $conn->prepare($unitContentQuery);
    $unitContentStmt->bind_param("is", $unit_id, $language);
    $unitContentStmt->execute();
    $unitContentResult = $unitContentStmt->get_result();
}
// Fetch the previous lesson ID
$prevLessonQuery = "SELECT lesson_id FROM lessons WHERE unit_id = ? AND unit_language = ? AND lesson_id < ? ORDER BY lesson_id DESC LIMIT 1";
$prevLessonStmt = $conn->prepare($prevLessonQuery);
$prevLessonStmt->bind_param("isi", $unit_id, $language, $lesson_id);
$prevLessonStmt->execute();
$prevLessonResult = $prevLessonStmt->get_result();

if ($prevLessonResult && mysqli_num_rows($prevLessonResult) > 0) {
    $prevLessonRow = mysqli_fetch_assoc($prevLessonResult);
    $previous_lesson_id = $prevLessonRow['lesson_id'];
}
// Fetch the next lesson ID
$nextLessonQuery = "SELECT lesson_id FROM lessons WHERE unit_id = ? AND unit_language = ? AND lesson_id > ? ORDER BY lesson_id ASC LIMIT 1";
$nextLessonStmt = $conn->prepare($nextLessonQuery);
$nextLessonStmt->bind_param("isi", $unit_id, $language, $lesson_id);
$nextLessonStmt->execute();
$nextLessonResult = $nextLessonStmt->get_result();
if ($nextLessonResult && mysqli_num_rows($nextLessonResult) > 0) {
    $nextLessonRow = mysqli_fetch_assoc($nextLessonResult);
    $next_lesson_id = $nextLessonRow['lesson_id'];
}
// Function to get completion status for a lesson
function getCompletionStatus($lesson_id, $user_tab_id, $conn)
{
    $completion_status = "";
    $query = "SELECT completion_status FROM lesson_completion WHERE lesson_id = ? AND user_tab_id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("ii", $lesson_id, $user_tab_id);
    $stmt->execute();
    $stmt->bind_result($completion_status);
    if ($stmt->fetch()) {
        return $completion_status;
    }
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
            <!-- Iframe Container -->
  <div id="iframeContainer" class="bg-none card-iframe card container-fluid p-0 m-0 d-flex justify-content-center flex-direction-row row col-lg-8">
    <iframe class="responsive-iframe card-body" src="<?php echo $storyFilePath; ?>" frameborder="0" scrolling="auto" style="margin: 0 !important; padding: 0 !important">
    </iframe>

    <div class="card-head d-flex justify-content-between align-items-center p-2 px-4 web-color">
        <!-- Left Side: Previous and Continue Buttons -->
        <div class="d-flex">
            <?php if ($previous_lesson_id !== null): ?>
                <a class="btn btn-primary d-flex align-items-center me-2" href="courses/lesson_content/<?php echo $previous_lesson_id; ?>/<?php echo $unit_id; ?>/<?php echo urlencode($unit_name); ?>/<?php echo $language; ?>/<?php echo $course_id; ?>">
                    <i class="fas fa-arrow-circle-left me-2"></i> <span>Previous</span>
                </a>
            <?php endif; ?>
            <?php if ($next_lesson_id !== null): ?>
                <a class="btn btn-primary d-flex align-items-center" href="courses/lesson_content/<?php echo $next_lesson_id; ?>/<?php echo $unit_id; ?>/<?php echo urlencode($unit_name); ?>/<?php echo $language; ?>/<?php echo $course_id; ?>">
                   <span>Continue </span><i class="fas fa-arrow-circle-right ms-2"></i>
                </a>
            <?php endif; ?>
        </div>

        <!-- Right Side: Fullscreen and Toggle List Buttons -->
        <div class="d-flex">
            <button id="fullscreenButton" class="btn btn-primary d-flex align-items-center me-2">
                <i class="fas fa-expand me-2"></i><span>Full Screen</span>
            </button>
            <button id="toggleListBtn" class="btn btn-primary d-flex align-items-center">
                <i class="fas fa-list me-2"></i><span>Switch To Semi Screen</span>
            </button>
        </div>
    </div>
</div>



            <!-- Unit Content List -->
            <div class="unit-conent-list col-lg-4">
                <!-- Toggle Button to show/hide the list -->
                

                <!-- Right side box showing the content of the unit -->
                <div id="unitContentList" class="fs-6 card mt-2 unit-content-box">
                    <div class="card-header unit-list-content resp-text-sub-head fw-bold web-color text-white">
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
                            $lessonClass = '';

                            if ($completion_status === "completed" || $completion_status === "passed") {
                                $lessonClass = 'lesson-done';
                            }
                            $isPlayingLesson = $lesson_id == $lesson_id_comp;
                            $report_to_lms = $contentRow['report_to_lms'];

                            if ($isPlayingLesson && $report_to_lms === 1) {
                                $currentlyPlayingLessonHasReport = true;
                            }

                            $link = "courses/lesson_content/" . $contentRow['lesson_id'] . "/" . $unit_id . "/" . urlencode($unit_name) . "/" . $language . "/" . $course_id;
                        ?>
                        <a href="<?php echo $link; ?>" class="text-decoration-none">
                            <div class="d-flex  <?php echo $lessonClass; ?> justify-content-between align-items-center my-0 hover-effect p-3">
                                <div class="d-flex  lesson-names align-items-center flex-grow-1">
                                    <span class="text-primary resp-text-sub-head fw-bold me-4">
                                        <?php echo str_pad($number, 2, '0', STR_PAD_LEFT); ?>.
                                    </span>
                                    <?php if ($completion_status === "completed" || $completion_status === "passed"): ?>
                                        <i class="fas fs-5 fa-check-circle text-success fa-lg me-3"></i>
                                    <?php else: ?>
                                        <i class="fas resp-text-sub-head fa-book me-3 fa-lg"></i>
                                    <?php endif; ?>
                                    <span class="fw-bold resp-text-sub-head text-secondary<?php if ($language === 'urdu' || $language === 'arabic') {
                                        echo ' fs-6';
                                    } ?>">
                                        <?php echo htmlspecialchars($contentRow['lesson_name']); ?>
                                    </span>
                                </div>
                                <div class="fs-lg-4">
                                    <?php if ($isPlayingLesson): ?>
                                        <i class="fas fs-2 resp-text-sub-head fa-pause-circle text-primary fa-lg"></i>
                                    <?php else: ?>
                                        <i class="fas fs-2  resp-text-sub-head fa-play-circle text-primary fa-lg"></i>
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






       

    <?php

if ($currentlyPlayingLessonHasReport) {
    // echo "hasReportToLMS: " . ($currentlyPlayingLessonHasReport ? "true" : "false");
?>

    <script type="text/javascript">
        "undefined" == typeof SCORM_DATA && (SCORM_DATA = {}), SCORM_DATA_OBJ = { suspend_data: SCORM_DATA.suspend_data, lesson_location: SCORM_DATA.lesson_location, objectives: SCORM_DATA.objectives, lesson_status: SCORM_DATA.lesson_status, d_portal: SCORM_DATA.d_portal, score: SCORM_DATA.score, entry: SCORM_DATA.entry }; try { var TEST = !0 } catch (e) { var TEST = !1 } window.API = API; var voltile = "", voltile2 = ""; function API() { } function LMSInitialize(t) { voltile2 = voltile = "", custom_InitError(), custom_CurrentState = -1, cmi = new custom_Cmi; try { return_value = custom_Initialize(t) } catch (t) { custom_err(t) } return return_value } function LMSFinish(t) { custom_InitError(); try { return_value = custom_Finish(t) } catch (t) { custom_err(t) } return return_value } function LMSGetValue(t) { if (TEST && window.console && custom_InitError(), return_value = custom_GetValues(t), TEST && window.console) return return_value } function LMSSetValue(t, e) { return TEST && window.console && custom_InitError(), return_value = custom_SetValues(t, e), TEST && window.console && "cmi.suspend_data" === t, return_value } function LMSCommit(t) { if (void 0 === t && (t = ""), TEST && window.console && custom_InitError(), return_value = custom_Commit(t), TEST && window.console) return return_value } function LMSGetLastError() { return custom_ErrorNumber } function LMSGetErrorString(t) { return custom_GetErrorString(t) } function LMSGetDiagnostic(t) { if (TEST && window.console) return "" == t ? custom_ErrorDiagnostic : custom_GetDiagnostic(t) } function custom_Initialize(t) { if (return_value = "false", "" != t) throw new custom_Error("201", "Non-Empty parameter"); if (-1 != custom_CurrentState & 1 != custom_CurrentState) throw new custom_Error("101", "LMS not initialized"); return custom_CurrentState = 0, return_value = "true", SCORM_DATA_OBJ.objectives && $.each(SCORM_DATA_OBJ.objectives, function (t, e) { var r = new objectivesObject; r.id.value = e.id, r.status.value = e.status, r.score.raw.value = e.score.raw, r.score.min.value = e.score.min, r.score.max.value = e.score.max, cmi.objectives.push(r) }), return_value } function custom_Finish(t) { if (return_value = "false", "" != t) throw new custom_Error("201", "Non-Empty parameter"); if (0 != custom_CurrentState && 1 != custom_CurrentState) throw new custom_Error("301", "LMS not initialized"); switch (SCORM_DATA_OBJ.lesson_status || (SCORM_DATA_OBJ.masteryscore ? cmi.core.score.raw.get() < SCORM_DATA_OBJ.masteryscore ? (SCORM_DATA_OBJ.lesson_status = "failed", cmi.core.lesson_status.set("failed")) : (SCORM_DATA_OBJ.lesson_status = "passed", cmi.core.lesson_status.set("passed")) : (SCORM_DATA_OBJ.lesson_status = "completed", cmi.core.lesson_status.set("completed"))), SCORM_DATA_OBJ.scorm_exit) { case "time-out": SCORM_DATA_OBJ.entry = ""; break; case "suspend": SCORM_DATA_OBJ.entry = "resume"; break; case "logout": case "": default: SCORM_DATA_OBJ.entry = "" }return SCORM_DATA_OBJ.session_time && "" != SCORM_DATA_OBJ.session_time && (SCORM_DATA_OBJ.total_time = SCORM_DATA_OBJ.session_time), custom_Commit("finish"), custom_CurrentState = 1, return_value = "true", return_value } function custom_GetValues(property) { var return_value = ""; try { checkState(), property = checkParameter(property), eval("return_value = " + property + ".get()") } catch (e) { custom_err(e) } return return_value } function custom_SetValues(property, value) { var return_value = "false"; try { checkState(), property = checkParameter(property), eval("return_value = " + property + ".set(value)") } catch (e) { custom_err(e) } return return_value } function custom_Commit(t) { var e = "false"; if ("" != t && "finish" != t) return custom_err(new custom_Error("201", "Non-Empty parameter")), e; try { checkState(), SCORM_DATA_OBJ.credit = cmi.core.credit.get(), SCORM_DATA_OBJ.interactions = new Array; for (var r = 0; r < cmi.interactions.length; r++) { SCORM_DATA_OBJ.interactions[r] = { id: cmi.interactions[r].id.value, latency: cmi.interactions[r].latency.value, result: cmi.interactions[r].result.value, student_response: cmi.interactions[r].student_response.value, time: cmi.interactions[r].time.value, type: cmi.interactions[r].type.value, weighting: cmi.interactions[r].weighting.value }, SCORM_DATA_OBJ.interactions[r].correct_responses = new Array; for (var n = 0; n < cmi.interactions[r].correct_responses.length; n++)SCORM_DATA_OBJ.interactions[r].correct_responses[n] = { pattern: cmi.interactions[r].correct_responses[n].pattern.value } } SCORM_DATA_OBJ.objectives = new Array; for (r = 0; r < cmi.objectives.length; r++)SCORM_DATA_OBJ.objectives[r] = { id: cmi.objectives[r].id.value, score: { min: cmi.objectives[r].score.min.value, max: cmi.objectives[r].score.max.value, raw: cmi.objectives[r].score.raw.value }, status: cmi.objectives[r].status.value }; var i = SCORM_DATA_OBJ; "finish" != t && (SCORM_DATA_OBJ.total_time = null), scorm_receiver(i), e = "true" } catch (t) { custom_err(t) } return e } function custom_GetErrorString(t) { var e = new Array; return e[0] = "No Error", e[101] = "General exception", e[201] = "Invalid argument error", e[202] = "Element cannot have children", e[203] = "Element not an array - cannot have count", e[301] = "Not initialized", e[401] = "Not implemented error", e[402] = "Invalid set value, element is a keyword", e[403] = "Element is read only", e[404] = "Element is write only", e[405] = "Incorrect Data Type", "" == t ? "" : void 0 === e[t] ? e[0] : e[t] } function custom_GetDiagnostic(t) { var e = new Array; return e[0] = "Succesful operation. There were no errors", e[101] = "A general fault occured - General exception", e[201] = "You cannot set such value - Invalid argument error", e[202] = "This element cannot have children - Element cannot have children", e[203] = "This element is not an array - Element not an array - cannot have count", e[301] = "System has to be initialized - Not initialized", e[401] = "This property is not implemented - Not implemented error", e[402] = "You cannot set a value to a keyword - Invalid set value, element is a keyword", e[403] = "You can only read this element's value - Element is read only", e[404] = "You can only write this element's value - Element is write only", e[405] = "You cannot set this element to this value - Incorrect Data Type", "" == t && (t = custom_ErrorNumber), e[t] } function checkState() { if (0 != custom_CurrentState) throw new custom_Error("301") } function checkParameter(property) { if (str = property, str_split = property.split("."), !isNaN(parseInt(str_split[2]))) { if (k = 3, str = str_split[0] + "." + str_split[1] + "[" + str_split[2] + "]", "undefined" == eval("typeof " + str_split[0] + "." + str_split[1])) throw new custom_Error("201"); if (voltile = str_split[2], !eval(str)) { var current_length = eval(str_split[0] + "." + str_split[1] + ".length"); if (str_split[2] > current_length) throw new custom_Error("201"); eval(str + "= new " + str_split[1] + "Object()") } if (!isNaN(parseInt(str_split[4]))) { if ("undefined" == eval("typeof " + str + "." + str_split[3])) throw new custom_Error("201"); voltile2 = str_split[4]; var current_length = eval(str + "." + str_split[3] + ".length"); if (str += "." + str_split[3] + "[" + str_split[4] + "]", str_split[4] > current_length) throw new custom_Error("201"); eval(str + "= new " + str_split[3] + "Object()"), k = 5 } for (var i = k; i < str_split.length; i++)str += "." + str_split[i]; property = str } str_split = property.split("."); for (var temp_str = str_split[0], i = 1; i < str_split.length; i++) { if ("undefined" == eval("typeof " + temp_str)) throw new custom_Error("201"); temp_str = temp_str + "." + str_split[i] } if (null != property && "undefined" != eval("typeof " + property)) return property; var last_element = str_split.pop(); throw new custom_Error("_children" == last_element ? "202" : "_count" == last_element ? "203" : "201") } function checkDataType(t, e, r) { switch (e) { case "CMIBlank": return match = /^$/.test(t); case "CMIBoolean": return match = /^(true|false)$/.test(t); case "CMIDecimal": return match = /^-?\d+(\.\d+)?$/i.test(t); case "CMIFeedback": switch (r) { case "true-false": return match = /^(0|1|t|f)$/.test(t); case "choice": return match = /^[\w\d\s;]+(,[\w\d\s;]+)*$/i.test(t); case "fill-in": return match = /^\s*.{1,255}$/i.test(t); case "numeric": return match = /^-?\d+(\.\d+)?$/i.test(t); case "likert": return match = /^.{0,1024}$/i.test(t); case "matching": return match = /^[a-z0-9\-_]+\.[a-z0-9\-_]+(,[a-z0-9\-_]+\.[a-z0-9\-_]+)*$/i.test(t); case "performance": return match = /^.{0,255}$/i.test(t); case "sequencing": return match = /^[a-z0-9](,[a-z0-9])*$/i.test(t); default: return !1 }break; case "CMIIdentifier": return match = /^\S{1,1024}$/i.test(t); case "CMIInteger": return match = /^[0-9]{1,5}$/i.test(t) && t <= 65536; case "CMISInteger": return match = /^(\-|\+)?[0-9]{1,5}$/i.test(t) && t <= 32768 && -32768 <= t; case "CMIString255": return match = /^.{0,255}$/i.test(t); case "CMIString4096": return match = /^.{0,65535}$/im.test(t); case "CMITime": return match = /^(\d\d):(\d\d):(\d\d)(.\d{1,2})?$/i.exec(t), !!(match && match[1] < 24 && match[2] < 60 && match[3] < 60); case "CMITimespan": return match = /^\d{2,4}:\d\d:\d\d(.\d{1,2})?$/i.test(t); case "CMIVocabulary": switch (r) { case "Mode": return match = /^(normal|review|browse)$/.test(t); case "Status": return match = /^(passed|completed|failed|incomplete|browsed|not attempted)$/.test(t); case "Exit": return match = /^(time-out|suspend|logout|^)$/.test(t); case "Credit": return match = /^(credit|no-credit)$/.test(t); case "Entry": return match = /^(ab-initio|resume|^)$/.test(t); case "Interaction": return match = /^(true-false|choice|fill-in|matching|performance|likert|sequencing|numeric)$/.test(t); case "Result": return match = /^(correct|wrong|unanticipated|neutral|(-?\d+(\.\d+)?))$/.test(t); case "TimeLimitAction": return match = /^(exit,message|exit,no message|continue,message|continue,no message)$/.test(t); default: return !1 }default: return !1 } } function custom_Error(t, e) { this.errorNumber = t, this.errorMessage = e } function custom_err(t) { if (!(t instanceof custom_Error)) throw t; custom_ErrorNumber = t.errorNumber, custom_ErrorDiagnostic = t.errorMessage || custom_GetDiagnostic(t.errorNumber) } function custom_InitError() { custom_ErrorNumber = "0", custom_ErrorDiagnostic = custom_GetDiagnostic(custom_ErrorNumber) } function custom_Cmi() { this.core = new function () { this._children = new function () { this.value = "student_id, student_name, lesson_location, credit, lesson_status, entry, score, total_time, lesson_mode, exit, session_time", this.get = function () { return this.value }, this.set = function (t) { throw new custom_Error("402") } }, this.student_id = new function () { this.value = SCORM_DATA.student_id, this.get = function () { return this.value }, this.set = function (t) { throw new custom_Error("403") } }, this.student_name = new function () { this.value = SCORM_DATA.student_name, this.get = function () { return this.value }, this.set = function (t) { throw new custom_Error("403") } }, this.lesson_location = new function () { this.value = "", this.get = function () { return void 0 !== SCORM_DATA_OBJ.lesson_location && (this.value = SCORM_DATA_OBJ.lesson_location), this.value }, this.set = function (t) { if (checkDataType(t, "CMIString255", !1)) return this.value = t, SCORM_DATA_OBJ.lesson_location = this.value, "true"; throw new custom_Error("405") } }, this.credit = new function () { this.value = "credit", this.get = function () { return this.value }, this.set = function (t) { throw new custom_Error("403") } }, this.lesson_status = new function () { this.value = "not attempted", this.get = function () { return SCORM_DATA_OBJ.lesson_status && (this.value = SCORM_DATA_OBJ.lesson_status), this.value }, this.set = function (t) { if (count = 0, checkDataType(t, "CMIVocabulary", "Status") && "not attempted" != t) return this.value = t, SCORM_DATA_OBJ.lesson_status = this.value, "true"; throw new custom_Error("405") } }, this.entry = new function () { this.value = "ab-initio", this.get = function () { return void 0 !== SCORM_DATA_OBJ.entry && (this.value = SCORM_DATA_OBJ.entry), this.value }, this.set = function (t) { throw new custom_Error("403") } }, this.score = new function () { this._children = new function () { this.value = "raw,min,max", this.get = function () { return this.value }, this.set = function (t) { throw new custom_Error("402") } }, this.raw = new function () { SCORM_DATA_OBJ.score ? this.value = SCORM_DATA_OBJ.score : this.value = "", this.get = function () { return this.value }, this.set = function (t) { if ((!checkDataType(t, "CMIDecimal", !1) || t < 0 || 100 < t) && !checkDataType(t, "CMIBlank", !1)) throw new custom_Error("405"); return this.value = t, SCORM_DATA_OBJ.score = this.value, "true" } }, this.max = new function () { this.value = "", this.get = function () { return this.value }, this.set = function (t) { if ((!checkDataType(t, "CMIDecimal", !1) || t < 0 || 100 < t) && !checkDataType(t, "CMIBlank", !1)) throw new custom_Error("405"); return this.value = t, SCORM_DATA_OBJ.maxscore = this.value, "true" } }, this.min = new function () { this.value = "", this.get = function () { return this.value }, this.set = function (t) { if ((!checkDataType(t, "CMIDecimal", !1) || t < 0 || 100 < t) && !checkDataType(t, "CMIBlank", !1)) throw new custom_Error("405"); return this.value = t, SCORM_DATA_OBJ.minscore = this.value, "true" } } }, this.total_time = new function () { this.value = "0000:00:00.00", this.get = function () { return SCORM_DATA_OBJ.total_time && (this.value = SCORM_DATA_OBJ.total_time), this.value }, this.set = function (t) { throw new custom_Error("403") } }, this.lesson_mode = new function () { this.value = "normal", this.get = function () { return SCORM_DATA_OBJ.lesson_mode && (this.value = SCORM_DATA_OBJ.lesson_mode), this.value }, this.set = function (t) { throw new custom_Error("403") } }, this.exit = new function () { this.value = "", this.get = function () { throw new custom_Error("404") }, this.set = function (t) { if (count = 0, checkDataType(t, "CMIVocabulary", "Exit")) return this.value = t, SCORM_DATA_OBJ.scorm_exit = this.value, "true"; throw new custom_Error("405") } }, this.session_time = new function () { this.value = "", this.get = function () { throw new custom_Error("404") }, this.set = function (t) { if (checkDataType(t, "CMITimespan", !1)) return this.value = t, SCORM_DATA_OBJ.session_time = this.value, "true"; throw new custom_Error("405") } } }, this.suspend_data = new function () { this.value = "", this.get = function () { return SCORM_DATA_OBJ.suspend_data && (this.value = SCORM_DATA_OBJ.suspend_data), this.value }, this.set = function (t) { if (checkDataType(t, "CMIString4096", !1)) return this.value = t, SCORM_DATA_OBJ.suspend_data = this.value, "true"; throw new custom_Error("405") } }, this.launch_data = new function () { this.value = "", this.get = function () { return SCORM_DATA_OBJ.d_portal && (this.value = SCORM_DATA_OBJ.d_portal), this.value }, this.set = function (t) { throw new custom_Error("403") } }, this.comments = new function () { this.value = "", this.get = function () { return this.value }, this.set = function (t) { if (checkDataType(t, "CMIString4096", !1)) return this.value += t, SCORM_DATA_OBJ.comments = this.value, "true"; throw new custom_Error("405") } }, this.comments_from_lms = new function () { this.value = "", this.get = function () { return SCORM_DATA_OBJ.comments_from_lms && (this.value = SCORM_DATA_OBJ.comments_from_lms), this.value }, this.set = function (t) { throw new custom_Error("403") } }, this.student_data = new function () { this._children = new function () { this.value = "mastery_score,max_time_allowed,time_limit_action", this.get = function () { return this.value }, this.set = function (t) { throw new custom_Error("402") } }, this.mastery_score = new function () { this.value = "", this.get = function () { return SCORM_DATA_OBJ.masteryscore && (this.value = SCORM_DATA_OBJ.masteryscore), this.value }, this.set = function (t) { throw new custom_Error("403") } }, this.max_time_allowed = new function () { this.value = "", this.get = function () { return SCORM_DATA_OBJ.maxtimeallowed && (this.value = SCORM_DATA_OBJ.maxtimeallowed), this.value }, this.set = function (t) { throw new custom_Error("403") } }, this.time_limit_action = new function () { this.value = "", this.get = function () { return SCORM_DATA_OBJ.timelimitaction && (this.value = SCORM_DATA_OBJ.timelimitaction), this.value }, this.set = function (t) { throw new custom_Error("403") } } }, this.student_preference = new function () { this._children = new function () { this.value = "language,speech,audio,speed,text", this.get = function () { return this.value }, this.set = function (t) { throw new custom_Error("402") } }, this.audio = new function () { this.value = "", this.get = function () { return this.value }, this.set = function (t) { if (!checkDataType(t, "CMISInteger", !1) || t < -1 || 100 < t) throw new custom_Error("405"); return this.value = t, "true" } }, this.language = new function () { this.value = "english", this.get = function () { return this.value }, this.set = function (t) { if (checkDataType(t, "CMIString255", !1)) return this.value = t, "true"; throw new custom_Error("405") } }, this.speed = new function () { this.value = "0", this.get = function () { return this.value }, this.set = function (t) { if (!checkDataType(t, "CMISInteger", !1) || t < -100 || 100 < t) throw new custom_Error("405"); return this.value = t, "true" } }, this.text = new function () { this.value = "0", this.get = function () { return this.value }, this.set = function (t) { if (!checkDataType(t, "CMISInteger", !1) || "1" != t && "0" != t && "-1" != t) throw new custom_Error("405"); return this.value = t, "true" } } }; var t = new Array; t._children = new function () { this.value = "id,score,status", this.get = function () { return this.value }, this.set = function (t) { throw new custom_Error("402") } }, t._count = new function () { this.get = function () { return cmi.objectives.length }, this.set = function (t) { throw new custom_Error("402") } }, this.objectives = t; t = new Array; t._children = new function () { this.value = "id,objectives,time,type,correct_responses,weighting,student_response,result,latency", this.get = function () { return this.value }, this.set = function (t) { throw new custom_Error("402") } }, t._count = new function () { this.get = function () { return cmi.interactions.length }, this.set = function (t) { throw new custom_Error("402") } }, this.interactions = t } custom_InitError(), custom_CurrentState = -1, cmi = new custom_Cmi, API.LMSInitialize = LMSInitialize, API.LMSFinish = LMSFinish, API.LMSGetValue = LMSGetValue, API.LMSSetValue = LMSSetValue, API.LMSCommit = LMSCommit, API.LMSGetLastError = LMSGetLastError, API.LMSGetErrorString = LMSGetErrorString, API.LMSGetDiagnostic = LMSGetDiagnostic, objectivesObject = function () { this.id = new function () { this.value = null, this.get = function () { if (null === this.value) throw this.value = "", new custom_Error("201"); return this.value }, this.set = function (t) { if (checkDataType(t, "CMIIdentifier", !1)) return this.value = t, "true"; throw new custom_Error("405") } }, this.score = new function () { this._children = new function () { this.value = "raw,min,max", this.get = function () { return this.value }, this.set = function (t) { throw new custom_Error("402") } }, this.raw = new function () { this.value = "", this.get = function () { return this.value }, this.set = function (t) { if ((!checkDataType(t, "CMIDecimal", !1) || t < 0 || 100 < t) && !checkDataType(t, "CMIBlank", !1)) throw new custom_Error("405"); return this.value = t, SCORM_DATA_OBJ.score = this.value, "true" } }, this.max = new function () { this.value = "", this.get = function () { return this.value }, this.set = function (t) { if ((!checkDataType(t, "CMIDecimal", !1) || t < 0 || 100 < t) && !checkDataType(t, "CMIBlank", !1)) throw new custom_Error("405"); return this.value = t, SCORM_DATA_OBJ.maxscore = this.value, "true" } }, this.min = new function () { this.value = "", this.get = function () { return this.value }, this.set = function (t) { if ((!checkDataType(t, "CMIDecimal", !1) || t < 0 || 100 < t) && !checkDataType(t, "CMIBlank", !1)) throw new custom_Error("405"); return this.value = t, SCORM_DATA_OBJ.minscore = this.value, "true" } } }, this.status = new function () { this.value = "not attempted", this.get = function () { return SCORM_DATA_OBJ.lesson_status && (this.value = SCORM_DATA_OBJ.lesson_status), this.value }, this.set = function (t) { if (count = 0, checkDataType(t, "CMIVocabulary", "Status")) return this.value = t, SCORM_DATA_OBJ.lesson_status = this.value, "true"; throw new custom_Error("405") } } }, interactionsObject = function () { this.id = new function () { this.value = "", this.get = function () { throw new custom_Error("404") }, this.set = function (t) { if (checkDataType(t, "CMIIdentifier", !1)) return this.value = t, "true"; throw new custom_Error("405") } }; var t = new Array; t._count = new function () { this.set = function (t) { throw new custom_Error("402") } }, t._count.get = function () { return t.length }, this.objectives = t, this.time = new function () { this.value = "", this.get = function () { throw new custom_Error("404") }, this.set = function (t) { if (checkDataType(t, "CMITime", !1)) return this.value = t, "true"; throw new custom_Error("405") } }, this.type = new function () { this.value = "", this.get = function () { throw new custom_Error("404") }, this.set = function (t) { if (checkDataType(t, "CMIVocabulary", "Interaction")) return this.value = t, "true"; throw new custom_Error("405") }, this.getValue = function () { return this.value } }; var e = new Array; e._count = new function () { this.set = function (t) { throw new custom_Error("402") } }, e._count.get = function () { return e.length }, this.correct_responses = e, this.weighting = new function () { this.value = "", this.get = function () { throw new custom_Error("404") }, this.set = function (t) { if (checkDataType(t, "CMIDecimal", !1)) return this.value = t, "true"; throw new custom_Error("405") } }, this.student_response = new function () { this.value = "", this.get = function () { throw new custom_Error("404") }, this.set = function (t) { if (checkDataType(t, "CMIFeedback", cmi.interactions[voltile].type.getValue())) return this.value = t, "true"; throw new custom_Error("405") } }, this.result = new function () { this.value = "", this.get = function () { throw new custom_Error("404") }, this.set = function (t) { if (checkDataType(t, "CMIVocabulary", "Result")) return this.value = t, "true"; throw new custom_Error("405") } }, this.latency = new function () { this.value = "", this.get = function () { throw new custom_Error("404") }, this.set = function (t) { if (checkDataType(t, "CMITimespan", !1)) return this.value = t, "true"; throw new custom_Error("405") } } }, correct_responsesObject = function () { this.pattern = new function () { this.value = "", this.get = function () { throw new custom_Error("404") }, this.set = function (t) { if (checkDataType(t, "CMIFeedback", cmi.interactions[voltile].type.getValue())) return this.value = t, "true"; throw new custom_Error("405") } } };

        const iframe = document.querySelector('.responsive-iframe');
        const fullscreenButton = document.getElementById('fullscreenButton');

        fullscreenButton.addEventListener('click', () => {
            if (iframe.requestFullscreen) {
                iframe.requestFullscreen();
            } else if (iframe.mozRequestFullScreen) {
                iframe.mozRequestFullScreen();
            } else if (iframe.webkitRequestFullscreen) {
                iframe.webkitRequestFullscreen();
            } else if (iframe.msRequestFullscreen) {
                iframe.msRequestFullscreen();
            }
        });

        window.addEventListener('load', () => {
            var lesson_id = <?php echo $lesson_id; ?>;
            const userId = <?php echo $_SESSION['user_tab_id']; ?>;



            <!--fetchSuspendData();-->
        });
        
        function scorm_receiver(data) {
            var completionStatus = data.lesson_status;
            // console.log("Completion Status:", completionStatus);
          


           

            $.ajax({
                type: "POST",
                url: "courses/progress.php",
                data: {
                    completionStatus: completionStatus,
                    lesson_id: <?php echo $lesson_id; ?>,
                  
                    unit_id: <?php echo $unit_id; ?>
                },
                success: function (response) {
                    // console.log("Server Response:", response);

                    if (response === "Data received successfully!") {
                        // console.log("Lesson data received successfully from the server.");


                        if (completionStatus === "completed" || completionStatus === "passed") {
                            alert("Lesson completed successfully!");
                        }
                    } else {
                        // console.error("Server response indicates an error:", response);
                    }
                },
                error: function (error) {
                    // console.error("Error sending data:", error);
                }
            });

        }

      
   
        // Function to remove script elements with a specific type attribute
        function removeScriptElements(type) {
            var scripts = document.querySelectorAll('script[type="' + type + '"]');
            scripts.forEach(function (script) {
                script.parentNode.removeChild(script);
            });
        }

        // Remove or hide script elements with type "text/javascript"
        removeScriptElements("text/javascript");
        
         // Function to resize iframe based on content
function resizeIframe() {
    const iframe = document.getElementById('lessonIframe');
    iframe.style.height = iframe.contentWindow.document.documentElement.scrollHeight + 'px';
}

// Function to check if the screen is mobile size
function isMobileScreen() {
    return window.innerWidth <= 768; // Define mobile screen as 768px or less
}

// Function to check if the screen is mobile size
function isMobileScreen() {
    return window.innerWidth <= 768; // Define mobile screen as 768px or less
}

// Toggle List visibility and adjust iframe width
document.getElementById('toggleListBtn').addEventListener('click', function() {
    const unitContentList = document.getElementById('unitContentList');
    const iframeContainer = document.getElementById('iframeContainer');
    const currentDisplay = window.getComputedStyle(unitContentList).display;

    if (currentDisplay === 'none') {
        // Show the list and adjust the iframe width
        unitContentList.style.display = 'block';
        iframeContainer.classList.remove('col-lg-10');
        iframeContainer.classList.add('col-lg-8');
        
        if (isMobileScreen()) {
            this.innerHTML = '<i class="fas fa-list"></i>';
        } else {
            this.innerHTML = '<i class="fas fa-list me-2"></i>Switch To Semi Screen';
        }
    } else {
        // Hide the list and adjust the iframe width
        unitContentList.style.display = 'none';
        iframeContainer.classList.remove('col-lg-8');
        iframeContainer.classList.add('col-lg-10');
        
        if (isMobileScreen()) {
            this.innerHTML = '<i class="fas fa-list"></i>';
        } else {
            this.innerHTML = '<i class="fas fa-list me-2"></i>Switch To Normal';
        }
    }

    // Recalculate iframe height
    resizeIframe();
});

// Ensure the iframe resizes when the page is loaded
window.addEventListener('load', resizeIframe);
// Recalculate the iframe size if the window is resized
window.addEventListener('resize', resizeIframe);


    </script>
<?php } 

else { 
    // echo "hasReportToLMS: " . ($currentlyPlayingLessonHasReport ? "true" : "false"); 
?>
<script>
        const iframe = document.querySelector('.responsive-iframe');
        const fullscreenButton = document.getElementById('fullscreenButton');

        fullscreenButton.addEventListener('click', () => {
            if (iframe.requestFullscreen) {
                iframe.requestFullscreen();
            } else if (iframe.mozRequestFullScreen) {
                iframe.mozRequestFullScreen();
            } else if (iframe.webkitRequestFullscreen) {
                iframe.webkitRequestFullscreen();
            } else if (iframe.msRequestFullscreen) {
                iframe.msRequestFullscreen();
            }
        });
        
        </script> <?php } ?>

<?php


$sql = "SELECT status FROM completed_courses WHERE user_tab_id = ? AND course_id = ?";

$stmt = $conn->prepare($sql);

$stmt->bind_param("ii", $_SESSION['user_tab_id'], $_SESSION['course_id_for_time_tracking']);

$stmt->execute();

$result = $stmt->get_result(); 

if ($result->num_rows == 0) {
//     echo "Total Rows: " . $result->num_rows;
// echo $_SESSION['course_id_for_time_tracking'];

     ?>

<script>
function updateTime() {
    $.ajax({
        url: "courses/track_time.php",
        method: "POST",
        success: function(response) {
            // console.log(response);
        },
        error: function() {
            console.error("Request failed.");
        }
    });
}


setInterval(updateTime, 3 * 60 * 1000);
 
</script>

<?php } ?>
  <?php include('../includes/footer.php'); ?>
</body>

</html>


  <!--function startCountdown() {-->
  <!--      let remainingSeconds = 20;-->
  <!--      const countdownElement = document.createElement("div");-->
  <!--      countdownElement.innerHTML = `You will be logged out in <span class="fw-bold text-danger" id="countdown-timer"> ${remainingSeconds} </span> seconds due to inactivity. Click Continue if you are online... <button class="btn btn-primary" id="continue-button">Continue</button>`;-->
  <!--      document.getElementById("modal-body").innerHTML = countdownElement.innerHTML;-->
  <!--      const countdownTimer = document.getElementById("countdown-timer");-->
  <!--      const continueButton = document.getElementById("continue-button");-->
    
  <!--      function resetTimeout() {-->
  <!--          clearInterval(countdown);-->
  <!--          modalShown = false;-->
  <!--          $("#logoutModal").modal("hide");-->
  <!--          startTimeout();-->
  <!--      }-->
    
  <!--      countdown = setInterval(function () {-->
  <!--          remainingSeconds--;-->
  <!--          countdownTimer.textContent = remainingSeconds;-->
  <!--          if (remainingSeconds === 0) {-->
  <!--              resetTimeout();-->
  <!--              redirectToLogout();-->
  <!--          }-->
  <!--      }, 1000);-->
    
  <!--      continueButton.addEventListener("click", resetTimeout);-->
  <!--  }-->
    
  <!--  <div class="modal" id="logoutModal" tabindex="-1" aria-hidden="true">-->
  <!--      <div style="z-index:1000;" class="modal-dialog">-->
  <!--          <div class="modal-content">-->
  <!--              <div class="modal-body" id="modal-body"></div>-->
  <!--          </div>-->
  <!--      </div>-->
  <!--  </div>-->