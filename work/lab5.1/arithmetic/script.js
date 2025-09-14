window.addEventListener("load", function(event) {
    this.addEventListener("input", function (event) {
        let first = document.getElementById("first").value;
        let second = document.getElementById("second").value;
        let operation = document.getElementById("operation").value;
        let resultbox = document.getElementById("result");

        let result = eval(first + operation + second);
        resultbox.value = result;
    });

});