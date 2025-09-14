<!DOCTYPE html>
<?php
    $fruit1 = rand(1,7);
    $fruit2 = rand(1,7);
    $fruit3 = rand(1,7);
?>


<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aiden - PHP Slots</title>
    <link rel="stylesheet" href="css/style.css">

</head>
<body>
    <div id="slots">
        <img src="images/<?php echo $fruit1?>.png">
        <img src="images/<?php echo $fruit2?>.png">
        <img src="images/<?php echo $fruit3?>.png">
    </div>
    <?php
            if ($fruit1 === $fruit2 && $fruit2 === $fruit3) {
                echo "<h1>Congrats! You won the jackpot.</h1>";
            } elseif ($fruit1 === $fruit2 || $fruit2 === $fruit3 || $fruit1 === $fruit3) {
                echo "<h1>You got two of the same fruit!</h1>";
            } else {
                echo "<h1>Try again!</h1>";
            }
    ?>
    <button onClick="window.location.reload();">Play Slots</button>
</body>
</html>