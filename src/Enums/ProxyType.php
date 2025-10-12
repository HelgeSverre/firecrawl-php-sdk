<?php

declare(strict_types=1);

namespace HelgeSverre\Firecrawl\Enums;

/**
 * Proxy type for scraping requests.
 */
enum ProxyType: string
{
    case Basic = 'basic';
    case Stealth = 'stealth';
    case Auto = 'auto';
}
