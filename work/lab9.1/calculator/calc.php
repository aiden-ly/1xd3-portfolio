<!DOCTYPE html>
<?php
$tip = null;
$total = 0;

$name = filter_input(INPUT_POST, "name", FILTER_SANITIZE_SPECIAL_CHARS);
$email = filter_input(INPUT_POST, "email", FILTER_VALIDATE_EMAIL);
$confirmemail = filter_input(INPUT_POST, "confirmemail", FILTER_VALIDATE_EMAIL);
$bill = filter_input(INPUT_POST, "bill", FILTER_VALIDATE_FLOAT);
$tippercent = filter_input(INPUT_POST, "tippercent", FILTER_VALIDATE_INT);
$cc = filter_input(INPUT_POST, "cc", FILTER_SANITIZE_SPECIAL_CHARS);

if ($bill !== false && $tippercent !== false) {
    $tip = $bill * ($tippercent / 100);
    $total = $bill + $tip;
}

?>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aiden - Tip Calculator</title>
    <style>
        body {
            font-family: 'Trebuchet MS', 'Lucida Sans Unicode', 'Lucida Grande', 'Lucida Sans', Arial, sans-serif;
            text-align: center;
        }

        form {
            filter: drop-shadow(10px 15px 20px #000);
            color: black;
            border: 3px solid black;
            border-radius: 20px;
            background-color: rgb(255, 255, 255);
            width: 500px;
            padding: 20px;
            margin: auto;
            margin-top: 100px;
        }

        #result {
            display: none;
        }
    </style>

    <script>
        window.addEventListener("load", function(event) {
            document.getElementById("form").addEventListener("submit", function(event) {
                let name = document.querySelector("input[name='name']").value;
                let email = document.querySelector("input[name='email']").value;
                let confirmemail = document.querySelector("input[name='confirmemail']").value;
                let bill = document.querySelector("input[name='bill']").value;
                let tippercent = document.querySelector("input[name='tippercent']").value;
                let cc = document.querySelector("input[name='cc']").value;

                if (!name || !email || !confirmemail || !bill || !tippercent || !cc) {
                    document.getElementById("alert").innerHTML = "All fields must be filled.";
                    event.preventDefault();
                } else if (email !== confirmemail) {
                    document.getElementById("alert").innerHTML = "E-mail addresses do not match.";
                    event.preventDefault();
                } else if (cc.length != 16) {
                    document.getElementById("alert").innerHTML = "The credit card number needs to be 16 digits long.";
                    event.preventDefault();
                } else {
                    document.getElementById("result").style["display"] = "block";
                    event.preventDefault();
                }

            });

            document.getElementById("bill").addEventListener("change", function(event) {
                if (this.value < 0) {
                    this.value = 0;
                }
            });

            document.getElementById("tip").addEventListener("change", function(event) {
                if (this.value < 0) {
                    this.value = 0;
                }

                if (!(Number.isInteger(this.value))) {
                    this.value = Math.floor(this.value);
                }
            });

        });
    </script>
</head>

<body>
    <form id="form" action="calc.php" method="POST">
        <h1>Tip Calculator</h1>

        <p>
            Server Name:
            <input type="text" name="name">
        </p>

        <p>
            E-mail Address:
            <input type="text" name="email">
        </p>

        <p>
            Confirm E-mail Address:
            <input type="text" name="confirmemail">
        </p>

        <p>
            Bill Amount:
            <input id="bill" type="number" min="0" step="0.01" name="bill">
        </p>

        <p>
            Tip Percentage:
            <input id="tip" type="number" min="0" step="1" name="tippercent">
            %
        </p>

        <p>
            Credit Card Number:
            <input type="text" name="cc">
        </p>

        <p>
            <input type="submit">
        </p>

        <p id="alert"></p>

        <div id="result">
            <?php
            if ($tip !== null) {
                echo "<h2>Tip Calculation Result</h2>";
                echo "<p>Server Name:  $name </p>";
                echo "<p>E-mail Address: $email </p>";
                echo "<p>Bill Amount: $$bill </p>";
                echo "<p>Tip Percentage: $tippercent%</p>";
                echo "<p>Tip Amount: $$tip </p>";
                echo "<p>Final Amount: $$total </p>";
            }
            ?>
        </div>
    </form>
        
    
    
</body>

</html>