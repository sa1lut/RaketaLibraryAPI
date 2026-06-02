<?php

declare(strict_types=1);

use App\Controllers\AuthController;
use App\Controllers\BooksController;
use App\Controllers\UsersController;
use App\Core\HttpException;
use App\Core\Logger;
use App\Core\Request;
use App\Core\Response;
use App\Core\Router;
use App\Services\AuthService;
use Dotenv\Dotenv;

require __DIR__ . '/../vendor/autoload.php';

$dotenv = Dotenv::createImmutable(dirname(__DIR__));
$dotenv->safeLoad();

set_exception_handler(function (Throwable $e): void {
    if ($e instanceof HttpException) {
        Response::json(['error' => $e->getMessage(), 'details' => $e->getDetails()], $e->getStatus());
    }

    Logger::error('Unhandled exception', [
        'message' => $e->getMessage(),
        'file' => $e->getFile(),
        'line' => $e->getLine(),
    ]);

    Response::json(['error' => 'Internal server error'], 500);
});

$router = new Router();
$router->setAuthGuard(function (Request $request): array {
    $authService = new AuthService();
    return $authService->requireUser($request);
});

$router->post('/auth/login', [AuthController::class, 'login']);
$router->post('/auth/register', [AuthController::class, 'register']);

$router->get('/books', [BooksController::class, 'index'], true);
$router->post('/books', [BooksController::class, 'store'], true);
$router->get('/books/{id}', [BooksController::class, 'show'], true);
$router->put('/books/{id}', [BooksController::class, 'update'], true);
$router->patch('/books/{id}', [BooksController::class, 'update'], true);
$router->delete('/books/{id}', [BooksController::class, 'destroy'], true);
$router->post('/books/{id}/restore', [BooksController::class, 'restore'], true);

$router->get('/booksSearch', [BooksController::class, 'searchExternal'], true);
$router->post('/booksImport', [BooksController::class, 'importExternal'], true);

$router->get('/users', [UsersController::class, 'index'], true);
$router->post('/users/{id}/grant-access', [UsersController::class, 'grantAccess'], true);
$router->get('/users/{id}/books', [BooksController::class, 'userBooks'], true);

$router->dispatch();
