<?php
declare(strict_types=1);

namespace App;

use InvalidArgumentException;
use PDO;

final class NoteRepository
{
    public function __construct(private readonly PDO $pdo) {}

    /** @return list<array{id:int,title:string,url:string,created_at:string}> */
    public function all(): array
    {
        $stmt = $this->pdo->query(
            'SELECT id, title, url, created_at FROM notes ORDER BY id DESC'
        );

        /** @var list<array{id:int,title:string,url:string,created_at:string}> */
        return $stmt->fetchAll();
    }

    public function add(string $title, string $url = ''): int
    {
        $title = trim($title);
        $url = trim($url);

        if ($title === '') {
            throw new InvalidArgumentException('Note title cannot be empty.');
        }

        if ($url !== '' && !filter_var($url, FILTER_VALIDATE_URL)) {
            throw new InvalidArgumentException('Invalid URL.');
        }

        $stmt = $this->pdo->prepare(
            'INSERT INTO notes (title, url) VALUES (:title, :url)'
        );
        $stmt->execute(['title' => $title, 'url' => $url]);

        return (int) $this->pdo->lastInsertId();
    }

    public function delete(int $id): bool
    {
        if ($id <= 0) {
            return false;
        }

        $stmt = $this->pdo->prepare('DELETE FROM notes WHERE id = :id');
        $stmt->execute(['id' => $id]);

        return $stmt->rowCount() > 0;
    }
}