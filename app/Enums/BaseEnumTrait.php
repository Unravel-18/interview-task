<?php

namespace App\Enums;

trait BaseEnumTrait
{

    public static function names(?self ...$values): array
    {
        return array_column($values ?: self::cases(), 'name');
    }

    public static function values(?self ...$values): array
    {
        return array_column($values ?: self::cases(), 'value');
    }

    public static function all(): array
    {
        return array_column(self::cases(), 'value');
    }

    public static function toArray(): array
    {
        return array_column(self::cases(), 'name','value');
    }
}
