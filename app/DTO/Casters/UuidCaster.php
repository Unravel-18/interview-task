<?php

namespace App\DTO\Casters;

use Ramsey\Uuid\Uuid;
use Ramsey\Uuid\UuidInterface;
use Spatie\LaravelData\Casts\Cast;
use Spatie\LaravelData\Support\Creation\CreationContext;
use Spatie\LaravelData\Support\DataProperty;

class UuidCaster implements Cast
{

    public function cast(DataProperty $property, mixed $value, array $properties, CreationContext $context): UuidInterface
    {
        if ($value instanceof UuidInterface) {
            return $value;
        }
        return Uuid::fromString((string) $value);
    }
}
