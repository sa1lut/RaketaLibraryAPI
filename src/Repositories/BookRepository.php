<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Core\Database;
use App\Models\Book;
use PDO;

class BookRepository
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::connection();
    }

    public function listByOwner(int $ownerId): array
    {
        $stmt = $this->db->prepare('SELECT id, title FROM books WHERE owner_id = :owner_id AND deleted_at IS NULL ORDER BY id DESC');
        $stmt->execute(['owner_id' => $ownerId]);
        $rows = $stmt->fetchAll();
        return array_map(static fn(array $row): Book => Book::fromArray($row), $rows);
    }

    public function findByOwner(int $bookId, int $ownerId, bool $includeDeleted = false): ?Book
    {
        $sql = 'SELECT id, title, url, external_id, deleted_at FROM books WHERE id = :id AND owner_id = :owner_id';
        if (!$includeDeleted) {
            $sql .= ' AND deleted_at IS NULL';
        }
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $bookId, 'owner_id' => $ownerId]);
        $book = $stmt->fetch();
        return $book ? Book::fromArray($book) : null;
    }

    public function create(int $ownerId, string $title, ?string $url, ?string $externalId): Book
    {
        $stmt = $this->db->prepare('INSERT INTO books (owner_id, title, url, external_id) VALUES (:owner_id, :title, :url, :external_id)');
        $stmt->execute([
            'owner_id' => $ownerId,
            'title' => $title,
            'url' => $url,
            'external_id' => $externalId,
        ]);

        $id = (int) $this->db->lastInsertId();
        return new Book($id, $title, $url, $externalId, null);
    }

    public function update(int $bookId, int $ownerId, ?string $title, ?string $url): Book
    {
        $stmt = $this->db->prepare('UPDATE books SET title = :title, url = :url, updated_at = NOW() WHERE id = :id AND owner_id = :owner_id AND deleted_at IS NULL');
        $stmt->execute([
            'id' => $bookId,
            'owner_id' => $ownerId,
            'title' => $title,
            'url' => $url,
        ]);

        return $this->findByOwner($bookId, $ownerId) ?: new Book($bookId, (string) $title, $url, null, null);
    }

    public function softDelete(int $bookId, int $ownerId): void
    {
        $stmt = $this->db->prepare('UPDATE books SET deleted_at = NOW() WHERE id = :id AND owner_id = :owner_id AND deleted_at IS NULL');
        $stmt->execute(['id' => $bookId, 'owner_id' => $ownerId]);
    }

    public function restore(int $bookId, int $ownerId): void
    {
        $stmt = $this->db->prepare('UPDATE books SET deleted_at = NULL WHERE id = :id AND owner_id = :owner_id');
        $stmt->execute(['id' => $bookId, 'owner_id' => $ownerId]);
    }
}
