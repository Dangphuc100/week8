<form action="" method="post">
  <label for="joketext">Type your joke here:</label><br>
  <textarea id="joketext" name="joketext" rows="3" cols="40"></textarea>

  <select name="authors">
      <option value="">Select an author</option>
      <?php foreach ($authors as $author): ?>
        <option value="<?= $author['id']; ?>"><?= htmlspecialchars($author['name'], ENT_QUOTES, 'UTF-8'); ?></option>
      <?php endforeach; ?>
  </select>
<select name="categoryid" id="categoryid">
  <option value="">Select a category</option>
  <?php foreach ($categories as $category): ?>
    <option value="<?= htmlspecialchars($category['id'], ENT_QUOTES, 'UTF-8'); ?>">
      <?= htmlspecialchars($category['categoryName'], ENT_QUOTES, 'UTF-8'); ?>
    </option>
  <?php endforeach; ?>
</select>

<?php
  // Build a select box from files in the images directory
  $imagesDir = realpath(__DIR__ . '/../images');
  $imageFiles = [];
  if ($imagesDir && is_dir($imagesDir)) {
    foreach (scandir($imagesDir) as $f) {
      if (in_array(strtolower(pathinfo($f, PATHINFO_EXTENSION)), ['png','jpg','jpeg','gif'])) {
        $imageFiles[] = $f;
      }
    }
  }
?>

<?php if (!empty($imageFiles)): ?>
  <label for="image">Choose an image:</label>
  <select name="image" id="image">
    <?php foreach ($imageFiles as $img): ?>
      <option value="<?= htmlspecialchars($img, ENT_QUOTES, 'UTF-8'); ?>"><?= htmlspecialchars($img, ENT_QUOTES, 'UTF-8'); ?></option>
    <?php endforeach; ?>
  </select>
<?php else: ?>
  <p>No images found in the images folder.</p>
<?php endif; ?>
  <input type="submit" name='submit' value="Add">
</form>