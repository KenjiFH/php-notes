<?php
declare(strict_types=1);

namespace Tests;

use App\Database;
use App\NoteRepository;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;

final class NoteRepositoryTest extends TestCase
{
    public function testAddListAndDelete(): void
    {
        $repo = new NoteRepository(Database::connect(':memory:'));

        $id = $repo->add('  SQLite Guide ', 'https://sqlite.org');
        $notes = $repo->all();

        self::assertCount(1, $notes);
        self::assertSame($id, (int) $notes[0]['id']);
        self::assertSame('SQLite Guide', $notes[0]['title']);

        self::assertTrue($repo->delete($id));
        self::assertSame([], $repo->all());
    }

    public function testRejectsBlankTitle(): void
    {
        $repo = new NoteRepository(Database::connect(':memory:'));

        $this->expectException(InvalidArgumentException::class);
        $repo->add('   ');
    }
}