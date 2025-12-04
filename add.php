<?php
session_start();
$user = $_SESSION["user"];

$items = json_decode(file_get_contents("items.json"), true);

$items[] = [
    "id" => time(),
    "text" => $_POST["item"],
    "user" => $user
];

file_put_contents("items.json", json_encode($items, JSON_PRETTY_PRINT));

header("Location: dashboard.php");
?>
