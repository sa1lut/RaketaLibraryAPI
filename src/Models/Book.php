<?php

declare(strict_types=1);

namespace App\Models;

class Book
{
    private int $id;
    private string $title;
    private ?string $url;
    private ?string $externalId;
    private ?string $deletedAt;

    public function __construct(
        int $id,
        string $title,
        ?string $url = null,
        ?string $externalId = null,
        ?string $deletedAt = null
    ) {
        $this->id = $id;
        $this->title = $title;
        $this->url = $url;
        $this->externalId = $externalId;
        $this->deletedAt = $deletedAt;
    }

    public static function fromArray(array $data): self
    {
        $id = isset($data['id']) ? (int) $data['id'] : 0;
        $title = isset($data['title']) ? (string) $data['title'] : '';
        $url = $data['url'] ?? null;
        $externalId = $data['external_id'] ?? null;
        $deletedAt = $data['deleted_at'] ?? null;

        return new self(
            $id,
            $title,
            $url !== null ? (string) $url : null,
            $externalId !== null ? (string) $externalId : null,
            $deletedAt !== null ? (string) $deletedAt : null
        );
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getTitle(): string
    {
        return $this->title;
    }

    public function getUrl(): ?string
    {
        return $this->url;
    }

    public function getExternalId(): ?string
    {
        return $this->externalId;
    }

    public function getDeletedAt(): ?string
    {
        return $this->deletedAt;
    }

    public function toListItem(): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
        ];
    }

    public function toDetails(): array
    {
        return [
            'title' => $this->title,
            'url' => $this->url,
        ];
    }

    public function toPublicArray(): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'url' => $this->url,
        ];
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'url' => $this->url,
            'external_id' => $this->externalId,
            'deleted_at' => $this->deletedAt,
        ];
    }
}

