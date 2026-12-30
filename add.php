<?php
require __DIR__ . '/connect.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare('INSERT INTO exam_movies (movieName, rating) VALUES (?, ?)');
    $stmt->execute([$_POST['movieName'], $_POST['rating']]);
    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add movie</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Add movie</h1>

    <form method="post">
        <label>movieName: <input type="text" name="movieName" required></label>
        <label>rating: <input type="number" step="0.1" name="rating" required></label>
        <button type="submit">Add</button>
    </form>

    <p><a href="index.php">Back</a></p>
</body>
</html>
