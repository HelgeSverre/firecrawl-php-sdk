<?php

declare(strict_types=1);

namespace HelgeSverre\Firecrawl\Enums;

/**
 * Status of a crawl or batch scrape job.
 */
enum JobStatus: string
{
    case Scraping = 'scraping';
    case Completed = 'completed';
    case Failed = 'failed';
    case Cancelled = 'cancelled';
    case Processing = 'processing';

    /**
     * Check if the job is in a terminal state.
     */
    public function isTerminal(): bool
    {
        return in_array($this, [self::Completed, self::Failed, self::Cancelled], true);
    }
}
