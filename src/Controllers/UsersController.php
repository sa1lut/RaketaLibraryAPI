<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Request;
use App\Core\Response;
use App\Services\AccessService;
use App\Services\UserService;

class UsersController
{
    private UserService $users;
    private AccessService $access;

    public function __construct()
    {
        $this->users = new UserService();
        $this->access = new AccessService();
    }

    public function index(Request $request): void
    {
        $list = $this->users->listUsers();
        Response::json($list);
    }

    public function grantAccess(Request $request, array $params): void
    {
        $user = $request->getUser();
        $granteeId = (int) ($params['id'] ?? 0);

        $this->access->grantAccess((int) $user['id'], $granteeId);
        Response::json(['status' => 'ok']);
    }
}
