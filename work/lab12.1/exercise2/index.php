<?php
session_start();

if (!isset($_SESSION['credits'])) {
    $_SESSION['credits'] = 10;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aiden - PHP Slots</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <h1>PHP Slots</h1>
    <p>Credits: <span id="credits"><?php echo $_SESSION['credits']; ?></span></p>
    <div id="slots">
        <img src="images/1.png" id="slot1">
        <img src="images/1.png" id="slot2">
        <img src="images/1.png" id="slot3">
    </div>
    <p>
        <label for="bet">Bet Amount:</label>
        <input type="number" id="bet" min="1" max="<?php echo $_SESSION['credits']; ?>" value="1">
    </p>
    <button id="spinButton">Spin</button>
    <p id="message"></p>

    <script>
        document.getElementById("spinButton").addEventListener("click", function () {
            const bet = document.getElementById("bet").value;

            fetch("spin.php", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json"
                },
                body: JSON.stringify({ bet: bet })
            })
            .then(response => response.json())
            .then(data => {
                if (data.error) {
                    document.getElementById("message").textContent = data.error;
                } else {
                    document.getElementById("slot1").src = `images/${data.fruit1}.png`;
                    document.getElementById("slot2").src = `images/${data.fruit2}.png`;
                    document.getElementById("slot3").src = `images/${data.fruit3}.png`;

                    document.getElementById("credits").textContent = data.credits;
                    document.getElementById("message").textContent = data.message;

                    if (data.credits <= 0) {
                        alert("Game Over! You ran out of credits.");
                        location.reload();
                    }
                }
            })
            .catch(error => {
                console.error("Error:", error);
                document.getElementById("message").textContent = "An error occurred. Please try again.";
            });
        });
    </script>
</body>
</html>