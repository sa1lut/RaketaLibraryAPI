<?php

declare(strict_types=1);

namespace App\Models;

class User
{
    private int $id;
    private string $login;
    private ?string $passwordHash;

    public function __construct(int $id, string $login, ?string $passwordHash = null)
    {
        $this->id = $id;
        $this->login = $login;
        $this->passwordHash = $passwordHash;
    }

    public static function fromArray(array $data): self
    {
        $id = isset($data['id']) ? (int) $data['id'] : 0;
        $login = isset($data['login']) ? (string) $data['login'] : '';
        $passwordHash = $data['password_hash'] ?? null;

        return new self($id, $login, $passwordHash !== null ? (string) $passwordHash : null);
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getLogin(): string
    {
        return $this->login;
    }

    public function getPasswordHash(): ?string
    {
        return $this->passwordHash;
    }

    public function toArray(bool $includePasswordHash = false): array
    {
        $data = [
            'id' => $this->id,
            'login' => $this->login,
        ];

        if ($includePasswordHash) {
            $data['password_hash'] = $this->passwordHash;
        }

        return $data;
    }
}

