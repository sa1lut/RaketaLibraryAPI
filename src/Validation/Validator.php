<?php

declare(strict_types=1);

namespace App\Validation;

use App\Core\HttpException;

class Validator
{
    public static function requiredString(array $data, string $field, int $min = 1, int $max = 255): string
    {
        if (!isset($data[$field])) {
            throw new HttpException(422, 'Validation failed', ['field' => $field, 'rule' => 'required']);
        }

        $value = trim((string) $data[$field]);
        if ($value === '') {
            throw new HttpException(422, 'Validation failed', ['field' => $field, 'rule' => 'required']);
        }

        $length = strlen($value);
        if ($length < $min || $length > $max) {
            throw new HttpException(422, 'Validation failed', ['field' => $field, 'rule' => 'length']);
        }

        return $value;
    }

    public static function optionalString(array $data, string $field, int $max = 10000): ?string
    {
        if (!isset($data[$field])) {
            return null;
        }

        $value = trim((string) $data[$field]);
        if ($value === '') {
            return null;
        }

        if (strlen($value) > $max) {
            throw new HttpException(422, 'Validation failed', ['field' => $field, 'rule' => 'max']);
        }

        return $value;
    }
}
