<?php

declare(strict_types=1);

namespace HelgeSverre\Firecrawl\Enums;

/**
 * Sitemap handling mode for map and crawl operations.
 */
enum SitemapMode: string
{
    case Only = 'only';
    case Include = 'include';
    case Skip = 'skip';
}
