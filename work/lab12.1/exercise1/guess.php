<?php
session_start();

$min = filter_input(INPUT_POST, 'min', FILTER_VALIDATE_INT);
$max = filter_input(INPUT_POST, 'max', FILTER_VALIDATE_INT);

$_SESSION['min'] = $min;
$_SESSION['max'] = $max;
$_SESSION['random_number'] = rand($min, $max);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aiden - Week 12 Guessing Game</title>
</head>
<body>
    <h1>Guess the Number</h1>
    <p>Guess a number between <?php echo $_SESSION['min']; ?> and <?php echo $_SESSION['max']; ?>:</p>
    <form action="result.php" method="POST">
        <label for="guess">Your Guess:</label>
        <input type="number" name="guess" id="guess" required>
        <br><br>
        <input type="submit" value="Submit Guess">
    </form>
</body>
</html>