<?php
session_start();
include("../config/db.php");

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'student') {
    header("Location: ../login.php");
    exit;
}

$exam_id = $_GET['exam_id'] ?? 0;
$result = mysqli_query($conn, "SELECT * FROM exams WHERE exam_id=$exam_id");
$exam = mysqli_fetch_assoc($result);

if (!$exam) {
    echo "<div class='container'><h2>Exam not found</h2></div>";
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Exam</title>

<link rel="stylesheet" href="/online_exam_system/assets/css/style.css">

<script src="https://cdn.jsdelivr.net/npm/face-api.js"></script>

<style>
.option{
    width:100%;
    padding:12px;
    margin:10px 0;
    background:#eef1ff;
    border-radius:10px;
    cursor:pointer;
}
.option .left{
    display:flex;
    align-items:center;
    gap:10px;
}
.option input[type="radio"]{
    margin:0;
}
</style>
</head>

<body>

<div class="container">

<h2><?= htmlspecialchars($exam['title']) ?></h2>
<p>Time: <?= $exam['duration'] ?> minutes</p>

<button id="startBtn">Start Exam</button>

<br><br>

<video id="cam" autoplay muted style="width:200px;border-radius:12px;"></video>

<h3 id="timer"></h3>

<form method="POST" action="result.php" id="examForm">
<input type="hidden" name="exam_id" value="<?= $exam_id ?>">
<div id="questions"></div>
</form>

</div>

<script>

/* LOAD QUESTIONS */
fetch("../ajax/load_questions.php?exam_id=<?= $exam_id ?>")
.then(r=>r.json())
.then(res=>{

let questions = res.data;
let current = 0;
let answers = {};

/* RENDER ONE QUESTION */
function renderQuestion(){

    let q = questions[current];

    document.getElementById("questions").innerHTML = `
    <div class="card">

    <p><b>Q${current+1}. ${q.question}</b></p>

    ${["A","B","C","D"].map(opt=>{
        let value = q["option_"+opt.toLowerCase()];
        return `
        <label class="option">
        <div class="left">
        <input type="radio"
               name="temp_answer"
               value="${opt}"
               ${answers[q.question_id]===opt ? "checked" : ""}
        >
        <span>${value}</span>
        </div>
        </label>`;
    }).join("")}

    <div style="display:flex;justify-content:space-between;margin-top:15px;">

        <button type="button" onclick="prevQ()" ${current===0?"disabled":""}>
            Previous
        </button>

        ${current < questions.length-1
            ? `<button type="button" onclick="nextQ()">Next</button>`
            : `<button type="button" onclick="finalSubmit()">Submit</button>`
        }

    </div>

    </div>
    `;

    document.querySelectorAll("input[name='temp_answer']").forEach(r=>{
        r.onchange = ()=>{
            answers[q.question_id] = r.value;
        };
    });
}

/* NAVIGATION */
window.nextQ = function(){
    current++;
    renderQuestion();
}

window.prevQ = function(){
    current--;
    renderQuestion();
}

/* FINAL SUBMIT */
window.finalSubmit = function(){

    let form = document.getElementById("examForm");

    for(let qid in answers){
        let input = document.createElement("input");
        input.type = "hidden";
        input.name = `answer[${qid}]`;
        input.value = answers[qid];
        form.appendChild(input);
    }

    form.submit();
}

/* INITIAL LOAD */
renderQuestion();

});

/* GLOBALS */
let time, timer;
let warnings = 0;
let examStarted = false;
let examSubmitted = false;
let needFSClick = false;

const MODEL_PATH = "/online_exam_system/models";

/* START */
document.getElementById("startBtn").onclick = async ()=>{

    examStarted = true;

    forceFullscreen();

    await startCamera();

    try{
        await faceapi.nets.tinyFaceDetector.loadFromUri(MODEL_PATH);
        startFaceCheck();
    }catch(e){
        console.log("AI error:", e);
    }

    startTimer();

    document.getElementById("startBtn").style.display = "none";
};

/* TIMER */
function startTimer(){
    time = <?= $exam['duration'] ?> * 60;

    timer = setInterval(()=>{
        let m = Math.floor(time/60);
        let s = time % 60;

        document.getElementById("timer").innerHTML =
        "Time Left: " + m + ":" + (s<10?"0":"") + s;

        time--;

        if(time < 0){
            submitExam();
        }
    },1000);
}

/* CAMERA */
async function startCamera(){
    try{
        let stream = await navigator.mediaDevices.getUserMedia({video:true});
        document.getElementById("cam").srcObject = stream;
    }catch{
        alert("Camera required");
    }
}

/* FACE CHECK */
function startFaceCheck(){

    const video = document.getElementById("cam");

    setInterval(async ()=>{

        if(!examStarted || examSubmitted) return;
        if(!video || video.videoWidth === 0) return;

        const detections = await faceapi.detectAllFaces(
            video,
            new faceapi.TinyFaceDetectorOptions()
        );

        if(detections.length === 0){
            violation("Face not visible");
        }

        if(detections.length > 1){
            violation("Multiple persons detected");
        }

    },3000);
}

/* FULLSCREEN */
function forceFullscreen(){
    let el = document.documentElement;
    if(el.requestFullscreen){
        el.requestFullscreen().catch(()=>{});
    }
}

/* LOCK SCREEN */
function lockScreen(){

    if(document.getElementById("lockScreen")) return;

    let overlay = document.createElement("div");
    overlay.id = "lockScreen";

    overlay.style.position = "fixed";
    overlay.style.top = "0";
    overlay.style.left = "0";
    overlay.style.width = "100%";
    overlay.style.height = "100%";
    overlay.style.background = "#000";
    overlay.style.zIndex = "99999";
    overlay.style.display = "flex";
    overlay.style.flexDirection = "column";
    overlay.style.justifyContent = "center";
    overlay.style.alignItems = "center";
    overlay.style.color = "#fff";

    overlay.innerHTML = `
        <h2>Fullscreen required</h2>
        <button id="resumeFS">Resume</button>
    `;

    document.body.appendChild(overlay);

    document.getElementById("resumeFS").onclick = ()=>{
        forceFullscreen();
        overlay.remove();
        needFSClick = false;
    };
}

/* FULLSCREEN EXIT */
document.addEventListener("fullscreenchange",()=>{

    if(!examStarted || examSubmitted) return;

    if(!document.fullscreenElement){

        if(needFSClick) return;

        needFSClick = true;

        violation("Fullscreen exited");
        lockScreen();
    }
});

/* TAB SWITCH */
window.addEventListener("blur",()=>{
    if(!examStarted || examSubmitted) return;
    if(needFSClick) return;
    violation("Tab switched");
});

/* VIOLATION */
function violation(msg){
    warnings++;

    if(warnings <= 3){
        alert(msg + " | Warning " + warnings + "/3");
    }

    if(warnings >= 3){
        examSubmitted = true;
        alert("Exam auto submitted");
        submitExam();
    }
}

/* SUBMIT */
function submitExam(){
    clearInterval(timer);
    document.getElementById("examForm").submit();
}

</script>

</body>
</html>