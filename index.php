<?php
require __DIR__ . '/connect.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare('INSERT INTO exam_movies (movieName, rating) VALUES (?, ?)');
    $stmt->execute([
        $_POST['movieName'] ?? '',
        $_POST['rating'] ?? '',
    ]);
    header('Location: index.php');
    exit;
}

$movies = $pdo->query('SELECT * FROM exam_movies')->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>movies</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>movies</h1>
    <a href="add.php">Add</a>
    
    <form method="post">
        <label>movieName: <input type="text" name="movieName" required></label>
        <label>rating: <input type="decimal" name="rating" required></label>
        <button type="submit">Add</button>
    </form>

    <div class="cards">
        <?php foreach ($movies as $movie): ?>
            <div class="card">
                <p>ID: <?= htmlspecialchars((string) ($movie['movieID'] ?? ''), ENT_QUOTES, 'UTF-8') ?></p>
                <p>movieName: <?= htmlspecialchars((string) ($movie['movieName'] ?? ''), ENT_QUOTES, 'UTF-8') ?></p>
                <p>rating: <?= htmlspecialchars((string) ($movie['rating'] ?? ''), ENT_QUOTES, 'UTF-8') ?></p>
                <a href="edit.php?id=<?= htmlspecialchars((string) ($movie['movieID'] ?? ''), ENT_QUOTES, 'UTF-8') ?>">Edit</a>
                <form method="post" action="delete.php">
                    <input type="hidden" name="movieID" value="<?= htmlspecialchars((string) ($movie['movieID'] ?? ''), ENT_QUOTES, 'UTF-8') ?>">
                    <button type="submit">Delete</button>
                </form>
            </div>
        <?php endforeach; ?>
    </div>
</body>
</html>