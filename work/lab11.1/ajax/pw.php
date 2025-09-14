<?php
$password = filter_input(INPUT_GET, "password", FILTER_SANITIZE_SPECIAL_CHARS);

$response = 'ok';

if (strlen($password) < 6 || 
    !preg_match('/[A-Z]/', $password) || 
    !preg_match('/[a-z]/', $password) || 
    !preg_match('/[0-9]/', $password) || 
    !preg_match('/[\W_]/', $password)) {

    $response = 'error';

}

if (strlen($password) == 0) {
    $response = 'none';
}

echo $response;
?>