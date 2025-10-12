<?php

declare(strict_types=1);

namespace HelgeSverre\Firecrawl\Enums;

/**
 * PDF page format options.
 */
enum PdfFormat: string
{
    case A0 = 'A0';
    case A1 = 'A1';
    case A2 = 'A2';
    case A3 = 'A3';
    case A4 = 'A4';
    case A5 = 'A5';
    case A6 = 'A6';
    case Letter = 'Letter';
    case Legal = 'Legal';
    case Tabloid = 'Tabloid';
    case Ledger = 'Ledger';
}
