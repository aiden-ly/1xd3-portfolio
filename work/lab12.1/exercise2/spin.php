<?php
session_start();

header('Content-Type: application/json');

if (!isset($_SESSION['credits'])) {
    echo json_encode(["error" => "No active session. Please reload the page."]);
    exit;
}

$data = json_decode(file_get_contents("php://input"), true);
$bet = filter_var($data['bet'], FILTER_VALIDATE_INT);

if ($bet === false || $bet < 1) {
    echo json_encode(["error" => "Invalid bet amount. Bet must be at least 1."]);
    exit;
}
if ($bet > $_SESSION['credits']) {
    echo json_encode(["error" => "You cannot bet more than your available credits."]);
    exit;
}

$_SESSION['credits'] -= $bet;

$fruit1 = rand(1, 7);
$fruit2 = rand(1, 7);
$fruit3 = rand(1, 7);

if ($fruit1 === $fruit2 && $fruit2 === $fruit3) {
    $payout = $bet * 10;
    $message = "Jackpot! You won $payout credits!";
} elseif ($fruit1 === $fruit2 || $fruit2 === $fruit3 || $fruit1 === $fruit3) {
    $payout = $bet * 2;
    $message = "You got two matches! You won $payout credits!";
} else {
    $payout = 0;
    $message = "No matches. Better luck next time!";
}

$_SESSION['credits'] += $payout;

if ($_SESSION['credits'] <= 0) {
    session_destroy();
    echo json_encode(["error" => "Game Over! You ran out of credits."]);
    exit;
}

echo json_encode([
    "fruit1" => $fruit1,
    "fruit2" => $fruit2,
    "fruit3" => $fruit3,
    "credits" => $_SESSION['credits'],
    "message" => $message
]);
?>