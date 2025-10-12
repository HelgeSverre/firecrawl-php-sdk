<?php

declare(strict_types=1);

namespace HelgeSverre\Firecrawl\Enums;

/**
 * Webhook event types.
 */
enum WebhookEvent: string
{
    case Completed = 'completed';
    case Failed = 'failed';
    case Page = 'page';
    case Started = 'started';
}
