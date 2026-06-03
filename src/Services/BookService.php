<?php

declare(strict_types=1);

namespace App\Services;

use App\Core\HttpException;
use App\Models\Book;
use App\Repositories\BookRepository;
use App\Validation\Validator;

class BookService
{
    private BookRepository $books;

    public function __construct()
    {
        $this->books = new BookRepository();
    }

    public function list(int $ownerId): array
    {
        $books = $this->books->listByOwner($ownerId);
        return array_map(static fn(Book $book): array => $book->toListItem(), $books);
    }

    public function create(int $ownerId, string $title, ?string $url, ?string $externalId = null): array
    {
        $title = $this->sanitize($title) ?? '';
        $url = $this->sanitize($url);

        $title = Validator::requiredString(['title' => $title], 'title', 1, 255);
        $url = $url !== null ? Validator::optionalString(['url' => $url], 'url', 1000000) : null;

        $book = $this->books->create($ownerId, $title, $url, $externalId);
        return $book->toPublicArray();
    }

    public function get(int $ownerId, int $bookId): array
    {
        $book = $this->books->findByOwner($bookId, $ownerId);
        if (!$book) {
            throw new HttpException(404, 'Book not found');
        }

        return $book->toDetails();
    }

    public function update(int $ownerId, int $bookId, ?string $title, ?string $url): array
    {
        if ($title === null && $url === null) {
            throw new HttpException(422, 'No data to update');
        }

        if ($title !== null) {
            $title = $this->sanitize($title) ?? '';
            $title = Validator::requiredString(['title' => $title], 'title', 1, 255);
        }

        if ($url !== null) {
            $url = $this->sanitize($url);
            $url = $url !== null ? Validator::optionalString(['url' => $url], 'url', 1000000) : null;
        }

        $existing = $this->books->findByOwner($bookId, $ownerId);
        if (!$existing) {
            throw new HttpException(404, 'Book not found');
        }

        $finalTitle = $title ?? $existing->getTitle();
        $finalText = $url ?? $existing->getUrl();

        $book = $this->books->update($bookId, $ownerId, $finalTitle, $finalText);
        return $book->toPublicArray();
    }

    public function softDelete(int $ownerId, int $bookId): void
    {
        $book = $this->books->findByOwner($bookId, $ownerId);
        if (!$book) {
            throw new HttpException(404, 'Book not found');
        }

        $this->books->softDelete($bookId, $ownerId);
    }

    public function restore(int $ownerId, int $bookId): void
    {
        $book = $this->books->findByOwner($bookId, $ownerId, true);
        if (!$book || $book->getDeletedAt() === null) {
            throw new HttpException(404, 'Book not found or not deleted');
        }

        $this->books->restore($bookId, $ownerId);
    }

    private function sanitize(?string $value): ?string
    {
        if ($value === null) {
            return null;
        }

        $clean = trim(strip_tags($value));
        return $clean === '' ? null : $clean;
    }
}
