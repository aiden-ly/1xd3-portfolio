let lotteryBalls = {};
let playerPoints = 0;

for (let i = 0; i <= 100; i++) {
    let object = {color: "", points: Math.floor(Math.random() * 101), drawn: false};

    if ((Math.round(Math.random())) === 1) {
        object["color"] = "red";
    }
    else {
        object["color"] = "white";
    }

    lotteryBalls[i] = object;
}

function drawBall(num) {
    if ((num <= 100) && (num >= 0) && (!(lotteryBalls[num]["drawn"]))){
        let ballColor = lotteryBalls[num]["color"];
        let ballPoint = lotteryBalls[num]["points"];
        lotteryBalls[num]["drawn"] = true;

        alert("The ball you have drawn is " + ballColor + " and is worth " + ballPoint + ".");

        if (ballColor === "white") {
            playerPoints += ballPoint;
            if (confirm("Your score is now " + playerPoints + ". Would you like to keep playing or quit?")) {
                drawBall((parseInt(prompt("Choose another number between 0 and 100: "))));
            }
            else {
                alert("The game is now over. Your total score is: " + playerPoints);
            }
        }
        else {
            playerPoints -= ballPoint;
            alert("The game is now over, as you have drawn a red ball. Your total score is: " + playerPoints);
        }
    }
    else {
        drawBall(parseInt(prompt("Ball already drawn or is not a number between 0 and 100. Choose another one!")));
    }
}

drawBall(parseInt(prompt("Welcome to the lottery game! You will draw a ball that has its own point value and is either red or white. White balls add to your overall score, while red balls will reduce it. If you quit or draw a red ball, the game ends. Choose a number between 0 and 100 to draw a ball: ")));