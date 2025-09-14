window.addEventListener("load", function(event) {

    function feedback(status) {
        let span = document.getElementById("target");

        if (status === 'ok') {
            span.innerHTML = "Password is good!";
            pwInput.style["background-color"] = "green";
        }
        else if (status === 'none') {
            span.innerHTML = "";
            pwInput.style["background-color"] = "white";
        }
        else {
            span.innerHTML = "Password does not meet requirements. Requires: At least 6 characters, one uppercase, one lowercase letter, one digit, and one special character.";
            pwInput.style["background-color"] = "red";
        }
        
    }
    
    let pwInput = document.getElementById("password");

    pwInput.addEventListener("input", function(event) {
        let password = this.value;

        let url = "pw.php?password=" + password;

        fetch(url, {credentials: 'include'})
            .then(response => response.text())
            .then(feedback);

    });


});