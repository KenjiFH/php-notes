<?php
declare(strict_types=1);

use App\Database;
use App\NoteRepository;
use App\View;

$autoload = dirname(__DIR__) . '/vendor/autoload.php';
if (is_file($autoload)) {
    require $autoload;
} else {
    spl_autoload_register(static function (string $class): void {
        $prefix = 'App\\';
        if (!str_starts_with($class, $prefix)) {
            return;
        }
        $file = dirname(__DIR__) . '/src/' . str_replace('\\', '/', substr($class, strlen($prefix))) . '.php';
        if (is_file($file)) {
            require $file;
        }
    });
}

$repo = new NoteRepository(Database::connect(dirname(__DIR__) . '/notes.sqlite'));
$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    try {
        if ($action === 'add') {
            $repo->add((string) ($_POST['title'] ?? ''), (string) ($_POST['url'] ?? ''));
        } elseif ($action === 'delete') {
            $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
            if ($id) {
                $repo->delete($id);
            }
        }
        header('Location: /');
        exit;
    } catch (InvalidArgumentException $e) {
        $error = $e->getMessage();
    }
}

$notes = $repo->all();
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>PHP Notes</title>
</head>
<body>
  <h1>Bookmarks & Notes</h1>

  <?php if ($error !== null): ?>
    <p role="alert"><?= View::escape($error) ?></p>
  <?php endif; ?>

  <form method="post">
    <input type="hidden" name="action" value="add">
    <input type="text" name="title" placeholder="Note or bookmark title" required>
    <input type="url" name="url" placeholder="https://example.com (optional)">
    <button type="submit">Save</button>
  </form>

  <ul>
    <?php foreach ($notes as $note): ?>
      <li>
        <?php $safeUrl = View::safeUrl($note['url']); ?>
        <?php if ($safeUrl !== null): ?>
          <a href="<?= View::escape($safeUrl) ?>" target="_blank" rel="noopener noreferrer"><?= View::escape($note['title']) ?></a>
        <?php else: ?>
          <?= View::escape($note['title']) ?>
        <?php endif; ?>
        <form method="post" style="display:inline">
          <input type="hidden" name="action" value="delete">
          <input type="hidden" name="id" value="<?= (int) $note['id'] ?>">
          <button type="submit">Delete</button>
        </form>
      </li>
    <?php endforeach; ?>
  </ul>
</body>
</html>