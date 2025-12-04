<?php
session_start();
if (!isset($_SESSION["user"])) header("Location: index.html");

$items = json_decode(file_get_contents("items.json"), true);
$user = $_SESSION["user"];
$userItems = array_filter($items, fn($i) => $i["user"] == $user);
?>

<link rel="stylesheet" href="styles.css">

<div class="container">
    <h2>Welcome, <?php echo $user; ?></h2>

    <h3>Your Items</h3>

    <?php foreach ($userItems as $i): ?>
        <p>
            <?php echo $i["text"]; ?>
            <a href="edit.php?id=<?php echo $i['id']; ?>">Edit</a> |
            <a href="delete.php?id=<?php echo $i['id']; ?>">Delete</a>
        </p>
    <?php endforeach; ?>

    <hr>

    <form action="add.php" method="POST">
        <input type="text" name="item" placeholder="Add new item" required>
        <button>Add</button>
    </form>

    <hr>

    <a href="logout.php">Logout</a>
</div>
