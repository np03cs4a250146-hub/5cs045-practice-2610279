<?php
require __DIR__ . '/connect.php';

// POST only, so a link or crawler can't delete rows
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $movieId = filter_input(INPUT_POST, 'movieID', FILTER_VALIDATE_INT);

    if ($movieId !== false && $movieId !== null) {
        $stmt = $pdo->prepare('DELETE FROM exam_movies WHERE movieID = ?');
        $stmt->execute([$movieId]);
    }
}

header('Location: index.php');
exit;