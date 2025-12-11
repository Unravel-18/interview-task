<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\Notifications;

use App\Http\Controllers\Controller;
use App\Services\Notifications\NotificationService;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;

class NotificationController extends Controller
{
    private NotificationService $notificationService;

    public function __construct(NotificationService $notificationService)
    {
        $this->notificationService = $notificationService;
    }

    public function hook(string $action, string $uuid): JsonResponse
    {
        match ($action) {
            'delivered' => $this->notificationService->delivered($uuid),
            default => null,
        };

        return new JsonResponse(null, Response::HTTP_OK);
    }
}
