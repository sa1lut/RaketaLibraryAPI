<?php

declare(strict_types=1);

namespace App\Services;

use App\Core\HttpException;
use App\Core\Request;
use App\Models\User;
use App\Repositories\UserRepository;
use App\Validation\Validator;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;
use Throwable;

class AuthService
{
    private UserRepository $users;

    public function __construct()
    {
        $this->users = new UserRepository();
    }

    public function register(string $login, string $password, string $passwordConfirmation): array
    {
        if ($password !== $passwordConfirmation) {
            throw new HttpException(422, 'Password confirmation does not match');
        }

        $login = Validator::requiredString(['login' => $login], 'login', 3, 100);
        $password = Validator::requiredString(['password' => $password], 'password', 6, 100);

        if ($this->users->findByLogin($login)) {
            throw new HttpException(409, 'Login already exists');
        }

        $hash = password_hash($password, PASSWORD_DEFAULT);
        $user = $this->users->create($login, $hash);

        return ['token' => $this->issueToken($user)];
    }

    public function login(string $login, string $password): array
    {
        $user = $this->users->findByLogin($login);
        $passwordHash = $user ? $user->getPasswordHash() : null;
        if (!$user || $passwordHash === null || !password_verify($password, $passwordHash)) {
            throw new HttpException(401, 'Invalid credentials');
        }

        return ['token' => $this->issueToken($user)];
    }

    public function requireUser(Request $request): array
    {
        $header = $request->getHeader('Authorization');
        if (!$header || stripos($header, 'Bearer ') !== 0) {
            throw new HttpException(401, 'Unauthorized');
        }

        $token = trim(substr($header, 7));
        if ($token === '') {
            throw new HttpException(401, 'Unauthorized');
        }

        try {
            $payload = JWT::decode($token, new Key($this->secret(), 'HS256'));
        } catch (Throwable $e) {
            throw new HttpException(401, 'Invalid token');
        }

        $userId = isset($payload->sub) ? (int) $payload->sub : 0;
        if ($userId <= 0) {
            throw new HttpException(401, 'Invalid token');
        }

        $user = $this->users->findById($userId);
        if (!$user) {
            throw new HttpException(401, 'User not found');
        }

        return $user->toArray();
    }

    private function issueToken(User $user): string
    {
        $ttlMinutes = (int) (getenv('JWT_TTL_MINUTES') ?: 1440);
        $now = time();
        $payload = [
            'sub' => $user->getId(),
            'login' => $user->getLogin(),
            'iat' => $now,
            'exp' => $now + ($ttlMinutes * 60),
        ];

        return JWT::encode($payload, $this->secret(), 'HS256');
    }

    private function secret(): string
    {
        $secret = getenv('JWT_SECRET') ?: '';
        if ($secret === '') {
            throw new HttpException(500, 'JWT secret not configured');
        }

        return $secret;
    }
}
