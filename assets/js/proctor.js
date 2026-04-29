let warnings = 0;

/* CAMERA + MIC ACCESS */
async function startProctoring() {
    try {
        const stream = await navigator.mediaDevices.getUserMedia({
            video: true,
            audio: true
        });

        document.getElementById("cam").srcObject = stream;

    } catch (err) {
        alert("Camera and microphone access required!");
        location.reload();
    }
}

/* FULLSCREEN */
function enableFullscreen() {
    let elem = document.documentElement;
    if (elem.requestFullscreen) {
        elem.requestFullscreen();
    }
}

/* DETECT EXIT FULLSCREEN */
document.addEventListener("fullscreenchange", () => {
    if (!document.fullscreenElement) {
        violation("Fullscreen disabled");
    }
});

/* TAB SWITCH DETECTION */
document.addEventListener("visibilitychange", () => {
    if (document.hidden) {
        violation("Tab switch detected");
    }
});

/* RIGHT CLICK BLOCK */
document.addEventListener("contextmenu", e => e.preventDefault());

/* COPY PASTE BLOCK */
document.oncopy = document.onpaste = e => e.preventDefault();

/* VIOLATION HANDLER */
function violation(msg){
    warnings++;
    alert(msg + " | Warning " + warnings + "/3");

    if(warnings >= 3){
        alert("Too many violations. Exam submitted.");
        document.getElementById("examForm").submit();
    }
}

/* START */
window.onload = () => {
    startProctoring();
    enableFullscreen();
};
