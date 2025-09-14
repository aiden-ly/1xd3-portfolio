/*
Name: Aiden Ly
Student #: 400570383
Date Created: February 5th, 2025

This is a the Javscript for the game. It allows the game to function and generate questions.
*/

window.addEventListener("load", function(event) {
    let questionsArray;

    let wins = 0;
    let points = 0;
    let attempts = 0;

    let nameInput = document.getElementById("name");
    let ageInput = document.getElementById("age");
    let startButton = document.getElementById("start");
    let introPage = document.getElementById("intro");
    let mainPage = document.getElementById("main");
    let welcomeMessage = document.getElementById("greet");
    let winsText = document.getElementById("wins");
    let pointsText = document.getElementById("points");
    let userInput = document.getElementById("userinput");
    let submitAnswer = document.getElementById("submitanswer");
    let questionText = document.getElementById("questiontext");
    let feedback = document.getElementById("feedback");
    let beforeWin = document.getElementById("beforewin");
    let resultTest = document.getElementById("result");
    let playAgain = document.getElementById("playagain");
    let question;
    let answer;
    let indexQ;

    let storedName, storedAge, storedColor1, storedColor2;

     /**
    * Checks if all fields aren't empty
    */
    function checkInputs() {
        if (nameInput.value === "" || ageInput.value === "") {
            startButton.disabled = true;
        } else {
            startButton.disabled = false;
        }
    }

    nameInput.addEventListener("input", checkInputs);
    ageInput.addEventListener("input", checkInputs);

    checkInputs();

    /**
    * Initializes game values and background
    *
    * @param {string} name
    * @param {string} age
    * @param {string} color1
    * @param {string} color2
    */
    function initialize(name, age, color1, color2) {
        questionsArray = [
            ["What is the largest mammal on Earth?", "Blue whale"],
            ["Which bird is known for its ability to mimic human speech?", "Parrot"],
            ["What is the closest planet to the Sun?", "mercury"],
            ["What is the game's name where players try to knock down pins with a ball?", "Bowling"],
            ["What is the primary ingredient in chocolate?", "Cocoa"],
            ["What holiday is celebrated on October 31st?", "Halloween"],
            ["What is the largest planet in our solar system?", "Jupiter"],
            ["What is the name of the galaxy that contains our solar system?", "Milky Way"],
            ["What is the process by which plants take in carbon dioxide and release oxygen?", "Photosynthesis"],
            ["What is the term for the result of multiplying two numbers together?", "Product"],
            ["What is the name of the organ responsible for pumping blood throughout the body?", "Heart"],
            ["What is the name of the substance found in dairy products that helps build strong bones and teeth?", "Calcium"],
            ["What is the vehicle's name that flies in the Earth’s atmosphere and is used for transportation?", "Airplane"],
            ["What is the term for the top number in a fraction?", "Numerator"],
            ["What is the layer of gases surrounding the Earth called?", "Atmosphere"],
        ];

        beforeWin.style["display"] = "block";
        playAgain.style["display"] = "none";
        feedback.style["display"] = "none";
        points = 0;
        attempts = 0;
        document.body.style["background-image"] = "linear-gradient(" + color1 + "," + color2 + ")";
        introPage.style["display"] = "none";
        mainPage.style["display"] = "block";
        welcomeMessage.innerHTML = "Welcome, " + name + " (age " + age + ")!";
        resultTest.innerHTML = "Get 5 points to win! Enter the answer in the box below!";
    }

     /**
    * Creates new question to ask the user, updating the points and score as well
    */
    function newQuestion() {
        if (questionsArray.length === 0) {
            questionsArray = [
                ["What is the largest mammal on Earth?", "Blue whale"],
                ["Which bird is known for its ability to mimic human speech?", "Parrot"],
                ["What is the closest planet to the Sun?", "mercury"],
                ["What is the game's name where players try to knock down pins with a ball?", "Bowling"],
                ["What is the primary ingredient in chocolate?", "Cocoa"],
                ["What holiday is celebrated on October 31st?", "Halloween"],
                ["What is the largest planet in our solar system?", "Jupiter"],
                ["What is the name of the galaxy that contains our solar system?", "Milky Way"],
                ["What is the process by which plants take in carbon dioxide and release oxygen?", "Photosynthesis"],
                ["What is the term for the result of multiplying two numbers together?", "Product"],
                ["What is the name of the organ responsible for pumping blood throughout the body?", "Heart"],
                ["What is the name of the substance found in dairy products that helps build strong bones and teeth?", "Calcium"],
                ["What is the vehicle's name that flies in the Earth’s atmosphere and is used for transportation?", "Airplane"],
                ["What is the term for the top number in a fraction?", "Numerator"],
                ["What is the layer of gases surrounding the Earth called?", "Atmosphere"],
            ];
        }

        indexQ = Math.floor(Math.random() * questionsArray.length);
        question = questionsArray[indexQ][0];
        answer = questionsArray[indexQ][1];

        questionText.innerHTML = question;
        winsText.innerHTML = "Wins: " + wins;
        pointsText.innerHTML = "Points: " + points;
        submitAnswer.disabled = true;

        userInput.value = "";
    }

    userInput.addEventListener("input", function(event) {
        if (this.value === "") {
            submitAnswer.disabled = true;
        } else {
            submitAnswer.disabled = false;
        }
    });

    submitAnswer.addEventListener("click", function(event) {
        feedback.style["display"] = "block";

        if (userInput.value.toLowerCase() === answer.toLowerCase()) {
            points += 1;
            attempts += 1;
            feedback.style["color"] = "green";
            feedback.innerHTML = "Correct!";
        } else {
            attempts += 1;
            feedback.style["color"] = "red";
            feedback.innerHTML = "Incorrect... The answer was " + answer + ".";
        }

        questionsArray.splice(indexQ, 1);

        if (points < 5) {
            newQuestion();
        } else if (points >= 5) {
            wins += 1;
            welcomeMessage.innerHTML = "You won!"
            resultTest.innerHTML = "Congrats! You won in " + attempts + " attempts! Try again?";
            beforeWin.style["display"] = "none";
            playAgain.style["display"] = "block";
        } 

        userInput.value = "";
        submitAnswer.disabled = true;
    });

    playAgain.addEventListener("click", function(event) {
        initialize(storedName, storedAge, storedColor1, storedColor2);
        newQuestion();
    });

    startButton.addEventListener("click", function(event) {
        storedName = nameInput.value;
        storedAge = ageInput.value;
        storedColor1 = document.getElementById("color1").value;
        storedColor2 = document.getElementById("color2").value;

        initialize(storedName, storedAge, storedColor1, storedColor2);
        newQuestion();
    });
});