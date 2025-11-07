<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <title><?= $title ?></title>
  <link rel="stylesheet" href="../jokes.css">
</head>
<body>
<header id ="admin">
  <h1>Greenwich DPhuc</h1>
</header>

<nav>
  <ul>
    <li><a href="jokes.php">Jokes List</a></li>
    <li><a href="addjoke.php">Add a new joke</a></li>
    <li><a href="../index.php">Public Site</a></li>
  </ul>
</nav>

<main>
  <?= $output ?>
</main>
</body>
</html>
