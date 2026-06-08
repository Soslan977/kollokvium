<?php

$db = new PDO('sqlite:games.db');
$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$db->exec("
CREATE TABLE IF NOT EXISTS games (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    title TEXT NOT NULL,
    platform TEXT NOT NULL,
    genre TEXT NOT NULL,
    rating REAL NOT NULL,
    hours INTEGER NOT NULL
)
");

if (isset($_POST['add'])) {
    $stmt = $db->prepare("
        INSERT INTO games(title, platform, genre, rating, hours)
        VALUES (?, ?, ?, ?, ?)
    ");

    $stmt->execute([
        $_POST['title'],
        $_POST['platform'],
        $_POST['genre'],
        $_POST['rating'],
        $_POST['hours']
    ]);

    header("Location: index.php");
    exit;
}

if (isset($_GET['delete'])) {
    $stmt = $db->prepare("DELETE FROM games WHERE id=?");
    $stmt->execute([$_GET['delete']]);

    header("Location: index.php");
    exit;
}

if (isset($_POST['update'])) {
    $stmt = $db->prepare("
        UPDATE games
        SET title=?, platform=?, genre=?, rating=?, hours=?
        WHERE id=?
    ");

    $stmt->execute([
        $_POST['title'],
        $_POST['platform'],
        $_POST['genre'],
        $_POST['rating'],
        $_POST['hours'],
        $_POST['id']
    ]);

    header("Location: index.php");
    exit;
}

?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Games</title>
<style>
body{font-family:Arial;margin:40px}
table{border-collapse:collapse;width:100%}
td,th{border:1px solid #000;padding:8px}
form{margin-bottom:20px}
</style>
</head>
<body>

<h1>Каталог игр</h1>

<form method="post">
<input type="text" name="title" placeholder="Название" required>
<input type="text" name="platform" placeholder="Платформа" required>
<input type="text" name="genre" placeholder="Жанр" required>
<input type="number" step="0.1" name="rating" placeholder="Рейтинг" required>
<input type="number" name="hours" placeholder="Часы" required>
<button name="add">Добавить</button>
</form>

<?php

if (isset($_GET['view'])) {
    $stmt = $db->prepare("SELECT * FROM games WHERE id=?");
    $stmt->execute([$_GET['view']]);
    $game = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($game) {
        echo "<h2>Игра</h2>";
        echo "ID: {$game['id']}<br>";
        echo "Название: {$game['title']}<br>";
        echo "Платформа: {$game['platform']}<br>";
        echo "Жанр: {$game['genre']}<br>";
        echo "Рейтинг: {$game['rating']}<br>";
        echo "Часы: {$game['hours']}<br><br>";
    }
}

if (isset($_GET['edit'])) {
    $stmt = $db->prepare("SELECT * FROM games WHERE id=?");
    $stmt->execute([$_GET['edit']]);
    $game = $stmt->fetch(PDO::FETCH_ASSOC);
?>

<form method="post">
<input type="hidden" name="id" value="<?= $game['id'] ?>">
<input type="text" name="title" value="<?= $game['title'] ?>">
<input type="text" name="platform" value="<?= $game['platform'] ?>">
<input type="text" name="genre" value="<?= $game['genre'] ?>">
<input type="number" step="0.1" name="rating" value="<?= $game['rating'] ?>">
<input type="number" name="hours" value="<?= $game['hours'] ?>">
<button name="update">Сохранить</button>
</form>

<?php } ?>

<table>
<tr>
<th>ID</th>
<th>Название</th>
<th>Платформа</th>
<th>Жанр</th>
<th>Рейтинг</th>
<th>Часы</th>
<th>Действия</th>
</tr>

<?php
$games = $db->query("SELECT * FROM games");

foreach ($games as $game) {
echo "<tr>
<td>{$game['id']}</td>
<td>{$game['title']}</td>
<td>{$game['platform']}</td>
<td>{$game['genre']}</td>
<td>{$game['rating']}</td>
<td>{$game['hours']}</td>
<td>
<a href='?view={$game['id']}'>Открыть</a>
<a href='?edit={$game['id']}'>Изменить</a>
<a href='?delete={$game['id']}'>Удалить</a>
</td>
</tr>";
}
?>
</table>

<h2>Игры по платформе</h2>

<form method="get">
<input type="text" name="platform" placeholder="Платформа">
<button>Поиск</button>
</form>

<?php
if (isset($_GET['platform'])) {
$stmt = $db->prepare("SELECT * FROM games WHERE platform=?");
$stmt->execute([$_GET['platform']]);

foreach ($stmt as $row) {
echo $row['title']."<br>";
}
}
?>

<h2>Топ 3 по рейтингу</h2>

<?php
$top = $db->query("SELECT * FROM games ORDER BY rating DESC LIMIT 3");

foreach ($top as $row) {
echo $row['title']." - ".$row['rating']."<br>";
}
?>

</body>
</html>