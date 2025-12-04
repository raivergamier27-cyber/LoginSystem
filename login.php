<?php
session_start();

$users = json_decode(file_get_contents("users.json"), true);

$username = trim($_POST["username"]);
$password = trim($_POST["password"]);

foreach ($users as $u) {
    if ($u["username"] === $username && password_verify($password, $u["password"])) {
        $_SESSION["user"] = $username;
        header("Location: dashboard.php");
        exit;
    }
}

die("Incorrect login! <a href='index.html'>Try again</a>");
?>
