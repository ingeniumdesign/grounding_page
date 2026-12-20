<?php

declare(strict_types=1);

/*
 * (c) 2026 Sebastian Schmal - INGENIUMDESIGN <info@ingeniumdesign.de>
 *
 * This file is part of the TYPO3 extension "grounding_page".
 */

namespace ID\GroundingPage\ViewHelpers;

use TYPO3Fluid\Fluid\Core\ViewHelper\AbstractViewHelper;

/**
 * Renders the JSON-LD block (additionalProperty) of a Core Facts section.
 *
 * Usage:
 *   <gp:entriesJsonLd entries="{entries}" entityId="{entityId}" />
 */
class EntriesJsonLdViewHelper extends AbstractViewHelper
{
    /**
     * @var bool
     */
    protected $escapeOutput = false;

    public function initializeArguments(): void
    {
        $this->registerArgument('entries', 'array', 'Array of entry records', true);
        $this->registerArgument('entityId', 'string', 'Stable @id of the entity the entries belong to', false, '');
    }

    public function render(): string
    {
        $entries = $this->arguments['entries'];

        if (empty($entries)) {
            return '';
        }

        $properties = [];
        foreach ($entries as $entry) {
            // DatabaseQueryProcessor wraps each record in a 'data' sub-array
            $record = $entry['data'] ?? $entry;
            $properties[] = [
                '@type' => 'PropertyValue',
                'name' => $record['entry_key'] ?? '',
                'value' => $record['entry_value'] ?? '',
            ];
        }

        $jsonLd = ['@context' => 'https://schema.org'];
        if (!empty($this->arguments['entityId'])) {
            $jsonLd['@id'] = $this->arguments['entityId'];
        }
        $jsonLd['additionalProperty'] = $properties;

        $json = json_encode($jsonLd, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG);

        return '<script type="application/ld+json">' . "\n" . $json . "\n" . '</script>';
    }
}
