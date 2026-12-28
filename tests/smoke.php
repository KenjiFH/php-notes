<?php
declare(strict_types=1);

use App\Database;
use App\NoteRepository;
use App\View;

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

$repo = new NoteRepository(Database::connect(':memory:'));
$id = $repo->add('PHP Docs', 'https://www.php.net');

assert($id > 0, 'Expected positive inserted ID');
assert(count($repo->all()) === 1, 'Expected 1 note');
assert(View::safeUrl('javascript:alert(1)') === null, 'Expected unsafe scheme blocked');
assert($repo->delete($id) === true, 'Expected delete to return true');
assert($repo->all() === [], 'Expected empty notes after delete');

echo "OK\n";