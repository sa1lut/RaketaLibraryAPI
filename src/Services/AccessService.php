<?php

declare(strict_types=1);

namespace App\Services;

use App\Core\HttpException;
use App\Repositories\AccessRepository;
use App\Repositories\UserRepository;

class AccessService
{
    private AccessRepository $access;
    private UserRepository $users;

    public function __construct()
    {
        $this->access = new AccessRepository();
        $this->users = new UserRepository();
    }

    public function grantAccess(int $ownerId, int $granteeId): void
    {
        if ($ownerId === $granteeId) {
            throw new HttpException(422, 'Cannot grant access to yourself');
        }

        if (!$this->users->findById($granteeId)) {
            throw new HttpException(404, 'User not found');
        }

        $this->access->grant($ownerId, $granteeId);
    }

    public function ensureAccess(int $ownerId, int $granteeId): void
    {
        if (!$this->access->hasAccess($ownerId, $granteeId)) {
            throw new HttpException(403, 'Access denied');
        }
    }
}
