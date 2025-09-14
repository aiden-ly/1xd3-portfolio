let userattempts = 0;

function checkAttempts() {
    if (userattempts === 4) {
        noeggs.style["visibility"] = "visible";
    } else if (userattempts === 20) {
        slow.style["visibility"] = "visible";
    }
}

window.addEventListener("load", function(event) {
    let rabbit1 = document.getElementById("rabbit1");
    let rabbit2 = document.getElementById("rabbit2");
    let rabbit3 = document.getElementById("rabbit3");
    let rabbit4 = document.getElementById("rabbit4");

    let noeggs = document.getElementById("noeggs");
    let slow = document.getElementById("slow");
    

    rabbit1.addEventListener("mouseover", function(event) {
        userattempts += 1;
        rabbit1.style["visibility"] = "hidden";
        rabbit2.style["visibility"] = "visible";
        checkAttempts();
    });

    rabbit2.addEventListener("mouseover", function(event) {
        userattempts += 1;
        rabbit2.style["visibility"] = "hidden";
        rabbit3.style["visibility"] = "visible";
        checkAttempts();
    });

    rabbit3.addEventListener("mouseover", function(event) {
        userattempts += 1;
        rabbit3.style["visibility"] = "hidden";
        rabbit4.style["visibility"] = "visible";
        checkAttempts();
    });

    rabbit4.addEventListener("mouseover", function(event) {
        userattempts += 1;
        rabbit4.style["visibility"] = "hidden";
        rabbit1.style["visibility"] = "visible";
        checkAttempts();
    });

});