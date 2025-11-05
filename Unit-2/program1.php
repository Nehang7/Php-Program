<?php
function authenticate($username, $password) {
    $validUser = "admin";
    $validPass = "1234";

    if ($username === $validUser && $password === $validPass) {
        return true;
    }
    return false;
}

$user = "admin";
$pass = "1234";

if (authenticate($user, $pass)) {
    echo "Login Successful!";
} else {
    echo "Invalid Credentials!";
}
?>
