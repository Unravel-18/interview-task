<?php

declare(strict_types=1);

namespace App\Services\Notifications\Drivers;

use App\Services\Notifications\NotificationService;

class DummyDriver implements DriverInterface
{

    private NotificationService $notificationService;
    public function __construct(NotificationService $notificationService)
    {
        $this->notificationService = $notificationService;
    }

    public function send(string $toEmail, string $subject, string $message, string $reference): bool
    {
        //I cannot call the URL directly, for example via route(‘notification.hook’),
        // because the request comes from inside the Docker container to localhost:8000
        // (specified in .env) and results is a CURL error.
        // I call the same method as the webhook in the controller.
        try {
            $this->notificationService->delivered($reference);
            return true;
        } catch (\Throwable $exception) {
            report($exception);
            return false;
        }
    }
}
