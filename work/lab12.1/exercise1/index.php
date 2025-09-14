<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aiden - Week 12 Guessing Game</title>
</head>
<body>
    <h1>Set the Range</h1>
    <form action="guess.php" method="POST">
        <label for="min">Enter Minimum Value:</label>
        <input type="number" name="min" id="min" required>
        <br>
        <label for="max">Enter Maximum Value:</label>
        <input type="number" name="max" id="max" required>
        <br><br>
        <input type="submit" value="Set Range">
    </form>
</body>
</html>