<?php
$users = json_decode(file_get_contents("users.json"), true);

$username = trim($_POST["username"]);
$password = trim($_POST["password"]);

foreach ($users as $u) {
    if ($u["username"] === $username) {
        die("Username already taken! <a href='register.html'>Try again</a>");
    }
}

$users[] = [
    "username" => $username,
    "password" => password_hash($password, PASSWORD_DEFAULT)
];

file_put_contents("users.json", json_encode($users, JSON_PRETTY_PRINT));

header("Location: index.html");
?>
