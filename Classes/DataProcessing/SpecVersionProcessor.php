<?php

declare(strict_types=1);

/*
 * (c) 2026 Sebastian Schmal - INGENIUMDESIGN <info@ingeniumdesign.de>
 *
 * This file is part of the TYPO3 extension "grounding_page".
 */

namespace ID\GroundingPage\DataProcessing;

use ID\GroundingPage\Constants\GroundingPage;
use TYPO3\CMS\Frontend\ContentObject\ContentObjectRenderer;
use TYPO3\CMS\Frontend\ContentObject\DataProcessorInterface;

/**
 * Provides the SPEC_VERSION constant as a Fluid variable.
 *
 * Usage in TypoScript:
 *   dataProcessing {
 *       1200 = ID\GroundingPage\DataProcessing\SpecVersionProcessor
 *       1200.as = specVersion
 *   }
 */
class SpecVersionProcessor implements DataProcessorInterface
{
    public function process(
        ContentObjectRenderer $cObj,
        array $contentObjectConfiguration,
        array $processorConfiguration,
        array $processedData
    ): array {
        $variableName = $processorConfiguration['as'] ?? 'specVersion';
        $processedData[$variableName] = GroundingPage::SPEC_VERSION;
        return $processedData;
    }
}
