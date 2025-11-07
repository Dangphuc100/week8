<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <title><?= $title ?></title>
  <link rel="stylesheet" href="jokes.css">
</head>
<body>
<header>
  <h1>Welcome to my World</h1>
</header>

<nav>
  <ul>
    <li><a href="index.php">Home</a></li>
    <li><a href="jokes.php">Jokes List</a></li>
    <li><a href="admin/jokes.php">Admin</a></li>
  </ul>
</nav>

<main>
  <?= $output ?>
</main>
</body>
</html>
