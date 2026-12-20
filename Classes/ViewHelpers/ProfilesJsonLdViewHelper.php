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
 * Renders the JSON-LD block (sameAs) of an Official Profiles and Identifiers section.
 *
 * Usage:
 *   <gp:profilesJsonLd entries="{entries}" entityId="{entityId}" />
 */
class ProfilesJsonLdViewHelper extends AbstractViewHelper
{
    /**
     * @var bool
     */
    protected $escapeOutput = false;

    public function initializeArguments(): void
    {
        $this->registerArgument('entries', 'array', 'Array of entry records', true);
        $this->registerArgument('entityId', 'string', 'Stable @id of the entity the profiles belong to', true);
    }

    public function render(): string
    {
        // Default and current language may use different domains
        $ownHosts = array_map('strtolower', [(string)parse_url($this->arguments['entityId'], PHP_URL_HOST), $GLOBALS['TYPO3_REQUEST']->getUri()->getHost()]);
        $sameAs = [];
        foreach ($this->arguments['entries'] as $entry) {
            // DatabaseQueryProcessor wraps each record in a 'data' sub-array
            $record = $entry['data'] ?? $entry;
            $url = trim($record['entry_value'] ?? '');
            // Only external URLs (not the own domain), other values are just displayed
            if (preg_match('#^https?://\S+$#i', $url) && !in_array(strtolower((string)parse_url($url, PHP_URL_HOST)), $ownHosts, true)) {
                $sameAs[] = $url;
            }
        }

        if ($sameAs === []) {
            return '';
        }

        $jsonLd = [
            '@context' => 'https://schema.org',
            '@id' => $this->arguments['entityId'],
            'sameAs' => $sameAs,
        ];

        $json = json_encode($jsonLd, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG);

        return '<script type="application/ld+json">' . "\n" . $json . "\n" . '</script>';
    }
}
