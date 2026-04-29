function startTimer(seconds) {

    let time = seconds;
    let timerElement = document.getElementById("timer");
    let form = document.getElementById("examForm");
    let warnings = 0;

    /* FORMAT TIME */
    function formatTime(t){
        let m = Math.floor(t/60);
        let s = t%60;
        return m + ":" + (s<10?"0":"") + s;
    }

    /* TIMER */
    let timer = setInterval(function(){

        timerElement.innerHTML = "Time Left: " + formatTime(time);

        time--;

        if(time < 0){
            clearInterval(timer);
            alert("Time is up! Exam submitted.");
            form.submit();
        }

    },1000);


    /* TAB SWITCH DETECTION */
    document.addEventListener("visibilitychange", function(){

        if(document.hidden){
            warnings++;

            if(warnings >= 3){
                alert("Exam ended due to tab switching!");
                form.submit();
            }else{
                alert("Warning "+warnings+"/3: Do not switch tabs.");
            }
        }

    });


    /* RIGHT CLICK BLOCK */
    document.addEventListener("contextmenu", e => e.preventDefault());


    /* COPY PASTE BLOCK */
    document.addEventListener("copy", e => e.preventDefault());
    document.addEventListener("paste", e => e.preventDefault());


    /* FULLSCREEN EXIT DETECT */
    document.addEventListener("fullscreenchange", function(){
        if(!document.fullscreenElement){
            alert("Fullscreen exited. Exam submitted.");
            form.submit();
        }
    });

}
