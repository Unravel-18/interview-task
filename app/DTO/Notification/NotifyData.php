<?php

declare(strict_types=1);

namespace App\DTO\Notification;

use App\DTO\Casters\UuidCaster;
use Ramsey\Uuid\UuidInterface;
use Spatie\LaravelData\Attributes\WithCast;
use Spatie\LaravelData\Data;

final class NotifyData extends Data
{
    public function __construct(
        #[WithCast(UuidCaster::class)]
        public UuidInterface $resource_id,
        public string $to_email,
        public string $subject,
        public string $message,
    ) {}
}
