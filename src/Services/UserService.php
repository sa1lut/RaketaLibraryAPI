<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\User;
use App\Repositories\UserRepository;

class UserService
{
    private UserRepository $users;

    public function __construct()
    {
        $this->users = new UserRepository();
    }

    public function listUsers(): array
    {
        $users = $this->users->all();
        return array_map(static fn(User $user): array => $user->toArray(), $users);
    }
}
