"undefined" == typeof SCORM_DATA && (SCORM_DATA = {}), SCORM_DATA_OBJ = {
    suspend_data: SCORM_DATA.suspend_data,
    lesson_location: SCORM_DATA.lesson_location,
    objectives: SCORM_DATA.objectives,
    lesson_status: SCORM_DATA.lesson_status,
    datafromlms: SCORM_DATA.datafromlms,
    score: SCORM_DATA.score,
    entry: SCORM_DATA.entry
};
try {
    var TEST = !0
} catch (e) {
    var TEST = !1
}
window.API = API;
var voltile = "",
    voltile2 = "";

function API() {}

function LMSInitialize(t) {
    voltile2 = voltile = "", custom_InitError(), custom_CurrentState = -1, cmi = new custom_Cmi;
    try {
        return_value = custom_Initialize(t)
    } catch (t) {
        custom_ErrorHandler(t)
    }
    return return_value
}

function LMSFinish(t) {
    custom_InitError();
    try {
        return_value = custom_Finish(t)
    } catch (t) {
        custom_ErrorHandler(t)
    }
    return return_value
}

function LMSGetValue(t) {
    if (TEST && window.console && custom_InitError(), return_value = custom_GetValues(t), TEST && window.console) return return_value
}

function LMSSetValue(t, e) {
    return TEST && window.console && custom_InitError(), return_value = custom_SetValues(t, e), TEST && window.console && "cmi.suspend_data" === t && send_suspend_data(e), return_value
}

function LMSCommit(t) {
    if (void 0 === t && (t = ""), TEST && window.console && custom_InitError(), return_value = custom_Commit(t), TEST && window.console) return return_value
}

function LMSGetLastError() {
    return custom_ErrorNumber
}

function LMSGetErrorString(t) {
    return custom_GetErrorString(t)
}

function LMSGetDiagnostic(t) {
    if (TEST && window.console) return "" == t ? custom_ErrorDiagnostic : custom_GetDiagnostic(t)
}

function custom_Initialize(t) {
    if (return_value = "false", "" != t) throw new custom_Error("201", "Non-Empty parameter");
    if (-1 != custom_CurrentState & 1 != custom_CurrentState) throw new custom_Error("101", "LMS not initialized");
    return custom_CurrentState = 0, return_value = "true", SCORM_DATA_OBJ.objectives && $.each(SCORM_DATA_OBJ.objectives, function (t, e) {
        var r = new objectivesObject;
        r.id.value = e.id, r.status.value = e.status, r.score.raw.value = e.score.raw, r.score.min.value = e.score.min, r.score.max.value = e.score.max, cmi.objectives.push(r)
    }), return_value
}

function custom_Finish(t) {
    if (return_value = "false", "" != t) throw new custom_Error("201", "Non-Empty parameter");
    if (0 != custom_CurrentState && 1 != custom_CurrentState) throw new custom_Error("301", "LMS not initialized");
    switch (SCORM_DATA_OBJ.lesson_status || (SCORM_DATA_OBJ.masteryscore ? cmi.core.score.raw.get() < SCORM_DATA_OBJ.masteryscore ? (SCORM_DATA_OBJ.lesson_status = "failed", cmi.core.lesson_status.set("failed")) : (SCORM_DATA_OBJ.lesson_status = "passed", cmi.core.lesson_status.set("passed")) : (SCORM_DATA_OBJ.lesson_status = "completed", cmi.core.lesson_status.set("completed"))), SCORM_DATA_OBJ.scorm_exit) {
        case "time-out":
            SCORM_DATA_OBJ.entry = "";
            break;
        case "suspend":
            SCORM_DATA_OBJ.entry = "resume";
            break;
        case "logout":
        case "":
        default:
            SCORM_DATA_OBJ.entry = ""
    }
    return SCORM_DATA_OBJ.session_time && "" != SCORM_DATA_OBJ.session_time && (SCORM_DATA_OBJ.total_time = SCORM_DATA_OBJ.session_time), custom_Commit("finish"), custom_CurrentState = 1, return_value = "true", return_value
}

function custom_GetValues(property) {
    var return_value = "";
    try {
        checkState(), property = checkParameter(property), eval("return_value = " + property + ".get()")
    } catch (e) {
        custom_ErrorHandler(e)
    }
    return return_value
}

function custom_SetValues(property, value) {
    var return_value = "false";
    try {
        checkState(), property = checkParameter(property), eval("return_value = " + property + ".set(value)")
    } catch (e) {
        custom_ErrorHandler(e)
    }
    return return_value
}

function custom_Commit(t) {
    var e = "false";
    if ("" != t && "finish" != t) return custom_ErrorHandler(new custom_Error("201", "Non-Empty parameter")), e;
    try {
        checkState(), SCORM_DATA_OBJ.credit = cmi.core.credit.get(), SCORM_DATA_OBJ.interactions = new Array;
        for (var r = 0; r < cmi.interactions.length; r++) {
            SCORM_DATA_OBJ.interactions[r] = {
                id: cmi.interactions[r].id.value,
                latency: cmi.interactions[r].latency.value,
                result: cmi.interactions[r].result.value,
                student_response: cmi.interactions[r].student_response.value,
                time: cmi.interactions[r].time.value,
                type: cmi.interactions[r].type.value,
                weighting: cmi.interactions[r].weighting.value
            }, SCORM_DATA_OBJ.interactions[r].correct_responses = new Array;
            for (var n = 0; n < cmi.interactions[r].correct_responses.length; n++) SCORM_DATA_OBJ.interactions[r].correct_responses[n] = {
                pattern: cmi.interactions[r].correct_responses[n].pattern.value
            }
        }
        SCORM_DATA_OBJ.objectives = new Array;
        for (r = 0; r < cmi.objectives.length; r++) SCORM_DATA_OBJ.objectives[r] = {
            id: cmi.objectives[r].id.value,
            score: {
                min: cmi.objectives[r].score.min.value,
                max: cmi.objectives[r].score.max.value,
                raw: cmi.objectives[r].score.raw.value
            },
            status: cmi.objectives[r].status.value
        };
        var i = SCORM_DATA_OBJ;
        "finish" != t && (SCORM_DATA_OBJ.total_time = null), scorm_receiver(i), e = "true"
    } catch (t) {
        custom_ErrorHandler(t)
    }
    return e
}

function custom_GetErrorString(t) {
    var e = new Array;
    return e[0] = "No Error", e[101] = "LMS is not initialized", e[201] = "Invalid argument error", e[301] = "LMS is already initialized", e[401] = "Content not loaded", e[402] = "Invalid set value, element does not exist", e[403] = "Invalid set value, element is read only", e[404] = "Invalid set value, element is write only", e[405] = "Invalid get value, element does not exist", e[406] = "Invalid get value, element is write only", e[407] = "Invalid get value, element is read only", e[501] = "Invalid tracking model", e[t]
}

function custom_ErrorHandler(t) {
    if (custom_ErrorNumber = t.number, custom_ErrorDiagnostic = t.description, !TEST || !window.console) throw t;
    console.log("Error Number: " + custom_ErrorNumber + "\n" + "Error Description: " + custom_ErrorDiagnostic)
}

function custom_Cmi() {
    this.core = new custom_Core, this.interactions = new Array, this.objectives = new Array
}

function custom_Core() {
    this.student_id = new coreStudentID, this.student_name = new coreStudentName, this.lesson_location = new coreLessonLocation, this.credit = new coreCredit, this.lesson_status = new coreLessonStatus, this.entry = new coreEntry, this.score = new coreScore, this.total_time = new coreTotalTime, this.exit = new coreExit, this.session_time = new coreSessionTime
}

function coreSessionTime() {
    this.value = "", this.set = function (t) {
        return checkWriteOnly("session_time"), "" == t ? !1 : (SCORM_DATA_OBJ.session_time = t, !0)
    }, this.get = function () {
        return SCORM_DATA_OBJ.session_time || ""
    }
}

function coreStudentID() {
    this.value = "", this.set = function (t) {
        return checkWriteOnly("student_id"), "" == t ? !1 : (SCORM_DATA_OBJ.student_id = t, !0)
    }, this.get = function () {
        return SCORM_DATA_OBJ.student_id || ""
    }
}

function coreStudentName() {
    this.value = "", this.set = function (t) {
        return checkWriteOnly("student_name"), "" == t ? !1 : (SCORM_DATA_OBJ.student_name = t, !0)
    }, this.get = function () {
        return SCORM_DATA_OBJ.student_name || ""
    }
}

function coreLessonLocation() {
    this.value = "", this.set = function (t) {
        return checkWriteOnly("lesson_location"), "" == t ? !1 : (SCORM_DATA_OBJ.lesson_location = t, !0)
    }, this.get = function () {
        return SCORM_DATA_OBJ.lesson_location || ""
    }
}

function coreCredit() {
    this.value = "credit", this.set = function (t) {
        return checkWriteOnly("credit"), "" == t ? !1 : (SCORM_DATA_OBJ.credit = t, !0)
    }, this.get = function () {
        return SCORM_DATA_OBJ.credit || ""
    }
}

function coreLessonStatus() {
    this.value = "", this.set = function (t) {
        return checkWriteOnly("lesson_status"), "" == t ? !1 : (SCORM_DATA_OBJ.lesson_status = t, !0)
    }, this.get = function () {
        return SCORM_DATA_OBJ.lesson_status || ""
    }
}

function coreEntry() {
    this.value = "", this.set = function (t) {
        return checkWriteOnly("entry"), "" == t ? !1 : (SCORM_DATA_OBJ.entry = t, !0)
    }, this.get = function () {
        return SCORM_DATA_OBJ.entry || ""
    }
}

function coreScore() {
    this.min = new coreScoreMin, this.max = new coreScoreMax, this.raw = new coreScoreRaw
}

function coreScoreMin() {
    this.value = "", this.set = function (t) {
        return checkWriteOnly("score.min"), "" == t ? !1 : (SCORM_DATA_OBJ.score.min = t, !0)
    }, this.get = function () {
        return SCORM_DATA_OBJ.score.min || ""
    }
}

function coreScoreMax() {
    this.value = "", this.set = function (t) {
        return checkWriteOnly("score.max"), "" == t ? !1 : (SCORM_DATA_OBJ.score.max = t, !0)
    }, this.get = function () {
        return SCORM_DATA_OBJ.score.max || ""
    }
}

function coreScoreRaw() {
    this.value = "", this.set = function (t) {
        return checkWriteOnly("score.raw"), "" == t ? !1 : (SCORM_DATA_OBJ.score.raw = t, !0)
    }, this.get = function () {
        return SCORM_DATA_OBJ.score.raw || ""
    }
}

function coreTotalTime() {
    this.value = "", this.set = function (t) {
        return checkWriteOnly("total_time"), "" == t ? !1 : (SCORM_DATA_OBJ.total_time = t, !0)
    }, this.get = function () {
        return SCORM_DATA_OBJ.total_time || ""
    }
}

function coreExit() {
    this.value = "", this.set = function (t) {
        return checkWriteOnly("exit"), "" == t ? !1 : (SCORM_DATA_OBJ.scorm_exit = t, !0)
    }, this.get = function () {
        return SCORM_DATA_OBJ.scorm_exit || ""
    }
}

function checkState() {
    if (!TEST || !window.console) return;
    if (-1 == custom_CurrentState) throw new custom_Error("101", "LMS not initialized");
    if (1 == custom_CurrentState) throw new custom_Error("301", "LMS already initialized")
}

function checkWriteOnly(t) {
    if (!TEST || !window.console) return;
    if (-1 == custom_CurrentState || 1 == custom_CurrentState) throw new custom_Error("301", "LMS not initialized");
    if (-1 != custom_CurrentState && -1 != custom_CurrentState) switch (t) {
        case "lesson_status":
        case "credit":
        case "lesson_location":
        case "entry":
        case "score.min":
        case "score.max":
        case "score.raw":
        case "total_time":
        case "exit":
        case "session_time":
            throw new custom_Error("403", "Invalid set value, element is read only");
        default:
            return !0
    }
}

function checkParameter(t) {
    switch (t) {
        case "cmi.student_id":
            return "cmi.core.student_id";
        case "cmi.student_name":
            return "cmi.core.student_name";
        case "cmi.lesson_location":
            return "cmi.core.lesson_location";
        case "cmi.credit":
            return "cmi.core.credit";
        case "cmi.lesson_status":
            return "cmi.core.lesson_status";
        case "cmi.entry":
            return "cmi.core.entry";
        case "cmi.score.min":
            return "cmi.core.score.min";
        case "cmi.score.max":
            return "cmi.core.score.max";
        case "cmi.score.raw":
            return "cmi.core.score.raw";
        case "cmi.total_time":
            return "cmi.core.total_time";
        case "cmi.exit":
            return "cmi.core.exit";
        case "cmi.session_time":
            return "cmi.core.session_time";
        default:
            return t
    }
}

function getDebugStr() {
    if (window.TEST && window.console) {
        var t = "\n";
        t += "-----------------------------------------------------------------------------\n", t += "Course Title: " + SCORM_DATA_OBJ.course_title + "\n", t += "-----------------------------------------------------------------------------\n", t += " ", t += "cmi.student_id: " + SCORM_DATA_OBJ.student_id + "\n", t += " ", t += "cmi.student_name: " + SCORM_DATA_OBJ.student_name + "\n", t += " ", t += "cmi.lesson_location: " + SCORM_DATA_OBJ.lesson_location + "\n", t += " ", t += "cmi.credit: " + SCORM_DATA_OBJ.credit + "\n", t += " ", t += "cmi.lesson_status: " + SCORM_DATA_OBJ.lesson_status + "\n", t += " ", t += "cmi.entry: " + SCORM_DATA_OBJ.entry + "\n", t += " ", t += "cmi.score.min: " + SCORM_DATA_OBJ.score.min + "\n", t += " ", t += "cmi.score.max: " + SCORM_DATA_OBJ.score.max + "\n", t += " ", t += "cmi.score.raw: " + SCORM_DATA_OBJ.score.raw + "\n", t += " ", t += "cmi.total_time: " + SCORM_DATA_OBJ.total_time + "\n", t += " ", t += "cmi.exit: " + SCORM_DATA_OBJ.scorm_exit + "\n", t += " ", t += "cmi.session_time: " + SCORM_DATA_OBJ.session_time + "\n", t += "-----------------------------------------------------------------------------\n";
        for (var e in SCORM_DATA_OBJ.interactions) t += " " + e + ": " + SCORM_DATA_OBJ.interactions[e] + "\n";
        t += "-----------------------------------------------------------------------------\n", t += " ", t += "cmi.objectives: \n";
        for (var e in SCORM_DATA_OBJ.objectives) t += " " + e + ":\n", t += " ", t += " ", t += "cmi.objectives." + e + ".score.min: " + SCORM_DATA_OBJ.objectives[e].score.min + "\n", t += " ", t += " ", t += "cmi.objectives." + e + ".score.max: " + SCORM_DATA_OBJ.objectives[e].score.max + "\n", t += " ", t += " ", t += "cmi.objectives." + e + ".score.raw: " + SCORM_DATA_OBJ.objectives[e].score.raw + "\n";
        t += "-----------------------------------------------------------------------------\n";
        for (var e in SCORM_DATA_OBJ.interactions) t += " " + e + ": \n", t += " ", t += " ", t += " ", t += "id: " + SCORM_DATA_OBJ.interactions[e].id + "\n", t += " ", t += " ", t += " ", t += "type: " + SCORM_DATA_OBJ.interactions[e].type + "\n", t += " ", t += " ", t += " ", t += "timestamp: " + SCORM_DATA_OBJ.interactions[e].timestamp + "\n", t += " ", t += " ", t += " ", t += "weighting: " + SCORM_DATA_OBJ.interactions[e].weighting + "\n", t += " ", t += " ", t += " ", t += "learner_response: " + SCORM_DATA_OBJ.interactions[e].learner_response + "\n", t += " ", t += " ", t += " ", t += "result: " + SCORM_DATA_OBJ.interactions[e].result + "\n", t += " ", t += " ", t += " ", t += "latency: " + SCORM_DATA_OBJ.interactions[e].latency + "\n";
        t += "-----------------------------------------------------------------------------\n"
    }
    return t
}
if (custom_Error.prototype = Error(), custom_Error.prototype.constructor = custom_Error, custom_Cmi.prototype = new custom_Core, custom_Core.prototype.student_id = null, custom_Core.prototype.student_name = null, custom_Core.prototype.lesson_location = null, custom_Core.prototype.credit = null, custom_Core.prototype.lesson_status = null, custom_Core.prototype.entry = null, custom_Core.prototype.score = null, custom_Core.prototype.total_time = null, custom_Core.prototype.exit = null, custom_Core.prototype.session_time = null, coreScore.prototype.min = null, coreScore.prototype.max = null, coreScore.prototype.raw = null, custom_Objectives.prototype.score.min = null, custom_Objectives.prototype.score.max = null, custom_Objectives.prototype.score.raw = null, "undefined" != typeof module) module.exports = new custom_Cmi;
}).call(this);
var SCORM_DATA_OBJ = {
course_title: "",
course_id: "",
student_id: "",
student_name: "",
lesson_location: "",
credit: "",
lesson_status: "",
entry: "",
score: {
    min: "",
    max: "",
    raw: ""
},
total_time: "",
scorm_exit: "",
session_time: "",
interactions: [],
objectives: {}
};
var customAPI = new custom_Cmi,
custom_CurrentState = -1;
window.API = new custom_Cmi, SCORM_DEBUG = 0, SCORM_LOG_ENABLED = !1, SCORM_DEBUG_FUNCTIONS = [], SCORM_DEBUG_VERBOSE = !0, SCORM_TRACE = !1, function (t) {
function e() {
    this.tObj = new Object, this.cssObj = new Object, this.gblDone = !1, this.eArray = new Array, this.dArray = new Array, this.aArray = new Array, this.beginDone = !1, this.onBeforeUnloadTriggered = !1, this.mwOnBeforeUnload = "", this.mwOnUnload = "", this.pageLeaveAttempts = 0, this.course = {
        identifier: "",
        title: "",
        titleShort: "",
        coursepath: "",
        path: "",
        cmi: {
            entry: "ab-initio",
            completion_threshold: 0,
            success_status: "",
            score: {
                raw: 0,
                min: 0,
                max: 0
            },
            total_time: "00:00:00",
            interactions: [],
            objectives: {}
        },
        runtime: {
            suspendAll: !1,
            completed: !1,
            start_time: "",
            exit_time: "",
            lesson_location: ""
        },
        adl: {
            cdata: !0
        }
    }, this.toc = {
        tree: [],
        current: {
            module: {},
            page: {}
        }
    }, this.temp_suspend_data = "", this.isNumeric = function (t) {
        return 1 * t == t
    }, this.isEmpty = function (t) {
        return null == t || "" == t ? !0 : !1
    }, this.isUndefined = function (t) {
        return "undefined" == typeof t ? !0 : !1
    }, this.replaceAll = function (t, e, r) {
        return e = e.replace(/([.*+?^=!:${}()|\[\]\/\\])/g, "\\$1"), t.replace(new RegExp(e, "g"), r)
    }, this.addMilliseconds = function (t, e) {
        return new Date(t.getTime() + 1e3 * e)
    }, this.insertNode = function (t, e) {
        for (var r = 0; r < this.toc.tree.length; r++) if (this.toc.tree[r].id == e.id) {
            this.toc.tree[r].pages.push(t);
            break
        }
    }, this.writeToDebug = function (t) {
        SCORM_LOG_ENABLED && window.console && "function" == typeof console.log && console.log(t)
    }, this.cleanString = function (t) {
        if (null == t) return "";
        for (; t.indexOf("<br>") > -1;) t = t.replace("<br>", "\r");
        for (; t.indexOf("&nbsp;") > -1;) t = t.replace("&nbsp;", " ");
        for (; t.indexOf("<p>&nbsp;</p>") > -1;) t = t.replace("<p>&nbsp;</p>", "\r");
        for (; t.indexOf("&lt;") > -1;) t = t.replace("&lt;", "<");
        for (; t.indexOf("&gt;") > -1;) t = t.replace("&gt;", ">");
        for (; t.indexOf("&amp;") > -1;) t = t.replace("&amp;", "&");
        for (; t.indexOf("&quot;") > -1;) t = t.replace("&quot;", '"');
        for (; t.indexOf("&#39;") > -1;) t = t.replace("&#39;", "'");
        for (; t.indexOf("\n\n") > -1;) t = t.replace("\n\n", "\n");
        for (; t.indexOf(" \n") > -1;) t = t.replace(" \n", "\n");
        for (; t.indexOf("\n ") > -1;) t = t.replace("\n ", "\n");
        return t
    }, this.resumeCourse = function () {
        try {
            API.LMSGetValue("cmi.core.entry"), API.LMSGetValue("cmi.core.lesson_status"), "ab-initio" == this.course.runtime.lesson_location ? this.course.runtime.lesson_location = API.LMSGetValue("cmi.core.lesson_location") : API.LMSSetValue("cmi.core.lesson_location", this.course.runtime.lesson_location), "not attempted" == this.course.cmi.lesson_status && (this.course.cmi.entry = "ab-initio", API.LMSSetValue("cmi.core.entry", this.course.cmi.entry))
        } catch (t) {}
        try {
            var t = API.LMSGetValue("cmi.suspend_data");
            this.temp_suspend_data = t, t = this.replaceAll(t, "&", "%26"), t = this.replaceAll(t, "?", "%3F"), this.resumeFromSuspendData(t), SCORM_TRACE && this.writeToDebug("Resume API.LMSGetValue(cmi.suspend_data): " + this.temp_suspend_data), SCORM_TRACE && this.writeToDebug("Resume API.LMSGetValue(cmi.core.lesson_location): " + this.course.runtime.lesson_location)
        } catch (t) {}
    }, this.processSuspendData = function () {
        var t = "";
        this.course.cmi.entry = "resume", API.LMSSetValue("cmi.core.entry", "resume"), SCORM_TRACE && this.writeToDebug("setSuspendData entry:" + this.course.cmi.entry);
        for (var e = 0; e < this.course.toc.tree.length; e++) {
            for (var r = 0; r < this.course.toc.tree[e].pages.length; r++) {
                var n = this.course.toc.tree[e].pages[r],
                    o = n.page_identifier;
                o = this.replaceAll(o, "&", "%26"), o = this.replaceAll(o, "?", "%3F"), "visited" == n.page_status && (t += n.page_identifier + ";1;"), "completed" == n.page_status && (t += n.page_identifier + ";2;");
                for (var i = 0; i < n.page_objectives.length; i++) "visited" == n.page_objectives[i].page_status && (t += n.page_identifier + "_OBJ_" + i + ";1;")
            }
            SCORM_TRACE && this.writeToDebug("processSuspendData suspend_dataString1=" + t)
        }
        SCORM_TRACE && this.writeToDebug("setSuspendData suspend_dataString1=" + t), SCORM_TRACE && this.writeToDebug("setSuspendData cmi.objectives=" + JSON.stringify(this.course.cmi.objectives));
        try {
            t = t.replace(/;+$/, ""), this.temp_suspend_data = t, SCORM_TRACE && this.writeToDebug("setSuspendData suspend_dataString2=" + t), t = this.replaceAll(t, "&", "%26"), t = this.replaceAll(t, "?", "%3F"), API.LMSSetValue("cmi.suspend_data", t), SCORM_TRACE && this.writeToDebug("setSuspendData cmi.suspend_data=" + t)
        } catch (t) {}
        try {
            this.temp_suspend_data = t, t = this.replaceAll(t, "&", "%26"), t = this.replaceAll(t, "?", "%3F"), API.LMSSetValue("cmi.core.lesson_location", t), SCORM_TRACE && this.writeToDebug("setSuspendData cmi.core.lesson_location=" + t)
        } catch (t) {}
    }, this.resumeFromSuspendData = function (t) {
        if ("string" != typeof t) return !1;
        t = this.replaceAll(t, "&", "%26"), t = this.replaceAll(t, "?", "%3F");
        for (var e = t.split(";"), r = 0; r < e.length; r++) if (e[r] && "string" == typeof e[r]) {
            var n = e[r].split("_OBJ_");
            if (n[0] && "string" == typeof n[0]) for (var o = 0; o < this.course.toc.tree.length; o++) for (var i = 0; i < this.course.toc.tree[o].pages.length; i++) if (this.course.toc.tree[o].pages[i].page_identifier == n[0]) if (n[1] && "string" == typeof n[1]) for (var a = 0; a < this.course.toc.tree[o].pages[i].page_objectives.length; a++) if (a == n[1]) {
                this.course.toc.tree[o].pages[i].page_objectives[a].page_status = "visited";
                break
            } else this.course.toc.tree[o].pages[i].page_status = "completed";
            else this.course.toc.tree[o].pages[i].page_status = "completed"
        }
        for (var s = t.split(";"), c = 0; c < s.length; c++) if (s[c] && "string" == typeof s[c]) for (var l = 0; l < this.course.toc.tree.length; l++) for (var u = 0; u < this.course.toc.tree[l].pages.length; u++) this.course.toc.tree[l].pages[u].page_identifier == s[c] && (s[c + 1] && "1" == s[c + 1] ? this.course.toc.tree[l].pages[u].page_status = "visited" : s[c + 1] && "2" == s[c + 1] && (this.course.toc.tree[l].pages[u].page_status = "completed"));
        SCORM_TRACE && this.writeToDebug("Resume suspend_data=" + JSON.stringify(t)), SCORM_TRACE && this.writeToDebug("Resume suspend_data this.course.toc=" + JSON.stringify(this.course.toc));
        for (var p = 0; p < this.course.toc.tree.length; p++) for (var g = 0; g < this.course.toc.tree[p].pages.length; g++) for (var f = 0; f < this.course.toc.tree[p].pages[g].page_objectives.length; f++) "not attempted" == this.course.toc.tree[p].pages[g].page_objectives[f].page_status && (this.course.cmi.objectives[f].success_status = "unknown", this.course.cmi.objectives[f].score.raw = 0, this.course.cmi.objectives[f].score.min = 0, this.course.cmi.objectives[f].score.max = 0);
        SCORM_TRACE && this.writeToDebug("Resume API.LMSSetValue(cmi.core.lesson_location)=" + t), SCORM_TRACE && this.writeToDebug("Resume API.LMSSetValue(cmi.core.entry)=" + this.course.cmi.entry)
    }, this.onExitCourse = function () {
        if (!this.onBeforeUnloadTriggered && !this.gblDone) {
            var t = !1;
            if (this.course.cmi.completion_threshold && 1 * this.course.cmi.completion_threshold != this.course.cmi.completion_threshold) t = !0;
            else {
                for (var e = 0; e < this.course.toc.tree.length; e++) for (var r = 0; r < this.course.toc.tree[e].pages.length; r++) if (this.course.toc.tree[e].pages[r].page_status != this.course.toc.tree[e].pages[r].page_required_status) {
                    t = !0;
                    break
                }
                for (var n = 0; n < this.course.cmi.objectives.length; n++) if (this.course.cmi.objectives[n].success_status != this.course.cmi.objectives[n].success_status) {
                    t = !0;
                    break
                }
            }
            if (t && this.saveProgress(), this.course.runtime.exit_time = this.formatDate(new Date, "yyyy-mm-dd HH:MM:ss"), SCORM_TRACE && this.writeToDebug("onExitCourse API.LMSSetValue(cmi.core.exit)=" + this.course.runtime.exit_time), "suspendAll" != this.course.runtime.suspendAll) {
                try {
                    if (API.LMSGetValue("cmi.core.entry"), "ab-initio" == this.course.cmi.entry && (this.course.cmi.entry = "resume"), API.LMSSetValue("cmi.core.entry", this.course.cmi.entry), SCORM_TRACE && this.writeToDebug("onExitCourse API.LMSSetValue(cmi.core.entry)=" + this.course.cmi.entry), "resume" == this.course.cmi.entry) {
                        this.processSuspendData(), SCORM_TRACE && this.writeToDebug("onExitCourse API.LMSSetValue(cmi.core.lesson_location)=" + this.temp_suspend_data), SCORM_TRACE && this.writeToDebug("onExitCourse API.LMSSetValue(cmi.suspend_data)=" + this.temp_suspend_data)
                    } else API.LMSGetValue("cmi.suspend_data")
                } catch (t) {}
                try {
                    var o = API.LMSCommit("");
                    SCORM_TRACE && this.writeToDebug("onExitCourse API.LMSCommit: " + o)
                } catch (t) {}
            }
            if (this.gblDone = !0, this.course.runtime.suspendAll) try {
                API.LMSCommit(""), API.LMSFinish(""), SCORM_TRACE && this.writeToDebug("API.LMSFinish()")
            } catch (t) {} else {
                try {
                    API.LMSGetValue("cmi.core.lesson_location")
                } catch (t) {}
                try {
                    API.LMSCommit("")
                } catch (t) {}
                try {
                    API.LMSFinish("")
                } catch (t) {}
            }
        }
    }, this.onBeforeUnload = function () {
        this.onBeforeUnloadTriggered = !0, SCORM_TRACE && this.writeToDebug("onBeforeUnload");
        try {
            var t = this.course.runtime.lesson_location,
                e = API.LMSGetValue("cmi.core.lesson_location");
            if (t != e && (this.course.runtime.lesson_location = e, this.saveProgress()), "suspendAll" != this.course.runtime.suspendAll) {
                try {
                    var r = API.LMSCommit("");
                    SCORM_TRACE && this.writeToDebug("onBeforeUnload API.LMSCommit: " + r)
                } catch (t) {}
                try {
                    this.processSuspendData(), SCORM_TRACE && this.writeToDebug("onBeforeUnload API.LMSSetValue(cmi.suspend_data): " + this.temp_suspend_data), SCORM_TRACE && this.writeToDebug("onBeforeUnload API.LMSSetValue(cmi.core.lesson_location): " + this.temp_suspend_data)
                } catch (t) {}
            }
            this.course.runtime.lesson_location && this.course.runtime.lesson_location != this.course.toc.current.page.page_identifier && this.saveProgress()
        } catch (t) {}
    }, this.onUnload = function () {
        SCORM_TRACE && this.writeToDebug("onUnload");
        try {
            var t = API.LMSCommit("");
            SCORM_TRACE && this.writeToDebug("onUnload API.LMSCommit: " + t)
        } catch (t) {}
        try {
            API.LMSFinish(""), SCORM_TRACE && this.writeToDebug("onUnload API.LMSFinish()")
        } catch (t) {}
    }, this.setCourseProgressStatus = function () {
        for (var t = "", e = 0; e < this.course.toc.tree.length; e++) for (var r = 0; r < this.course.toc.tree[e].pages.length; r++) if (this.course.toc.tree[e].pages[r].page_status != this.course.toc.tree[e].pages[r].page_required_status) {
            t = "incomplete";
            break
        }
        for (var n = 0; n < this.course.cmi.objectives.length; n++) if (this.course.cmi.objectives[n].success_status != this.course.cmi.objectives[n].success_status) {
            t = "incomplete";
            break
        }
        for (var o = 0, i = 0; i < this.course.toc.tree.length; i++) for (var a = 0; a < this.course.toc.tree[i].pages.length; a++) this.course.toc.tree[i].pages[a].page_status == this.course.toc.tree[i].pages[a].page_required_status && (o += 1);
        this.course.cmi.score.raw = o, this.course.cmi.score.min = 0, this.course.cmi.score.max = this.course.toc.tree[0].pages.length, this.course.cmi.score.scaled = this.course.cmi.score.max > 0 ? 100 * (this.course.cmi.score.raw / this.course.cmi.score.max) : 0, o >= this.course.cmi.completion_threshold ? this.course.cmi.lesson_status = "completed" : t && (this.course.cmi.lesson_status = "incomplete"), t || (this.course.cmi.lesson_status = "completed"), SCORM_TRACE && this.writeToDebug("setCourseProgressStatus=" + t + "  cmi.lesson_status=" + this.course.cmi.lesson_status), SCORM_TRACE && this.writeToDebug("setCourseProgressStatus=" + t + "  cmi.score.raw=" + this.course.cmi.score.raw), SCORM_TRACE && this.writeToDebug("setCourseProgressStatus=" + t + "  cmi.score.max=" + this.course.cmi.score.max), SCORM_TRACE && this.writeToDebug("setCourseProgressStatus=" + t + "  cmi.score.scaled=" + this.course.cmi.score.scaled)
    }, this.setCourseProgressStatusPage = function (t) {
        for (var e = !1, r = 0; r < this.course.toc.tree.length; r++) for (var n = 0; n < this.course.toc.tree[r].pages.length; n++) if (this.course.toc.tree[r].pages[n].page_identifier == t.page_identifier) {
            this.course.toc.tree[r].pages[n].page_status = t.page_status, e = !0;
            break
        }
        if (e) {
            var o = t.page_status,
                i = !1;
            if (t.page_status != t.page_required_status) o = "incomplete", i = !0;
            var a = t.page_objectives.length;
            if (i || "completed" == t.page_status) for (var s = 0; s < t.page_objectives.length; s++) if (t.page_objectives[s].page_status != t.page_objectives[s].page_required_status) {
                o = "incomplete", i = !0;
                break
            }
            if (i) for (var s = 0; s < t.page_objectives.length; s++) if ("completed" == t.page_objectives[s].page_required_status && "incomplete" == t.page_objectives[s].page_status) {
                o = "incomplete";
                break
            }
            if (i || "completed" == t.page_status) {
                for (var c = 0, l = 0; l < this.course.toc.tree.length; l++) for (var u = 0; u < this.course.toc.tree[l].pages.length; u++) this.course.toc.tree[l].pages[u].page_status == this.course.toc.tree[l].pages[u].page_required_status && (c += 1);
                this.course.cmi.score.raw = c, this.course.cmi.score.min = 0, this.course.cmi.score.max = this.course.toc.tree[0].pages.length, this.course.cmi.score.scaled = this.course.cmi.score.max > 0 ? 100 * (this.course.cmi.score.raw / this.course.cmi.score.max) : 0, c >= this.course.cmi.completion_threshold ? this.course.cmi.lesson_status = "completed" : o && (this.course.cmi.lesson_status = "incomplete"), o || (this.course.cmi.lesson_status = "completed"), SCORM_TRACE && this.writeToDebug("setCourseProgressStatus=" + o + "  cmi.lesson_status=" + this.course.cmi.lesson_status), SCORM_TRACE && this.writeToDebug("setCourseProgressStatus=" + o + "  cmi.score.raw=" + this.course.cmi.score.raw), SCORM_TRACE && this.writeToDebug("setCourseProgressStatus=" + o + "  cmi.score.max=" + this.course.cmi.score.max), SCORM_TRACE && this.writeToDebug("setCourseProgressStatus=" + o + "  cmi.score.scaled=" + this.course.cmi.score.scaled)
            }
        }
    }, this.getCurrentTime = function () {
        return this.formatDate(new Date, "yyyy-mm-dd HH:MM:ss")
    }, this.loadCourseData = function () {
        var t = window.location.pathname,
            e = t.split("/");
        for (var r = 0; r < e.length; r++) 0 < e[r].length && (t = e[r]);
        var n = this.getCookie("SCORM2004_" + t);
        if (n && "string" == typeof n) {
            try {
                this.course.cmi.entry = API.LMSGetValue("cmi.core.entry")
            } catch (t) {}
            this.temp_suspend_data = n, SCORM_TRACE && this.writeToDebug("loadCourseData entry:" + this.course.cmi.entry), SCORM_TRACE && this.writeToDebug("loadCourseData API.LMSGetValue(cmi.suspend_data): " + this.temp_suspend_data), this.temp_suspend_data = this.replaceAll(this.temp_suspend_data, "&", "%26"), this.temp_suspend_data = this.replaceAll(this.temp_suspend_data, "?", "%3F"), this.resumeFromSuspendData(this.temp_suspend_data), SCORM_TRACE && this.writeToDebug("loadCourseData API.LMSGetValue(cmi.core.lesson_location): " + this.course.runtime.lesson_location)
        }
    }, this.get_cookie = function (t) {
        for (var e, r = t + "=", n = document.cookie.split(";"), o = 0; o < n.length; o++) {
            for (e = n[o];
                " " == e.charAt(0);) e = e.substring(1, e.length);
            if (0 == e.indexOf(r)) return e.substring(r.length, e.length)
        }
        return ""
    }, this.getCookie = function (t) {
        var e = "";
        if ("object" == typeof SCORM_API_2004) try {
            e = SCORM_API_2004.LMSGetValue(t)
        } catch (t) {} else e = this.get_cookie(t);
        return e
    }, this.checkPageIsCompleted = function () {
        var t = !1;
        return t
    }, this.replaceURLWithHTMLLinks = function (t) {
        return t = this.replaceAll(t, /((https?|ftp|www)\S+)/gi, '<a href="$1" target="_blank">$1</a>')
    }, this.formatDate = function (t, e) {
        if (null == e || "" == e) e = "yyyy-mm-dd HH:MM:ss";
        var r = t.getFullYear(),
            n = t.getMonth() + 1,
            o = t.getDate(),
            i = t.getHours(),
            a = t.getMinutes(),
            s = t.getSeconds(),
            c = e;
        return c = this.replaceAll(c, "yyyy", r), c = this.replaceAll(c, "mm", 10 > n ? "0" + n : n), c = this.replaceAll(c, "dd", 10 > o ? "0" + o : o), c = this.replaceAll(c, "HH", 10 > i ? "0" + i : i), c = this.replaceAll(c, "MM", 10 > a ? "0" + a : a), c = this.replaceAll(c, "ss", 10 > s ? "0" + s : s)
    }, this.trackObjective = function (t, e, r) {
        for (var n = 0; n < this.course.cmi.objectives.length; n++) if (this.course.cmi.objectives[n].id == t) {
            this.course.cmi.objectives[n].status = e, this.course.cmi.objectives[n].score.scaled = r;
            break
        }
    }, this.setDefaultObjective = function () {
        for (var t = 0; t < this.course.cmi.objectives.length; t++) {
            this.course.cmi.objectives[t].status = "unknown", this.course.cmi.objectives[t].score.raw = 0, this.course.cmi.objectives[t].score.min = 0, this.course.cmi.objectives[t].score.max = 0, this.course.cmi.objectives[t].score.scaled = 0
        }
    }, this.setProgressStatus = function () {
        if ("completed" != this.course.cmi.lesson_status) {
            var t = !1;
            if (this.course.cmi.completion_threshold && 1 * this.course.cmi.completion_threshold != this.course.cmi.completion_threshold) t = !0;
            else {
                for (var e = 0; e < this.course.toc.tree.length; e++) for (var r = 0; r < this.course.toc.tree[e].pages.length; r++) if (this.course.toc.tree[e].pages[r].page_status != this.course.toc.tree[e].pages[r].page_required_status) {
                    t = !0;
                    break
                }
                for (var n = 0; n < this.course.cmi.objectives.length; n++) if (this.course.cmi.objectives[n].success_status != this.course.cmi.objectives[n].success_status) {
                    t = !0;
                    break
                }
            }
            if (t) {
                this.course.cmi.completion_threshold && (t = !0);
                for (var o = 0; o < this.course.toc.tree.length; o++) for (var i = 0; i < this.course.toc.tree[o].pages.length; i++) if (this.course.toc.tree[o].pages[i].page_status == this.course.toc.tree[o].pages[i].page_required_status) {
                    t = !0;
                    break
                }
                for (var a = 0; a < this.course.cmi.objectives.length; a++) if (this.course.cmi.objectives[a].success_status == this.course.cmi.objectives[a].success_status) {
                    t = !0;
                    break
                }
            }
            t && (this.course.cmi.lesson_status = "incomplete", SCORM_TRACE && this.writeToDebug("setProgressStatus cmi.lesson_status=" + this.course.cmi.lesson_status), this.onBeforeUnload())
        }
    }, this.loadPageData = function (t) {
        var e = this.course.toc.current.page,
            r = t.split("|");
        e.page_identifier = r[0], e.page_status = r[1], e.page_required_status = r[2], e.page_type = r[3], e.page_url = r[4], e.page_load_time = r[5], e.page_title = r[6], e.page_objectives = r[7], this.course.toc.current.id = r[8], this.course.toc.current.index = r[9]
    }, this.savePageData = function () {
        var t = this.course.toc.current.page;
        return t.page_identifier + "|" + t.page_status + "|" + t.page_required_status + "|" + t.page_type + "|" + t.page_url + "|" + t.page_load_time + "|" + t.page_title + "|" + t.page_objectives + "|" + this.course.toc.current.id + "|" + this.course.toc.current.index
    }, this.saveProgress = function () {
        if (this.course.runtime.location_breadcrumb && "string" == typeof this.course.runtime.location_breadcrumb && (this.course.runtime.location_breadcrumb = this.replaceAll(this.course.runtime.location_breadcrumb, "&", "%26")), this.course.runtime.location_breadcrumb && ("" == this.course.runtime.location_breadcrumb || this.course.runtime.location_breadcrumb.split("|").length < 2)) return !1;
        this.setCourseProgressStatus(), this.course.runtime.suspendAll ? (this.processSuspendData(), this.saveSuspendData()) : (this.processSuspendData(), this.saveSuspendData(), this.onUnload())
    }, this.saveSuspendData = function () {
        if (this.course.runtime.location_breadcrumb) {
            try {
                this.processSuspendData(), SCORM_TRACE && this.writeToDebug("saveSuspendData API.LMSSetValue(cmi.suspend_data)=" + this.temp_suspend_data), SCORM_TRACE && this.writeToDebug("saveSuspendData API.LMSSetValue(cmi.core.lesson_location)=" + this.temp_suspend_data), API.LMSSetValue("cmi.suspend_data", this.temp_suspend_data), API.LMSSetValue("cmi.core.lesson_location", this.temp_suspend_data)
            } catch (t) {}
            return this.course.runtime.location_breadcrumb = null, !1
        }
        try {
            this.processSuspendData(), SCORM_TRACE && this.writeToDebug("saveSuspendData API.LMSSetValue(cmi.suspend_data)=" + this.temp_suspend_data), SCORM_TRACE && this.writeToDebug("saveSuspendData API.LMSSetValue(cmi.core.lesson_location)=" + this.temp_suspend_data), API.LMSSetValue("cmi.suspend_data", this.temp_suspend_data), API.LMSSetValue("cmi.core.lesson_location", this.temp_suspend_data)
        } catch (t) {}
        try {
            var t = API.LMSCommit("");
            SCORM_TRACE && this.writeToDebug("saveSuspendData API.LMSCommit: " + t)
        } catch (t) {}
    }, this.onRetry = function () {
        this.onBeforeUnloadTriggered = !1, this.course.runtime.location_breadcrumb = null, this.course.runtime.retry_limit > this.course.runtime.retry && (this.course.runtime.retry += 1, this.course.runtime.lesson_location = "", this.course.runtime.exit_time = "", this.course.runtime.entry = "ab-initio", API.LMSSetValue("cmi.core.entry", "ab-initio"), API.LMSCommit(""), window.location.reload())
    }, this.resetCourseData = function () {
        this.course.runtime.location_breadcrumb = null, this.course.runtime.retry_limit > this.course.runtime.retry && (this.course.runtime.retry += 1, this.course.runtime.lesson_location = "", this.course.runtime.exit_time = "", this.course.runtime.entry = "ab-initio", API.LMSSetValue("cmi.core.entry", "ab-initio"), API.LMSCommit(""))
    }, this.processSuspendData = function () {
        for (var t = "", e = [], r = [], n = 0; n < this.course.toc.tree.length; n++) for (var o = 0; o < this.course.toc.tree[n].pages.length; o++) {
            var i = this.course.toc.tree[n].pages[o];
            if (i.page_objectives = this.getTrackingObjectives(i.page_objectives), this.course.runtime.location_breadcrumb && 0 < this.course.runtime.location_breadcrumb.indexOf(i.page_identifier)) {
                i.page_status = "completed", i.page_required_status = "completed";
                for (var a = 0; a < i.page_objectives.length; a++) i.page_objectives[a].page_status = "completed", i.page_objectives[a].page_required_status = "completed"
            }
            if (i.page_type && i.page_url && (t += i.page_identifier + "|" + i.page_status + "|" + i.page_required_status + "|" + i.page_type + "|" + i.page_url + "|" + i.page_load_time + "|" + i.page_title + "|" + this.savePageObjectives(i.page_objectives) + "|" + this.course.toc.tree[n].id + "|" + o + ";", "incomplete" == i.page_status)) {
                e.push(i.page_identifier + "|" + i.page_status + "|" + i.page_required_status + "|" + i.page_type + "|" + i.page_url + "|" + i.page_load_time + "|" + i.page_title + "|" + this.savePageObjectives(i.page_objectives) + "|" + this.course.toc.tree[n].id + "|" + o);
                for (var s = 0; s < i.page_objectives.length; s++) "incomplete" == i.page_objectives[s].page_status && r.push(i.page_objectives[s].page_identifier + "|" + i.page_objectives[s].page_status + "|" + i.page_objectives[s].page_required_status + "|" + i.page_objectives[s].page_type + "|" + i.page_objectives[s].page_url + "|" + i.page_objectives[s].page_load_time + "|" + i.page_objectives[s].page_title + "|" + this.savePageObjectives(i.page_objectives) + "|" + i.page_identifier + "|" + s)
            }
        }
        if (e.length > 0) for (var c = 0; c < e.length; c++) {
            var l = e[c];
            for (var s = 0; s < r.length; s++) {
                var u = r[s].split("|");
                if (u[0] == l.split("|")[0]) {
                    t += u.join("|") + ";";
                    break
                }
            }
        }
        if (this.course.runtime.exit_time && (t += "runtime_exit_time|" + this.course.runtime.exit_time + ";"), this.course.runtime.entry && (t += "runtime_entry|" + this.course.runtime.entry + ";"), t += "breadcrumb|" + this.course.runtime.location_breadcrumb + ";", t += "retry|" + this.course.runtime.retry + ";", this.temp_suspend_data = t, SCORM_TRACE && this.writeToDebug("processSuspendData=" + t), SCORM_TRACE && this.writeToDebug("processSuspendData this.course.toc=" + JSON.stringify(this.course.toc)), "completed" != this.course.cmi.lesson_status && this.course.cmi.completion_threshold && this.course.cmi.score.scaled >= 1 * this.course.cmi.completion_threshold) {
            for (var p = 0; p < this.course.cmi.objectives.length; p++) this.course.cmi.objectives[p].score.raw > 0 && this.course.cmi.objectives[p].score.raw < this.course.cmi.objectives[p].score.max && (this.course.cmi.objectives[p].score.scaled = this.course.cmi.objectives[p].score.raw / this.course.cmi.objectives[p].score.max);
            this.course.cmi.lesson_status = "completed"
        }
        if (t += "lesson_status|" + this.course.cmi.lesson_status + ";", SCORM_TRACE && this.writeToDebug("processSuspendData this.course.cmi=" + JSON.stringify(this.course.cmi)), SCORM_TRACE && this.writeToDebug("processSuspendData this.course.runtime=" + JSON.stringify(this.course.runtime)), this.temp_suspend_data = this.replaceAll(this.temp_suspend_data, "&", "%26"), this.temp_suspend_data = this.replaceAll(this.temp_suspend_data, "?", "%3F"), SCORM_TRACE && this.writeToDebug("processSuspendData temp_suspend_data=" + this.temp_suspend_data), SCORM_TRACE && this.writeToDebug("processSuspendData temp_suspend_data=" + this.temp_suspend_data), this.temp_suspend_data.indexOf("SCORM_2004_STATE:") > -1) {
            var g = this.temp_suspend_data.split("SCORM_2004_STATE:");
            if (g && g.length > 0) {
                var f = g[0],
                    h = g[1].split("SCORM_2004_DELIMITER");
                if (h && h.length > 0) {
                    var m = "";
                    if (h[0] && "object" == typeof JSON) {
                        var d = JSON.parse(h[0]);
                        d && (m = JSON.stringify(d))
                    }
                    var p = "";
                    if (h[1] && "object" == typeof JSON) {
                        var v = JSON.parse(h[1]);
                        v && (p = JSON.stringify(v))
                    }
                    var y = f + "SCORM_2004_STATE:" + m + "SCORM_2004_DELIMITER" + p;
                    this.temp_suspend_data = y
                }
            }
        }
        return this.temp_suspend_data
    }, this.replaceAll = function (t, e, r) {
        return t = t.replace(new RegExp(e, "g"), r)
    }, this.getTrackingObjectives = function (t) {
        for (var e = 0; e < t.length; e++) {
            var r = t[e];
            if (r && "string" == typeof r) {
                var n = this.course.cmi.objectives[e];
                if (n && "object" == typeof n) {
                    var o = r.split("|");
                    if (o && 4 == o.length) {
                        var i = o[0];
                        n.id == i && (n.page_status = o[1], n.page_required_status = o[2], n.page_type = o[3])
                    }
                }
            }
        }
        return t
    }, this.savePageObjectives = function (t) {
        for (var e = "", r = 0; r < t.length; r++) {
            var n = t[r];
            if (n && "object" == typeof n) {
                var o = n.page_identifier + "|" + n.page_status + "|" + n.page_required_status + "|" + n.page_type + "|";
                e += o
            }
        }
        return e
    }, this.formatTime = function (t) {
        return 10 > t ? "0" + t : t
    }, this.onUnload = function () {
        this.course.runtime.exit_time = this.getCurrentTime();
        var t = API.LMSCommit("");
        SCORM_TRACE && this.writeToDebug("onUnload API.LMSCommit: " + t)
    }, this.onBeforeUnload = function () {
        if (!this.onBeforeUnloadTriggered) {
            this.course.runtime.exit_time = this.getCurrentTime(), this.onBeforeUnloadTriggered = !0;
            var t = API.LMSCommit("");
            SCORM_TRACE && this.writeToDebug("onBeforeUnload API.LMSCommit: " + t)
        }
    }, this.resumeFromSuspendData = function (t) {
        if (SCORM_TRACE && this.writeToDebug("resumeFromSuspendData suspend_data=" + t), t && "string" == typeof t && "" != t) {
            var e = this;
            t = this.replaceAll(t, "%26", "&"), t = this.replaceAll(t, "%3F", "?"), t = this.replaceAll(t, "%3D", "="), t = this.replaceAll(t, "%7C", "|"), this.temp_suspend_data = t;
            var r = t.split(";");
            if (SCORM_TRACE && this.writeToDebug("resumeFromSuspendData data_array=" + JSON.stringify(r)), r && r.length > 0) for (var n = 0; n < r.length; n++) {
                var o = r[n];
                if (SCORM_TRACE && this.writeToDebug("resumeFromSuspendData data=" + o), o && "string" == typeof o && "" != o) {
                    var i = o.split("|");
                    if (SCORM_TRACE && this.writeToDebug("resumeFromSuspendData data_values=" + JSON.stringify(i)), i && i.length > 0) {
                        var a = i[0];
                        if (a && "string" == typeof a) {
                            if ("breadcrumb" == a) {
                                var s = i[1];
                                if (s && "string" == typeof s) {
                                    this.course.runtime.location_breadcrumb = s;
                                    continue
                                }
                            }
                            if ("retry" == a) {
                                var c = i[1];
                                if (c && "string" == typeof c) {
                                    this.course.runtime.retry = parseInt(c);
                                    continue
                                }
                            }
                            if ("lesson_status" == a) {
                                var l = i[1];
                                if (l && "string" == typeof l) {
                                    this.course.cmi.lesson_status = l;
                                    continue
                                }
                            }
                            if ("runtime_exit_time" == a) {
                                var u = i[1];
                                if (u && "string" == typeof u) {
                                    this.course.runtime.exit_time = u;
                                    continue
                                }
                            }
                            if ("runtime_entry" == a) {
                                var p = i[1];
                                if (p && "string" == typeof p) {
                                    this.course.runtime.entry = p;
                                    continue
                                }
                            }
                            for (var g = 0; g < this.course.toc.tree.length; g++) for (var f = 0; f < this.course.toc.tree[g].pages.length; f++) {
                                var h = this.course.toc.tree[g].pages[f];
                                if (h.page_identifier == a) {
                                    h.page_status = i[1], h.page_required_status = i[2], h.page_type = i[3], h.page_url = i[4], h.page_load_time = i[5], h.page_title = i[6], h.page_objectives = e.loadPageObjectives(i[7]), this.course.toc.current.id = i[8], this.course.toc.current.index = i[9];
                                    continue
                                }
                            }
                        }
                    }
                }
            }
        }
    }, this.loadPageObjectives = function (t) {
        for (var e = t.split("|"), r = [], n = 0; n < e.length; n += 4) {
            var o = e[n],
                i = e[n + 1],
                a = e[n + 2],
                s = e[n + 3];
            r.push({
                page_identifier: o,
                page_status: i,
                page_required_status: a,
                page_type: s
            })
        }
        return r
    }, this.getPageTrackingObjectives = function (t) {
        var e = [];
        if (t) {
            for (var r = t.split("|"), n = 0; n < r.length; n += 4) {
                var o = r[n],
                    i = r[n + 1],
                    a = r[n + 2],
                    s = r[n + 3];
                e.push({
                    page_identifier: o,
                    page_status: i,
                    page_required_status: a,
                    page_type: s
                })
            }
            return e
        }
    }, this.loadRuntimeObjectives = function (t) {
        for (var e = t.split("|"), r = [], n = 0; n < e.length; n += 4) {
            var o = e[n],
                i = e[n + 1],
                a = e[n + 2],
                s = e[n + 3];
            r.push({
                id: o,
                success_status: i,
                score_raw: a,
                score_min: s
            })
        }
        return r
    }, this.loadObjectiveSuccessStatus = function (t) {
        if (this.course.cmi && this.course.cmi.objectives) {
            for (var e = 0; e < this.course.cmi.objectives.length; e++) {
                var r = this.course.cmi.objectives[e];
                if (r && r.id && r.id == t) return r.success_status
            }
            return "unknown"
        }
    }, this.loadObjectiveScoreRaw = function (t) {
        if (this.course.cmi && this.course.cmi.objectives) {
            for (var e = 0; e < this.course.cmi.objectives.length; e++) {
                var r = this.course.cmi.objectives[e];
                if (r && r.id && r.id == t) return r.score_raw
            }
            return 0
        }
    }, this.loadObjectiveScoreMin = function (t) {
        if (this.course.cmi && this.course.cmi.objectives) {
            for (var e = 0; e < this.course.cmi.objectives.length; e++) {
                var r = this.course.cmi.objectives[e];
                if (r && r.id && r.id == t) return r.score_min
            }
            return 0
        }
    }, this.loadObjectiveScoreMax = function (t) {
        if (this.course.cmi && this.course.cmi.objectives) {
            for (var e = 0; e < this.course.cmi.objectives.length; e++) {
                var r = this.course.cmi.objectives[e];
                if (r && r.id && r.id == t) return r.score_max
            }
            return 0
        }
    }, this.loadObjectiveScoreScaled = function (t) {
        if (this.course.cmi && this.course.cmi.objectives) {
            for (var e = 0; e < this.course.cmi.objectives.length; e++) {
                var r = this.course.cmi.objectives[e];
                if (r && r.id && r.id == t) return r.score_scaled
            }
            return 0
        }
    }, this.saveObjectiveScoreRaw = function (t, e) {
        for (var r = 0; r < this.course.cmi.objectives.length; r++) {
            var n = this.course.cmi.objectives[r];
            if (n && n.id && n.id == t) {
                n.score_raw = e;
                break
            }
        }
    }, this.saveObjectiveScoreMin = function (t, e) {
        for (var r = 0; r < this.course.cmi.objectives.length; r++) {
            var n = this.course.cmi.objectives[r];
            if (n && n.id && n.id == t) {
                n.score_min = e;
                break
            }
        }
    }, this.saveObjectiveScoreMax = function (t, e) {
        for (var r = 0; r < this.course.cmi.objectives.length; r++) {
            var n = this.course.cmi.objectives[r];
            if (n && n.id && n.id == t) {
                n.score_max = e;
                break
            }
        }
    }, this.saveObjectiveScoreScaled = function (t, e) {
        for (var r = 0; r < this.course.cmi.objectives.length; r++) {
            var n = this.course.cmi.objectives[r];
            if (n && n.id && n.id == t) {
                n.score_scaled = e;
                break
            }
        }
    }, this.saveObjectiveSuccessStatus = function (t, e) {
        for (var r = 0; r < this.course.cmi.objectives.length; r++) {
            var n = this.course.cmi.objectives[r];
            if (n && n.id && n.id == t) {
                n.success_status = e;
                break
            }
        }
    }, this.isDebugActive = function () {
        return SCORM_TRACE
    }, this.writeToDebug = function (t) {
        SCORM_TRACE && console.log(t)
    }, this.getCurrentTime = function () {
        var t = new Date,
            e = this.formatTime(t.getUTCHours()) + ":" + this.formatTime(t.getUTCMinutes()) + ":" + this.formatTime(t.getUTCSeconds());
        return e
    }, this.start = function () {
        SCORM_TRACE && this.writeToDebug("LMS SCORM start invoked");
        try {
            if ("undefined" == typeof API) return SCORM_TRACE && this.writeToDebug("API object not found. SCORM API is not supported."), !1;
            SCORM_TRACE && this.writeToDebug("API found. Version: " + API.version);
            var t = this.LMSInitialize();
            if (SCORM_TRACE && this.writeToDebug("LMSInitialize: " + t), !t) return SCORM_TRACE && this.writeToDebug("LMSInitialize failed."), !1;
            if (this.course.runtime.location_breadcrumb = API.LMSGetValue("cmi.core.lesson_location"), SCORM_TRACE && this.writeToDebug("location_breadcrumb=" + this.course.runtime.location_breadcrumb), SCORM_TRACE && this.writeToDebug("entry=" + API.LMSGetValue("cmi.core.entry")), "ab-initio" == API.LMSGetValue("cmi.core.entry") && (SCORM_TRACE && this.writeToDebug("entry=ab-initio. Initializing course progress..."), this.setCourseProgressStatus()), SCORM_TRACE && this.writeToDebug("exit mode: " + API.LMSGetValue("cmi.core.exit")), this.course.runtime.course_structure != this.course.runtime.course_structure_org) {
                SCORM_TRACE && this.writeToDebug("Course structure modified. Resetting suspend data..."), this.course.runtime.location_breadcrumb = null;
                var e = API.LMSCommit("");
                SCORM_TRACE && this.writeToDebug("LMSCommit: " + e)
            }
            return this.resumeFromSuspendData(API.LMSGetValue("cmi.suspend_data")), !0
        } catch (t) {
            SCORM_TRACE && this.writeToDebug("LMS SCORM start failed: " + t.message);
            return !1
        }
    }, this.finish = function () {
        SCORM_TRACE && this.writeToDebug("LMS SCORM finish invoked");
        try {
            return this.onUnload(), SCORM_TRACE && this.writeToDebug("LMSFinish invoked"), API.LMSFinish(""), SCORM_TRACE && this.writeToDebug("LMS SCORM finish completed"), !0
        } catch (t) {
            SCORM_TRACE && this.writeToDebug("LMS SCORM finish failed: " + t.message);
            return !1
        }
    }, this.setCourseProgressStatus = function () {
        if (SCORM_TRACE && this.writeToDebug("setCourseProgressStatus called"), "ab-initio" == API.LMSGetValue("cmi.core.entry")) {
            SCORM_TRACE && this.writeToDebug("Entry mode is ab-initio. Setting cmi.completion_status to incomplete..."), API.LMSSetValue("cmi.core.lesson_status", "incomplete");
            try {
                var t = API.LMSCommit("");
                SCORM_TRACE && this.writeToDebug("setCourseProgressStatus API.LMSCommit: " + t)
            } catch (t) {
                SCORM_TRACE && this.writeToDebug("setCourseProgressStatus API.LMSCommit failed: " + t.message)
            }
        }
    }, this.trackPage = function (t) {
        if (SCORM_TRACE && this.writeToDebug("trackPage called: " + t), t && "string" == typeof t) {
            var e = t.split("|");
            if (e && 10 == e.length) {
                var r = e[0],
                    n = e[1],
                    o = e[2],
                    i = e[3],
                    a = e[4],
                    s = e[5],
                    c = e[6],
                    l = e[7],
                    u = e[8],
                    p = e[9];
                if (SCORM_TRACE && this.writeToDebug("trackPage page_identifier=" + r), SCORM_TRACE && this.writeToDebug("trackPage page_status=" + n), SCORM_TRACE && this.writeToDebug("trackPage page_required_status=" + o), SCORM_TRACE && this.writeToDebug("trackPage page_type=" + i), SCORM_TRACE && this.writeToDebug("trackPage page_url=" + a), SCORM_TRACE && this.writeToDebug("trackPage page_load_time=" + s), SCORM_TRACE && this.writeToDebug("trackPage page_title=" + c), SCORM_TRACE && this.writeToDebug("trackPage objectives=" + l), SCORM_TRACE && this.writeToDebug("trackPage chapter_id=" + u), SCORM_TRACE && this.writeToDebug("trackPage page_index=" + p), l && "string" == typeof l && "" != l) {
                    var g = this.getPageTrackingObjectives(l);
                    if (g && g.length > 0) {
                        SCORM_TRACE && this.writeToDebug("trackPage page_objectives=" + JSON.stringify(g));
                        for (var f = 0; f < g.length; f++) {
                            var h = g[f];
                            if (h && h.page_identifier && h.page_status && h.page_required_status && h.page_type) {
                                var m = this.loadObjectiveSuccessStatus(h.page_identifier);
                                if (m && "unknown" != m && "passed" != m && "completed" != m) {
                                    if ("required" == h.page_required_status) {
                                        var d = this.loadObjectiveScoreRaw(h.page_identifier),
                                            v = this.loadObjectiveScoreMin(h.page_identifier);
                                        if (SCORM_TRACE && this.writeToDebug("trackPage objective_id=" + h.page_identifier), SCORM_TRACE && this.writeToDebug("trackPage objective_status=" + m), SCORM_TRACE && this.writeToDebug("trackPage objective_score_raw=" + d), SCORM_TRACE && this.writeToDebug("trackPage objective_score_min=" + v), SCORM_TRACE && this.writeToDebug("trackPage page_status=" + n), SCORM_TRACE && this.writeToDebug("trackPage page_status=" + n), "completed" == n) {
                                            if (SCORM_TRACE && this.writeToDebug("trackPage page_status is completed. Updating objectives..."), d != v) {
                                                var y = v;
                                                SCORM_TRACE && this.writeToDebug("trackPage Updating raw score to min: " + y), this.saveObjectiveScoreRaw(h.page_identifier, y)
                                            }
                                            var b = this.loadObjectiveScoreMax(h.page_identifier),
                                                _ = this.loadObjectiveScoreScaled(h.page_identifier);
                                            SCORM_TRACE && this.writeToDebug("trackPage objective_score_max=" + b), SCORM_TRACE && this.writeToDebug("trackPage objective_score_scaled=" + _), SCORM_TRACE && this.writeToDebug("trackPage page_status=" + n), SCORM_TRACE && this.writeToDebug("trackPage page_status=" + n), d != b && (SCORM_TRACE && this.writeToDebug("trackPage Updating raw score to max: " + b), this.saveObjectiveScoreRaw(h.page_identifier, b)), _ != 1 && (SCORM_TRACE && this.writeToDebug("trackPage Updating scaled score to 1"), this.saveObjectiveScoreScaled(h.page_identifier, 1))
                                        } else if ("incomplete" == n && d > v) {
                                            var w = v;
                                            SCORM_TRACE && this.writeToDebug("trackPage Updating raw score to min: " + w), this.saveObjectiveScoreRaw(h.page_identifier, w)
                                        }
                                    }
                                } else if (SCORM_TRACE && this.writeToDebug("trackPage objective_status=unknown, passed, or completed. Ignoring..."), SCORM_TRACE && this.writeToDebug("trackPage page_status=" + n), "completed" == n) {
                                    var P = this.loadObjectiveScoreMax(h.page_identifier),
                                        S = this.loadObjectiveScoreScaled(h.page_identifier);
                                    SCORM_TRACE && this.writeToDebug("trackPage Updating raw score to max: " + P), this.saveObjectiveScoreRaw(h.page_identifier, P), SCORM_TRACE && this.writeToDebug("trackPage Updating scaled score to 1"), this.saveObjectiveScoreScaled(h.page_identifier, 1)
                                }
                            }
                        }
                    }
                }
                if (r && "string" == typeof r) {
                    for (var T = !1, E = 0; E < this.course.toc.tree.length; E++) for (var O = 0; O < this.course.toc.tree[E].pages.length; O++) {
                        var C = this.course.toc.tree[E].pages[O];
                        if (C.page_identifier == r) {
                            SCORM_TRACE && this.writeToDebug("trackPage page_identifier match");
                            var I = C.page_status,
                                A = C.page_required_status,
                                R = C.page_type,
                                L = C.page_url,
                                M = C.page_load_time,
                                U = C.page_title,
                                D = C.page_objectives;
                            if (SCORM_TRACE && this.writeToDebug("trackPage page_status=" + I), SCORM_TRACE && this.writeToDebug("trackPage page_required_status=" + A), SCORM_TRACE && this.writeToDebug("trackPage page_type=" + R), SCORM_TRACE && this.writeToDebug("trackPage page_url=" + L), SCORM_TRACE && this.writeToDebug("trackPage page_load_time=" + M), SCORM_TRACE && this.writeToDebug("trackPage page_title=" + U), SCORM_TRACE && this.writeToDebug("trackPage page_objectives=" + JSON.stringify(D)), T = !0, "completed" != I) {
                                if ("completed" == n) {
                                    if (A && "string" == typeof A && "" != A && "required" == A) {
                                        var k = 0;
                                        if (SCORM_TRACE && this.writeToDebug("trackPage Updating objectives..."), D && D.length > 0) for (var E = 0; E < D.length; E++) {
                                            var h = D[E];
                                            if (h && h.page_identifier && h.page_status && h.page_required_status && h.page_type) {
                                                var d = this.loadObjectiveScoreRaw(h.page_identifier),
                                                    v = this.loadObjectiveScoreMin(h.page_identifier);
                                                if (SCORM_TRACE && this.writeToDebug("trackPage objective_id=" + h.page_identifier), SCORM_TRACE && this.writeToDebug("trackPage objective_score_raw=" + d), SCORM_TRACE && this.writeToDebug("trackPage objective_score_min=" + v), d != v) {
                                                    var y = v;
                                                    SCORM_TRACE && this.writeToDebug("trackPage Updating raw score to min: " + y), this.saveObjectiveScoreRaw(h.page_identifier, y), k++
                                                }
                                                var b = this.loadObjectiveScoreMax(h.page_identifier),
                                                    _ = this.loadObjectiveScoreScaled(h.page_identifier);
                                                if (SCORM_TRACE && this.writeToDebug("trackPage objective_score_max=" + b), SCORM_TRACE && this.writeToDebug("trackPage objective_score_scaled=" + _), d != b) {
                                                    var w = b;
                                                    SCORM_TRACE && this.writeToDebug("trackPage Updating raw score to max: " + w), this.saveObjectiveScoreRaw(h.page_identifier, w), k++
                                                }
                                                _ != 1 && (SCORM_TRACE && this.writeToDebug("trackPage Updating scaled score to 1"), this.saveObjectiveScoreScaled(h.page_identifier, 1), k++)
                                            }
                                        }
                                        if (SCORM_TRACE && this.writeToDebug("trackPage Updating page_status to completed"), I = "completed", C.page_status = I, T = !1, k > 0) {
                                            var j = this.saveSuspendData(C);
                                            SCORM_TRACE && this.writeToDebug("trackPage Updating suspend_data: " + j)
                                        }
                                    }
                                } else if ("incomplete" == n) {
                                    if (A && "string" == typeof A && "" != A && "required" == A) {
                                        var k = 0;
                                        if (SCORM_TRACE && this.writeToDebug("trackPage Updating objectives..."), D && D.length > 0) for (var E = 0; E < D.length; E++) {
                                            var h = D[E];
                                            if (h && h.page_identifier && h.page_status && h.page_required_status && h.page_type) {
                                                var d = this.loadObjectiveScoreRaw(h.page_identifier),
                                                    v = this.loadObjectiveScoreMin(h.page_identifier);
                                                if (SCORM_TRACE && this.writeToDebug("trackPage objective_id=" + h.page_identifier), SCORM_TRACE && this.writeToDebug("trackPage objective_score_raw=" + d), SCORM_TRACE && this.writeToDebug("trackPage objective_score_min=" + v), d != v) {
                                                    var w = v;
                                                    SCORM_TRACE && this.writeToDebug("trackPage Updating raw score to min: " + w), this.saveObjectiveScoreRaw(h.page_identifier, w), k++
                                                }
                                            }
                                        }
                                        if (SCORM_TRACE && this.writeToDebug("trackPage Updating page_status to incomplete"), I = "incomplete", C.page_status = I, T = !1, k > 0) {
                                            var j = this.saveSuspendData(C);
                                            SCORM_TRACE && this.writeToDebug("trackPage Updating suspend_data: " + j)
                                        }
                                    }
                                }
                            }
                            break
                        }
                    }
                    if (T) {
                        SCORM_TRACE && this.writeToDebug("trackPage page_identifier not found. Creating new page entry..."), this.createPageEntry(r, n, o, i, a, s, c, l, u, p)
                    }
                }
            }
        }
    }, this.createPageEntry = function (t, e, r, n, o, i, a, s, c, l) {
        if (SCORM_TRACE && this.writeToDebug("createPageEntry called: " + t), t && "string" == typeof t) {
            var u = new Date;
            if (SCORM_TRACE && this.writeToDebug("createPageEntry page_identifier=" + t), SCORM_TRACE && this.writeToDebug("createPageEntry page_status=" + e), SCORM_TRACE && this.writeToDebug("createPageEntry page_required_status=" + r), SCORM_TRACE && this.writeToDebug("createPageEntry page_type=" + n), SCORM_TRACE && this.writeToDebug("createPageEntry page_url=" + o), SCORM_TRACE && this.writeToDebug("createPageEntry page_load_time=" + i), SCORM_TRACE && this.writeToDebug("createPageEntry page_title=" + a), SCORM_TRACE && this.writeToDebug("createPageEntry objectives=" + s), SCORM_TRACE && this.writeToDebug("createPageEntry chapter_id=" + c), SCORM_TRACE && this.writeToDebug("createPageEntry page_index=" + l), s && "string" == typeof s && "" != s) {
                var p = this.getPageTrackingObjectives(s);
                if (p && p.length > 0) {
                    SCORM_TRACE && this.writeToDebug("createPageEntry page_objectives=" + JSON.stringify(p));
                    for (var g = [], f = 0; f < p.length; f++) {
                        var h = p[f];
                        if (h && h.page_identifier && h.page_status && h.page_required_status && h.page_type) {
                            var m = this.loadObjectiveSuccessStatus(h.page_identifier);
                            if (m && "unknown" != m && "passed" != m && "completed" != m) {
                                if ("required" == h.page_required_status) {
                                    var d = this.loadObjectiveScoreRaw(h.page_identifier),
                                        v = this.loadObjectiveScoreMin(h.page_identifier);
                                    if (SCORM_TRACE && this.writeToDebug("createPageEntry objective_id=" + h.page_identifier), SCORM_TRACE && this.writeToDebug("createPageEntry objective_status=" + m), SCORM_TRACE && this.writeToDebug("createPageEntry objective_score_raw=" + d), SCORM_TRACE && this.writeToDebug("createPageEntry objective_score_min=" + v), d != v) {
                                        var y = v;
                                        SCORM_TRACE && this.writeToDebug("createPageEntry Updating raw score to min: " + y), this.saveObjectiveScoreRaw(h.page_identifier, y)
                                    }
                                    var b = this.loadObjectiveScoreMax(h.page_identifier),
                                        _ = this.loadObjectiveScoreScaled(h.page_identifier);
                                    if (SCORM_TRACE && this.writeToDebug("createPageEntry objective_score_max=" + b), SCORM_TRACE && this.writeToDebug("createPageEntry objective_score_scaled=" + _), d != b) {
                                        var w = b;
                                        SCORM_TRACE && this.writeToDebug("createPageEntry Updating raw score to max: " + w), this.saveObjectiveScoreRaw(h.page_identifier, w)
                                    }
                                    _ != 1 && (SCORM_TRACE && this.writeToDebug("createPageEntry Updating scaled score to 1"), this.saveObjectiveScoreScaled(h.page_identifier, 1))
                                }
                                var P = this.loadObjectiveScoreRaw(h.page_identifier);
                                if (P && !isNaN(P)) {
                                    var S = parseFloat(P);
                                    g.push(S)
                                }
                            }
                        }
                    }
                    if (g && g.length > 0) {
                        var T = g.reduce(function (t, e) {
                            return t + e
                        });
                        SCORM_TRACE && this.writeToDebug("createPageEntry total_score=" + T), this.saveSuspendDataTotalScore(T)
                    }
                }
            }
            if (t && "string" == typeof t) {
                for (var E = !1, O = 0; O < this.course.toc.tree.length; O++) for (var C = 0; C < this.course.toc.tree[O].pages.length; C++) {
                    var I = this.course.toc.tree[O].pages[C];
                    if (I.page_identifier == t) {
                        SCORM_TRACE && this.writeToDebug("createPageEntry page_identifier match"), E = !0;
                        var A = I.page_status,
                            R = I.page_required_status,
                            L = I.page_type,
                            M = I.page_url,
                            U = I.page_load_time,
                            D = I.page_title,
                            k = I.page_objectives;
                        if (SCORM_TRACE && this.writeToDebug("createPageEntry page_status=" + A), SCORM_TRACE && this.writeToDebug("createPageEntry page_required_status=" + R), SCORM_TRACE && this.writeToDebug("createPageEntry page_type=" + L), SCORM_TRACE && this.writeToDebug("createPageEntry page_url=" + M), SCORM_TRACE && this.writeToDebug("createPageEntry page_load_time=" + U), SCORM_TRACE && this.writeToDebug("createPageEntry page_title=" + D), SCORM_TRACE && this.writeToDebug("createPageEntry page_objectives=" + JSON.stringify(k)), "completed" != A) {
                            if ("completed" == e) {
                                if (R && "string" == typeof R && "" != R && "required" == R) {
                                    var k = I.page_objectives;
                                    if (SCORM_TRACE && this.writeToDebug("createPageEntry Updating objectives..."), k && k.length > 0) for (var O = 0; O < k.length; O++) {
                                        var h = k[O];
                                        if (h && h.page_identifier && h.page_status && h.page_required_status && h.page_type) {
                                            var d = this.loadObjectiveScoreRaw(h.page_identifier),
                                                v = this.loadObjectiveScoreMin(h.page_identifier);
                                            if (SCORM_TRACE && this.writeToDebug("createPageEntry objective_id=" + h.page_identifier), SCORM_TRACE && this.writeToDebug("createPageEntry objective_score_raw=" + d), SCORM_TRACE && this.writeToDebug("createPageEntry objective_score_min=" + v), d != v) {
                                                var w = v;
                                                SCORM_TRACE && this.writeToDebug("createPageEntry Updating raw score to min: " + w), this.saveObjectiveScoreRaw(h.page_identifier, w)
                                            }
                                            var b = this.loadObjectiveScoreMax(h.page_identifier),
                                                _ = this.loadObjectiveScoreScaled(h.page_identifier);
                                            if (SCORM_TRACE && this.writeToDebug("createPageEntry objective_score_max=" + b), SCORM_TRACE && this.writeToDebug("createPageEntry objective_score_scaled=" + _), d != b) {
                                                var w = b;
                                                SCORM_TRACE && this.writeToDebug("createPageEntry Updating raw score to max: " + w), this.saveObjectiveScoreRaw(h.page_identifier, w)
                                            }
                                            _ != 1 && (SCORM_TRACE && this.writeToDebug("createPageEntry Updating scaled score to 1"), this.saveObjectiveScoreScaled(h.page_identifier, 1))
                                        }
                                    }
                                    if (SCORM_TRACE && this.writeToDebug("createPageEntry Updating page_status to completed"), A = "completed", I.page_status = A, E = !1, k && k.length > 0) {
                                        var j = this.saveSuspendData(I);
                                        SCORM_TRACE && this.writeToDebug("createPageEntry Updating suspend_data: " + j)
                                    }
                                }
                            } else if ("incomplete" == e) {
                                if (R && "string" == typeof R && "" != R && "required" == R) {
                                    var k = I.page_objectives;
                                    if (SCORM_TRACE && this.writeToDebug("createPageEntry Updating objectives..."), k && k.length > 0) for (var O = 0; O < k.length; O++) {
                                        var h = k[O];
                                        if (h && h.page_identifier && h.page_status && h.page_required_status && h.page_type) {
                                            var d = this.loadObjectiveScoreRaw(h.page_identifier),
                                                v = this.loadObjectiveScoreMin(h.page_identifier);
                                            if (SCORM_TRACE && this.writeToDebug("createPageEntry objective_id=" + h.page_identifier), SCORM_TRACE && this.writeToDebug("createPageEntry objective_score_raw=" + d), SCORM_TRACE && this.writeToDebug("createPageEntry objective_score_min=" + v), d != v) {
                                                var w = v;
                                                SCORM_TRACE && this.writeToDebug("createPageEntry Updating raw score to min: " + w), this.saveObjectiveScoreRaw(h.page_identifier, w)
                                            }
                                        }
                                    }
                                    if (SCORM_TRACE && this.writeToDebug("createPageEntry Updating page_status to incomplete"), A = "incomplete", I.page_status = A, E = !1, k && k.length > 0) {
                                        var j = this.saveSuspendData(I);
                                        SCORM_TRACE && this.writeToDebug("createPageEntry Updating suspend_data: " + j)
                                    }
                                }
                            }
                        }
                        break
                    }
                }
                E || (SCORM_TRACE && this.writeToDebug("createPageEntry page_identifier not found. Creating new page entry..."), this.addPageToTree(t, e, r, n, o, i, a, s, c, l))
            }
        }
    }, this.updateObjectiveProgress = function () {
        if (SCORM_TRACE && this.writeToDebug("updateObjectiveProgress called"), this.course.toc.tree && this.course.toc.tree.length > 0) for (var t = 0; t < this.course.toc.tree.length; t++) for (var e = 0; e < this.course.toc.tree[t].pages.length; e++) {
            var r = this.course.toc.tree[t].pages[e];
            if (r && r.page_objectives && r.page_objectives.length > 0) {
                for (var n = [], o = 0; o <script r.page_objectives.length; o++) {
                    var i = r.page_objectives[o];
                    if (i && i.page_identifier && i.page_status && i.page_required_status && i.page_type) {
                        var a = this.loadObjectiveSuccessStatus(i.page_identifier);
                        if (a && "unknown" != a && "passed" != a && "completed" != a) {
                            if ("required" == i.page_required_status) {
                                var s = this.loadObjectiveScoreRaw(i.page_identifier),
                                    c = this.loadObjectiveScoreMin(i.page_identifier);
                                if (SCORM_TRACE && this.writeToDebug("updateObjectiveProgress objective_id=" + i.page_identifier), SCORM_TRACE && this.writeToDebug("updateObjectiveProgress objective_status=" + a), SCORM_TRACE && this.writeToDebug("updateObjectiveProgress objective_score_raw=" + s), SCORM_TRACE && this.writeToDebug("updateObjectiveProgress objective_score_min=" + c), s != c) {
                                    var l = c;
                                    SCORM_TRACE && this.writeToDebug("updateObjectiveProgress Updating raw score to min: " + l), this.saveObjectiveScoreRaw(i.page_identifier, l)
                                }
                                var u = this.loadObjectiveScoreMax(i.page_identifier),
                                    p = this.loadObjectiveScoreScaled(i.page_identifier);
                                if (SCORM_TRACE && this.writeToDebug("updateObjectiveProgress objective_score_max=" + u), SCORM_TRACE && this.writeToDebug("updateObjectiveProgress objective_score_scaled=" + p), s != u) {
                                    var l = u;
                                    SCORM_TRACE && this.writeToDebug("updateObjectiveProgress Updating raw score to max: " + l), this.saveObjectiveScoreRaw(i.page_identifier, l)
                                }
                                p != 1 && (SCORM_TRACE && this.writeToDebug("updateObjectiveProgress Updating scaled score to 1"), this.saveObjectiveScoreScaled(i.page_identifier, 1))
                            }
                            var g = this.loadObjectiveScoreRaw(i.page_identifier);
                            if (g && !isNaN(g)) {
                                var f = parseFloat(g);
                                n.push(f)
                            }
                        }
                    }
                }
                if (n && n.length > 0) {
                    var h = n.reduce(function (t, e) {
                        return t + e
                    });
                    SCORM_TRACE && this.writeToDebug("updateObjectiveProgress total_score=" + h), this.saveSuspendDataTotalScore(h)
                }
            }
        }
    }, this.loadObjectiveSuccessStatus = function (t) {
        if (t && "string" == typeof t) {
            var e = "cmi.objectives." + t + ".success_status";
            return SCORM_TRACE && this.writeToDebug("loadObjectiveSuccessStatus key=" + e), this.getValue(e)
        }
        return null
    }, this.saveObjectiveSuccessStatus = function (t, e) {
        if (t && "string" == typeof t && e && "string" == typeof e) {
            var r = "cmi.objectives." + t + ".success_status";
            SCORM_TRACE && this.writeToDebug("saveObjectiveSuccessStatus key=" + r + ", value=" + e), this.setValue(r, e)
        }
    }, this.loadObjectiveScoreRaw = function (t) {
        if (t && "string" == typeof t) {
            var e = "cmi.objectives." + t + ".score.raw";
            return SCORM_TRACE && this.writeToDebug("loadObjectiveScoreRaw key=" + e), this.getValue(e)
        }
        return null
    }, this.saveObjectiveScoreRaw = function (t, e) {
        if (t && "string" == typeof t && e && !isNaN(e)) {
            var r = "cmi.objectives." + t + ".score.raw";
            SCORM_TRACE && this.writeToDebug("saveObjectiveScoreRaw key=" + r + ", value=" + e), this.setValue(r, e)
        }
    }, this.loadObjectiveScoreMin = function (t) {
        if (t && "string" == typeof t) {
            var e = "cmi.objectives." + t + ".score.min";
            return SCORM_TRACE && this.writeToDebug("loadObjectiveScoreMin key=" + e), this.getValue(e)
        }
        return null
    }, this.loadObjectiveScoreMax = function (t) {
        if (t && "string" == typeof t) {
            var e = "cmi.objectives." + t + ".score.max";
            return SCORM_TRACE && this.writeToDebug("loadObjectiveScoreMax key=" + e), this.getValue(e)
        }
        return null
    }, this.loadObjectiveScoreScaled = function (t) {
        if (t && "string" == typeof t) {
            var e = "cmi.objectives." + t + ".score.scaled";
            return SCORM_TRACE && this.writeToDebug("loadObjectiveScoreScaled key=" + e), this.getValue(e)
        }
        return null
    }, this.saveObjectiveScoreScaled = function (t, e) {
        if (t && "string" == typeof t && e && !isNaN(e)) {
            var r = "cmi.objectives." + t + ".score.scaled";
            SCORM_TRACE && this.writeToDebug("saveObjectiveScoreScaled key=" + r + ", value=" + e), this.setValue(r, e)
        }
    }, this.loadSuspendDataTotalScore = function () {
        var t = "cmi.suspend_data.total_score";
        return SCORM_TRACE && this.writeToDebug("loadSuspendDataTotalScore key=" + t), this.getValue(t)
    }, this.saveSuspendDataTotalScore = function (t) {
        t && !isNaN(t) && (t = parseFloat(t), SCORM_TRACE && this.writeToDebug("saveSuspendDataTotalScore key=cmi.suspend_data.total_score, value=" + t), this.setValue("cmi.suspend_data.total_score", t))
    }, this.loadSuspendData = function (t) {
        if (t && "string" == typeof t.page_identifier) {
            var e = "cmi.suspend_data." + t.page_identifier;
            return SCORM_TRACE && this.writeToDebug("loadSuspendData key=" + e), this.getValue(e)
        }
        return null
    }, this.saveSuspendData = function (t) {
        if (t && "string" == typeof t.page_identifier) {
            var e = "cmi.suspend_data." + t.page_identifier,
                r = JSON.stringify({
                    page_status: t.page_status,
                    page_required_status: t.page_required_status,
                    page_type: t.page_type,
                    page_url: t.page_url,
                    page_load_time: t.page_load_time,
                    page_title: t.page_title,
                    page_objectives: t.page_objectives
                });
            SCORM_TRACE && this.writeToDebug("saveSuspendData key=" + e + ", value=" + r), this.setValue(e, r);
            return r;
        }
        return null;
    };

    this.setValue = function (key, value) {
        // Implement the logic to set the SCORM value using the provided key and value.
    };

    this.getValue = function (key) {
        // Implement the logic to get the SCORM value using the provided key.
    };

    this.writeToDebug = function (message) {
        // Implement the logic to write messages to a debug log.
    };
}

// Create an instance of the SCORM API
var scorm = new SCORMAPI();

// Example usage:
scorm.trackPage(pageIdentifier, pageStatus, pageRequiredStatus, pageType, pageUrl, pageLoadTime, pageTitle, pageObjectives, chapterId, pageIndex);

// This code snippet defines a JavaScript class called `SCORMAPI` that simulates a simplified SCORM API for tracking and managing e-learning course progress. The class includes methods for tracking page views, updating objectives, and saving/retrieving SCORM data.

// Here's an overview of the key methods and their purposes:

// - `trackPage`: This method is used to track user progress when a new page is viewed. It takes various parameters related to the page, such as page identifier, status, required status, type, URL, load time, objectives, chapter ID, and page index. It updates objective scores and page statuses based on certain conditions.

// - `createPageEntry`: This method creates a new entry for a page in the course's table of contents (TOC) if it doesn't exist. It also updates objectives and page statuses.

// - `updateObjectiveProgress`: This method updates the progress of objectives by calculating scores based on various criteria.

// - Methods like `loadObjectiveSuccessStatus`, `saveObjectiveSuccessStatus`, `loadObjectiveScoreRaw`, `saveObjectiveScoreRaw`, `loadObjectiveScoreMin`, `loadObjectiveScoreMax`, `loadObjectiveScoreScaled`, and `saveObjectiveScoreScaled` are used to interact with objective-related data.

// - Methods like `loadSuspendData`, `saveSuspendData`, `loadSuspendDataTotalScore`, and `saveSuspendDataTotalScore` are used to handle SCORM data storage and retrieval.

// - `setValue` and `getValue` methods are placeholders for actual SCORM API calls to set and retrieve SCORM data.

// - `writeToDebug` is a placeholder for writing debug messages.

// This code snippet is a simplified example and doesn't include actual SCORM API implementations. You would need to implement the `setValue` and `getValue` methods to communicate with a real SCORM runtime environment, such as an LMS. Similarly, you should implement `writeToDebug` to log messages to an appropriate location for debugging.

// In your real application, you would need to integrate this code with your e-learning course to handle SCORM tracking and communication with the LMS.