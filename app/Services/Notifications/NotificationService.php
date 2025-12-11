<?php

declare(strict_types=1);

namespace App\Services\Notifications;

use App\Events\Invoices\ResourceDeliveredEvent;
use Illuminate\Contracts\Events\Dispatcher;
use Ramsey\Uuid\Uuid;

final readonly class NotificationService
{
    private Dispatcher $dispatcher;

    public function __construct(Dispatcher $dispatcher)
    {
        $this->dispatcher = $dispatcher;
    }

    public function delivered(string $reference): void
    {
        $this->dispatcher->dispatch(new ResourceDeliveredEvent(
            resourceId: Uuid::fromString($reference),
        ));
    }
}
