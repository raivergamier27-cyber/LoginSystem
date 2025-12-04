<?php
session_start();

$items = json_decode(file_get_contents("items.json"), true);
$id = $_GET["id"];

$item = null;
foreach ($items as $i) {
    if ($i["id"] == $id) $item = $i;
}

if (!$item) die("Item not found!");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    foreach ($items as &$i) {
        if ($i["id"] == $id) {
            $i["text"] = $_POST["text"];
        }
    }
    file_put_contents("items.json", json_encode($items, JSON_PRETTY_PRINT));
    header("Location: dashboard.php");
}
?>

<link rel="stylesheet" href="styles.css">
<div class="container">
    <h2>Edit Item</h2>

    <form method="POST">
        <input type="text" name="text" value="<?= $item['text'] ?>" required>
        <button>Save</button>
    </form>

    <p><a href="dashboard.php">Back</a></p>
</div>
