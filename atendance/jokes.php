<?php
try {
    include __DIR__ . '/includes/DatabaseConnection.php';
    include __DIR__ . '/includes/DatabaseFunctions.php';
    // Build SELECT dynamically depending on whether `image` column exists
    $includeImage = (function() use ($pdo) {
        $stmt = $pdo->prepare('SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = :table AND COLUMN_NAME = :column');
        $stmt->execute([':table' => 'joke', ':column' => 'image']);
        $row = $stmt->fetch();
        return ($row && $row[0] > 0);
    })();

    $select = 'SELECT joke.id, joketext' . ($includeImage ? ', joke.image AS image' : '') . ', author.name AS authorname, email, category.categoryName';
    $sql = $select . ' FROM joke INNER JOIN author ON authorid = author.id INNER JOIN category ON category.id = joke.categoryid';

    $jokes = $pdo->query($sql);
    $title = 'Joke list';
    $totalJokes = totalJokes($pdo);
    ob_start();
    include __DIR__ . '/templates/public_jokes.html.php';
    $output = ob_get_clean();
} catch (PDOException $e) {
    $title = 'An error has occurred';
    $output = 'Database error: ' . $e->getMessage();
}

include __DIR__ . '/templates/layout.html.php';
?>
