<?php
function query($pdo, $sql, $parameters = []){
  $query = $pdo->prepare($sql);
  $query->execute($parameters);
  return $query;
}
/**
 * Check whether a column exists on a table in the current database.
 */
function columnExists($pdo, $table, $column) {
        $sql = 'SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = :table AND COLUMN_NAME = :column';
        $stmt = $pdo->prepare($sql);
        $stmt->execute([':table' => $table, ':column' => $column]);
        $row = $stmt->fetch();
        return ($row && $row[0] > 0);
}
function updateJoke($pdo, $jokeId, $joketext) {
    $query = 'UPDATE joke SET joketext = :joketext WHERE id = :id';
    $parameters = [':joketext' => $joketext, ':id' => $jokeId];
    query($pdo, $query, $parameters);
}
function deleteJoke($pdo, $id) {
    $query = 'DELETE FROM joke WHERE id = :id';
    $parameters = [':id' => $id];
    query($pdo, 'DELETE FROM joke WHERE id = :id', $parameters);
}

function insertJoke($pdo, $joketext, $authorid, $categoryid, $image = null) {
    if (columnExists($pdo, 'joke', 'image')) {
        $query = 'INSERT INTO joke (joketext, jokedate, authorid, categoryid, image) VALUES (:joketext, CURDATE(), :authorid, :categoryid, :image)';
        $parameters = [':joketext' => $joketext, ':authorid' => $authorid, ':categoryid' => $categoryid, ':image' => $image];
    } else {
        $query = 'INSERT INTO joke (joketext, jokedate, authorid, categoryid) VALUES (:joketext, CURDATE(), :authorid, :categoryid)';
        $parameters = [':joketext' => $joketext, ':authorid' => $authorid, ':categoryid' => $categoryid];
    }
    query($pdo, $query, $parameters);
}

function getJoke($pdo, $id) {
  $parameters = [':id' => $id];
  $query = query($pdo, 'SELECT * FROM joke WHERE id = :id', $parameters);
  return $query->fetch();
}

function totalJokes($pdo) {
    $query = $pdo->query('SELECT COUNT(*) FROM joke');
    $query->execute();
    $row = $query->fetch();
    return $row [0];
}
function allAuthors($pdo) {
    $authors = query($pdo, 'SELECT * FROM author');
    return $authors->fetchAll();
}

function allCategories($pdo) {
    $categories = query($pdo, 'SELECT * FROM category');
    return $categories->fetchAll();
}
function allJokes($pdo) {
    // include image column only if present to avoid SQL errors on older schemas
    $includeImage = columnExists($pdo, 'joke', 'image');
    $select = 'SELECT joke.id, joketext' . ($includeImage ? ', joke.image AS image' : '') . ', author.name AS authorname, author.email, category.categoryName';
    $sql = $select . ' FROM joke INNER JOIN author ON authorid = author.id INNER JOIN category ON categoryid = category.id';
    $jokes = query($pdo, $sql);
    return $jokes->fetchAll();
}

?>
