<?php

namespace App\Actions\Notifications\Send;

use App\DTO\Notification\NotifyData;
use App\Services\Notifications\Drivers\DriverInterface;

class NotificationSendAction implements NotificationSendActionInterface
{
    private DriverInterface $driver;

    public function __construct(DriverInterface $driver)
    {
        $this->driver = $driver;
    }

    public function notify(NotifyData $data): bool
    {
        return $this->driver->send(
            toEmail: $data->to_email,
            subject: $data->subject,
            message: $data->message,
            reference: $data->resource_id->toString(),
        );
    }
}
