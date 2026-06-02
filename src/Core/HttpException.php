<?php

declare(strict_types=1);

namespace App\Core;

use Exception;

class HttpException extends Exception
{
    private int $status;
    private array $details;

    public function __construct(int $status, string $message, array $details = [])
    {
        parent::__construct($message);
        $this->status = $status;
        $this->details = $details;
    }

    public function getStatus(): int
    {
        return $this->status;
    }

    public function getDetails(): array
    {
        return $this->details;
    }
}
