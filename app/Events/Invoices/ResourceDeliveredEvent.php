<?php

declare(strict_types=1);

namespace App\Events\Invoices;

use Ramsey\Uuid\UuidInterface;

final readonly class ResourceDeliveredEvent
{
    public UUidInterface $resourceId;

    public function __construct(UuidInterface $resourceId)
    {
        $this->resourceId = $resourceId;
    }
}
