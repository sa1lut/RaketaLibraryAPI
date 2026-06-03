<?php

declare(strict_types=1);

namespace App\Models;

class AccessGrant
{
    private int $ownerId;
    private int $granteeId;

    public function __construct(int $ownerId, int $granteeId)
    {
        $this->ownerId = $ownerId;
        $this->granteeId = $granteeId;
    }

    public static function fromArray(array $data): self
    {
        $ownerId = isset($data['owner_id']) ? (int) $data['owner_id'] : 0;
        $granteeId = isset($data['grantee_id']) ? (int) $data['grantee_id'] : 0;

        return new self($ownerId, $granteeId);
    }

    public function getOwnerId(): int
    {
        return $this->ownerId;
    }

    public function getGranteeId(): int
    {
        return $this->granteeId;
    }

    public function toArray(): array
    {
        return [
            'owner_id' => $this->ownerId,
            'grantee_id' => $this->granteeId,
        ];
    }
}

