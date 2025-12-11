<?php

namespace App\Facades\Notifications;

use Illuminate\Support\Facades\Facade;

final class Notification extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return 'notification.facade';
    }
}
