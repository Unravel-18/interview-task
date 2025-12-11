<?php

declare(strict_types=1);

namespace App\Enums\Invoices;

use App\Enums\BaseEnumTrait;

enum InvoiceStatusEnum: string
{
    use BaseEnumTrait;

    case Draft = 'draft';
    case Sending = 'sending';
    case SentToClient = 'sent-to-client';
}
