<?php

declare(strict_types=1);

namespace App\Core;

class Logger
{
    public static function error(string $message, array $context = []): void
    {
        $line = date('Y-m-d H:i:s') . ' ERROR ' . $message . ' ' . json_encode($context) . PHP_EOL;
        $path = dirname(__DIR__, 2) . '/storage/logs/app.log';
        file_put_contents($path, $line, FILE_APPEND);
    }
}
