<?php
session_start();

$guess = filter_input(INPUT_POST, 'guess', FILTER_VALIDATE_INT);

if ($guess === false) {
    die("Invalid guess. Please go back and enter a valid number.");
}

$won = false;
$random_number = $_SESSION['random_number'];

if ($guess == $random_number) {
    $message = "Congratulations! You guessed the correct number: $random_number.";
    $won = true;
} else {
    $message = ($guess < $random_number)
        ? "Too low! Try again."
        : "Too high! Try again.";
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aiden - Week 12 Guessing Game</title>
</head>
<body>
    <h1>Game Result</h1>
    <p><?php echo $message; ?></p>

    <?php 
    if ($won) {
        echo '<a href="index.php">Play Again</a>';
        session_destroy();
    }
    else {
        echo '<form action="result.php" method="POST">
        <label for="guess">Try Again:</label>
        <input type="number" name="guess" id="guess" required>
        <br><br>
        <input type="submit" value="Submit Guess">
        </form>';
    }
    ?>
   
</body>
</html>