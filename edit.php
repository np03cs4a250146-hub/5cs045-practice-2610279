<?php
require __DIR__ . '/connect.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare('UPDATE exam_movies SET movieName = ?, rating = ? WHERE movieID = ?');
    $stmt->execute([
        $_POST['movieName'] ?? '',
        $_POST['rating'] ?? '',
        $_POST['movieID'] ?? 0,
    ]);
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare('SELECT * FROM exam_movies WHERE movieID = ?');
$stmt->execute([$_GET['id'] ?? 0]);
$movie = $stmt->fetch();

if (!$movie) {
    exit('movies not found.');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit movies</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Edit movies</h1>

    <form method="post">
        <input type="hidden" name="movieID" value="<?= htmlspecialchars((string) ($movie['movieID'] ?? ''), ENT_QUOTES, 'UTF-8') ?>">
        <label>movieName: <input type="text" name="movieName" value="<?= htmlspecialchars((string) ($movie['movieName'] ?? ''), ENT_QUOTES, 'UTF-8') ?>" required></label>
        <label>rating: <input type="number" step="0.1" name="rating" value="<?= htmlspecialchars((string) ($movie['rating'] ?? ''), ENT_QUOTES, 'UTF-8') ?>" required></label>
        <button type="submit">Save</button>
    </form>

    <p><a href="index.php">Back</a></p>
</body>
</html>