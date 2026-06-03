<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Core\Database;
use App\Models\User;
use PDO;

class UserRepository
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::connection();
    }

    public function findByLogin(string $login): ?User
    {
        $stmt = $this->db->prepare('SELECT id, login, password_hash FROM users WHERE login = :login');
        $stmt->execute(['login' => $login]);
        $user = $stmt->fetch();
        return $user ? User::fromArray($user) : null;
    }

    public function findById(int $id): ?User
    {
        $stmt = $this->db->prepare('SELECT id, login FROM users WHERE id = :id');
        $stmt->execute(['id' => $id]);
        $user = $stmt->fetch();
        return $user ? User::fromArray($user) : null;
    }

    public function create(string $login, string $passwordHash): User
    {
        $stmt = $this->db->prepare('INSERT INTO users (login, password_hash) VALUES (:login, :password_hash)');
        $stmt->execute([
            'login' => $login,
            'password_hash' => $passwordHash,
        ]);

        $id = (int) $this->db->lastInsertId();
        return new User($id, $login, $passwordHash);
    }

    public function all(): array
    {
        $stmt = $this->db->query('SELECT id, login FROM users ORDER BY id ASC');
        $rows = $stmt->fetchAll();
        return array_map(static fn(array $row): User => User::fromArray($row), $rows);
    }
}
