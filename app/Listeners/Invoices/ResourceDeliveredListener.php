<?php

namespace App\Listeners\Invoices;

use App\Events\Invoices\ResourceDeliveredEvent;
use App\Services\Invoices\InvoiceService;
use Illuminate\Contracts\Queue\ShouldQueue;

class ResourceDeliveredListener implements ShouldQueue
{
    private InvoiceService $service;

    // Added to make sure that before the job starts, the status in the invoice will be changed to “sending.”
    public int $delay = 3;
    public function __construct(InvoiceService $service)
    {
        $this->service = $service;
    }


    public function handle(ResourceDeliveredEvent $event): void
    {
        $this->service->markAsSent($event->resourceId);
    }
}
