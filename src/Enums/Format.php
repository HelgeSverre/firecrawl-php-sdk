<?php

declare(strict_types=1);

namespace HelgeSverre\Firecrawl\Enums;

/**
 * Available output formats for scraping.
 */
enum Format: string
{
    case Markdown = 'markdown';
    case Html = 'html';
    case RawHtml = 'rawHtml';
    case Links = 'links';
    case Images = 'images';
    case Screenshot = 'screenshot';
    case Summary = 'summary';
    case ChangeTracking = 'changeTracking';
    case Json = 'json';
    case Attributes = 'attributes';
}
