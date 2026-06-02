<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\HttpException;
use App\Core\Request;
use App\Core\Response;
use App\Services\AccessService;
use App\Services\BookService;
use App\Services\ExternalBookService;

class BooksController
{
    private BookService $books;
    private AccessService $access;

    public function __construct()
    {
        $this->books = new BookService();
        $this->access = new AccessService();
    }

    public function index(Request $request): void
    {
        $user = $request->getUser();
        $list = $this->books->list((int) $user['id']);
        Response::json($list);
    }

    public function store(Request $request): void
    {
        $user = $request->getUser();
        $data = $request->getJson();
        if ($data === []) {
            $data = $request->getPost();
        }

        $title = $data['title'] ?? '';
        $url = $data['url'] ?? null;

        $file = $request->getFile('file');
        if ($file && $file['error'] === UPLOAD_ERR_OK) {
            $mime = $file['type'] ?? '';
            if ($mime !== 'text/plain') {
                throw new HttpException(422, 'Only text files are supported');
            }

            $content = file_get_contents($file['tmp_name']);
            if ($content !== false) {
                $url = $content;
            }
        }

        $book = $this->books->create((int) $user['id'], $title, $url);
        Response::json($book, 201);
    }

    public function show(Request $request, array $params): void
    {
        $user = $request->getUser();
        $bookId = (int) ($params['id'] ?? 0);
        $book = $this->books->get((int) $user['id'], $bookId);
        Response::json($book);
    }

    public function update(Request $request, array $params): void
    {
        $user = $request->getUser();
        $data = $request->getJson();
        if ($data === []) {
            $data = $request->getPost();
        }

        $bookId = (int) ($params['id'] ?? 0);
        $title = $data['title'] ?? null;
        $url = $data['url'] ?? null;

        $book = $this->books->update((int) $user['id'], $bookId, $title, $url);
        Response::json($book);
    }

    public function destroy(Request $request, array $params): void
    {
        $user = $request->getUser();
        $bookId = (int) ($params['id'] ?? 0);
        $this->books->softDelete((int) $user['id'], $bookId);
        Response::json(['status' => 'deleted']);
    }

    public function restore(Request $request, array $params): void
    {
        $user = $request->getUser();
        $bookId = (int) ($params['id'] ?? 0);
        $this->books->restore((int) $user['id'], $bookId);
        Response::json(['status' => 'restored']);
    }

    public function userBooks(Request $request, array $params): void
    {
        $user = $request->getUser();
        $ownerId = (int) ($params['id'] ?? 0);

        $this->access->ensureAccess($ownerId, (int) $user['id']);
        $list = $this->books->list($ownerId);
        Response::json($list);
    }
}
