<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Core\Database;
use PDO;

class AccessRepository
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::connection();
    }

    public function grant(int $ownerId, int $granteeId): void
    {
        $stmt = $this->db->prepare('INSERT IGNORE INTO access_grants (owner_id, grantee_id) VALUES (:owner_id, :grantee_id)');
        $stmt->execute([
            'owner_id' => $ownerId,
            'grantee_id' => $granteeId,
        ]);
    }

    public function hasAccess(int $ownerId, int $granteeId): bool
    {
        $stmt = $this->db->prepare('SELECT id FROM access_grants WHERE owner_id = :owner_id AND grantee_id = :grantee_id');
        $stmt->execute([
            'owner_id' => $ownerId,
            'grantee_id' => $granteeId,
        ]);
        return (bool) $stmt->fetch();
    }
}
