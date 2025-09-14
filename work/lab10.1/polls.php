<!doctype html>
<?php
include "connect.php";
    
$poll_id = filter_input(INPUT_POST, "poll_id", FILTER_VALIDATE_INT);
$vote = filter_input(INPUT_POST, "vote", FILTER_SANITIZE_SPECIAL_CHARS);

$paramsok = false;

if ($poll_id and $vote and $poll_id > 0) {
    $paramsok = true;
    $command = "UPDATE poll SET $vote = $vote + 1 WHERE ID=?";
    $stmt = $dbh->prepare($command);
    $args = [$poll_id];
    $success = $stmt->execute($args);
}
    

?>
<html>

<head>
    <meta charset="utf-8">
    <title>Aiden - SQL Polls</title>
    <style>
        body {
            background-color: lightblue;
        }
        input, select {
            padding: 10px;
        }
    </style>
</head>

<body>
<body>
    <form action="polls.php" method="POST">
        <input type="number" name="poll_id" placeholder="Poll ID">
        <select name="vote" id="vote">
            <option value="vote1">Option 1</option>
            <option value="vote2">Option 2</option>
            <option value="vote3">Option 3</option>
            <option value="vote4">Option 4</option>
        </select>
        <input type="submit">
    </form>
    <?php
        if ($paramsok and $stmt->rowCount() > 0) {
            echo "Vote casted.";
        }
        else {
            echo "Invalid Poll ID.";
        }
    ?>
</body>

</html>