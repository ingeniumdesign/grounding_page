<?php

declare(strict_types=1);

/*
 * (c) 2026 Sebastian Schmal - INGENIUMDESIGN <info@ingeniumdesign.de>
 *
 * This file is part of the TYPO3 extension "grounding_page".
 */

namespace ID\GroundingPage\DataProcessing;

use TYPO3\CMS\Frontend\ContentObject\ContentObjectRenderer;
use TYPO3\CMS\Frontend\ContentObject\DataProcessorInterface;

/**
 * Provides the record of the current page (in the current language) as a Fluid variable,
 * the same data as TypoScript "page:" getText.
 *
 * Usage in TypoScript:
 *   dataProcessing {
 *       1200 = ID\GroundingPage\DataProcessing\PageRecordProcessor
 *       1200.as = pageRecord
 *   }
 */
class PageRecordProcessor implements DataProcessorInterface
{
    public function process(
        ContentObjectRenderer $cObj,
        array $contentObjectConfiguration,
        array $processorConfiguration,
        array $processedData
    ): array {
        $pageRecord = $cObj->getRequest()->getAttribute('frontend.page.information')?->getPageRecord() ?? [];

        $variableName = $processorConfiguration['as'] ?? 'pageRecord';
        $processedData[$variableName] = $pageRecord;
        return $processedData;
    }
}
