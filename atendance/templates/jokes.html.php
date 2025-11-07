<div class="content">
  <p><?= $totalJokes ?> jokes have been submitted to the Internet Joke Database.</p>

  <?php // root-relative images folder for correct paths from admin or public pages
    $imagesPath = '/COMP1841/week9/images';
  ?>

 <table class="joke-table">
  <tr>
    <th>Image</th>
    <th>Joke Text</th>
    <th>Joke Category</th>
    <th>Author</th>
  </tr>

  <?php foreach ($jokes as $joke): ?>
    <tr>
      <td class="joke-image">
        <?php
          $imgName = isset($joke['image']) ? $joke['image'] : null;
          $imgFileSystem = realpath(__DIR__ . '/../images') . '/' . ($imgName ?: '');
          if ($imgName && file_exists($imgFileSystem)):
        ?>
          <img src="<?= $imagesPath ?>/<?= htmlspecialchars($imgName, ENT_QUOTES, 'UTF-8') ?>" alt="<?= htmlspecialchars($imgName, ENT_QUOTES, 'UTF-8') ?>">
        <?php else: ?>
          <?php if ($joke['categoryName'] == 'meo meo'): ?>
            <img src="<?= $imagesPath ?>/pic1.png" alt="pic1">
          <?php else: ?>
            <img src="<?= $imagesPath ?>/pic2.png" alt="pic2">
          <?php endif; ?>
        <?php endif; ?>
      </td>

      <td class="joke-text">
        <strong>Joke Text:</strong>
        <?= htmlspecialchars($joke['joketext'], ENT_QUOTES, 'UTF-8') ?>
      </td>

      <td class="joke-category">
        <strong>Joke Category:</strong>
        <?= htmlspecialchars($joke['categoryName'], ENT_QUOTES, 'UTF-8') ?>
      </td>

      <td class="joke-author">
        (by <?= htmlspecialchars($joke['authorname'], ENT_QUOTES, 'UTF-8') ?>)
        <a href="editjoke.php?id=<?= $joke['id'] ?>">Edit</a>
      </td>

      <td class="joke-delete">
        <form action="deletejoke.php" method="post">
          <input type="hidden" name="id" value="<?= $joke['id'] ?>">
          <input type="submit" value="Delete">
        </form>
      </td>
    </tr>
  <?php endforeach; ?>
</table>
</div>
