<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\HttpException;
use App\Core\Request;
use App\Core\Response;
use App\Services\AuthService;

class AuthController
{
    private AuthService $auth;

    public function __construct()
    {
        $this->auth = new AuthService();
    }

    public function login(Request $request): void
    {
        $data = $request->getJson();
        if ($data === []) {
            $data = $request->getPost();
        }

        $login = $data['login'] ?? '';
        $password = $data['password'] ?? '';
        if ($login === '' || $password === '') {
            throw new HttpException(422, 'Login and password are required');
        }

        $result = $this->auth->login($login, $password);
        Response::json($result);
    }

    public function register(Request $request): void
    {
        $data = $request->getJson();
        if ($data === []) {
            $data = $request->getPost();
        }

        $login = $data['login'] ?? '';
        $password = $data['password'] ?? '';
        $confirmation = $data['password_confirmation'] ?? '';
        if ($login === '' || $password === '' || $confirmation === '') {
            throw new HttpException(422, 'Login, password, and confirmation are required');
        }

        $result = $this->auth->register($login, $password, $confirmation);
        Response::json($result, 201);
    }
}
