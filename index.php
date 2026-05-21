<?php 
require_once 'db.php'; 
$genres = $pdo->query("SELECT ID_Genre, title FROM GENRE")->fetchAll();
$actors = $pdo->query("SELECT ID_Actor, name FROM ACTOR")->fetchAll();
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Фільмотека - Пошук</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; background-color: #f4f4f9; }
        .section { background: white; padding: 20px; margin-bottom: 20px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
        select, input[type="date"], input[type="submit"] { padding: 8px; margin: 5px 0; border-radius: 4px; border: 1px solid #ccc; }
        input[type="submit"] { background-color: #007BFF; color: white; border: none; cursor: pointer; }
    </style>
</head>
<body>
    <h1>Лабораторна робота: База даних «Фільмотека»</h1>

    <div class="section">
        <h2>1. Фільми обраного жанру</h2>
        <form action="query_genre.php" method="GET">
            <select name="genre_id">
                <?php foreach ($genres as $genre): ?>
                    <option value="<?= $genre['ID_Genre'] ?>"><?= htmlspecialchars($genre['title']) ?></option>
                <?php endforeach; ?>
            </select>
            <input type="submit" value="Пошук">
        </form>
    </div>

    <div class="section">
        <h2>2. Фільми з обраним актором</h2>
        <form action="query_actor.php" method="GET">
            <select name="actor_id">
                <?php foreach ($actors as $actor): ?>
                    <option value="<?= $actor['ID_Actor'] ?>"><?= htmlspecialchars($actor['name']) ?></option>
                <?php endforeach; ?>
            </select>
            <input type="submit" value="Пошук">
        </form>
    </div>

    <div class="section">
        <h2>3. Фільми за часовий інтервал</h2>
        <form action="query_date.php" method="GET">
            З: <input type="date" name="start_date" value="1990-01-01">
            По: <input type="date" name="end_date" value="2015-12-31">
            <input type="submit" value="Пошук">
        </form>
    </div>
</body>
</html>