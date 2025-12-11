<?php

declare(strict_types=1);

namespace App\Actions\Notifications\Send;

use App\DTO\Notification\NotifyData;

interface NotificationSendActionInterface
{
    public function notify(NotifyData $data): bool;
}
