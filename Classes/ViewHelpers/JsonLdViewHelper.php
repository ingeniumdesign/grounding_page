<?php

declare(strict_types=1);

/*
 * (c) 2026 Sebastian Schmal - INGENIUMDESIGN <info@ingeniumdesign.de>
 *
 * This file is part of the TYPO3 extension "grounding_page".
 */

namespace ID\GroundingPage\ViewHelpers;

use ID\GroundingPage\Constants\GroundingPage;
use TYPO3\CMS\Core\Utility\GeneralUtility;
use TYPO3\CMS\Frontend\ContentObject\ContentObjectRenderer;
use TYPO3Fluid\Fluid\Core\ViewHelper\AbstractViewHelper;

/**
 * Renders a JSON-LD script block from page properties and the lead sentence of the
 * Grounding Section "Introduction": the WebPage and its main entity, linked by a stable @id.
 *
 * Usage:
 *   <gp:jsonLd page="{pageRecord}" pageUrl="{f:uri.page(pageUid: pageRecord.uid, absolute: 1)}" description="{data.bodytext}" language="{siteLanguage.hreflang}" />
 */
class JsonLdViewHelper extends AbstractViewHelper
{
    /**
     * @var bool
     */
    protected $escapeOutput = false;

    public function initializeArguments(): void
    {
        $this->registerArgument('page', 'array', 'Page record data', true);
        $this->registerArgument('pageUrl', 'string', 'Absolute URL of the page', true);
        $this->registerArgument('description', 'string', 'Lead sentence of the entity (HTML)', false, '');
        $this->registerArgument('language', 'string', 'BCP47 language code', false, '');
        $this->registerArgument('reviewedBy', 'string', 'Name of the fact reviewer', false, '');
        $this->registerArgument('reviewedByType', 'string', 'Person or Organization', false, 'Person');
        $this->registerArgument('lastReviewed', 'string', 'Date of the last fact review (Y-m-d)', false, '');
    }

    public function render(): string
    {
        $page = $this->arguments['page'];
        $pageUrl = $this->arguments['pageUrl'];
        $language = !empty($this->arguments['language']) ? $this->arguments['language'] : 'en';

        $entityId = $this->getEntityId((int)($page['uid'] ?? 0)) ?: $pageUrl . '#entity';
        $schemaType = $this->resolveSchemaType($page);
        $name = $page['title'] ?? '';
        // Keep words apart at line breaks, list items and paragraphs
        $lead = str_replace(['<br', '<li', '<p'], [' <br', ' <li', ' <p'], (string)$this->arguments['description']);
        $description = trim(html_entity_decode(strip_tags($lead), ENT_QUOTES | ENT_HTML5, 'UTF-8'));

        $webPage = [
            '@type' => 'WebPage',
            '@id' => $pageUrl,
            'url' => $pageUrl,
            'name' => $name,
            'inLanguage' => $language,
        ];

        // dateModified from pages.tstamp
        $tstamp = (int)($page['tstamp'] ?? 0);
        if ($tstamp > 0) {
            $webPage['dateModified'] = date('c', $tstamp);
        }

        // dateCreated from pages.crdate (optional)
        $crdate = (int)($page['crdate'] ?? 0);
        if ($crdate > 0) {
            $webPage['dateCreated'] = date('c', $crdate);
        }

        // Fact review (optional, only complete and only if passed by the template that shows it)
        if (!empty($this->arguments['reviewedBy']) && !empty($this->arguments['lastReviewed'])) {
            $webPage['lastReviewed'] = $this->arguments['lastReviewed'];
            $webPage['reviewedBy'] = [
                '@type' => $this->arguments['reviewedByType'],
                'name' => $this->arguments['reviewedBy'],
            ];
        }

        // creativeWorkStatus (optional, only if set)
        if (!empty($page['tx_grounding_status'])) {
            $statusMap = [
                'active' => 'Active Definition',
                'deprecated' => 'Deprecated',
            ];
            $webPage['creativeWorkStatus'] = $statusMap[$page['tx_grounding_status']] ?? $page['tx_grounding_status'];
        }

        $jsonLd = [
            '@context' => 'https://schema.org',
            '@graph' => [
                $webPage + ['mainEntity' => ['@id' => $entityId]],
                [
                    // WebPage is already the page itself, the entity has no specific type then
                    '@type' => $schemaType === 'WebPage' ? 'Thing' : $schemaType,
                    '@id' => $entityId,
                    'mainEntityOfPage' => $pageUrl,
                    'name' => $name,
                    'description' => $description,
                ],
            ],
        ];

        $json = json_encode($jsonLd, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG);

        return '<script type="application/ld+json">' . "\n" . $json . "\n" . '</script>';
    }

    /**
     * The URL of the default language, identical in all languages. Empty if the default language is hidden.
     */
    private function getEntityId(int $pageUid): string
    {
        $contentObject = GeneralUtility::makeInstance(ContentObjectRenderer::class);
        $contentObject->setRequest($GLOBALS['TYPO3_REQUEST']);
        return $contentObject->createUrl([
            'parameter' => $pageUid,
            'language' => '0',
            'section' => 'entity',
            'forceAbsoluteUrl' => true,
        ]);
    }

    /**
     * An empty schema type means "Automatic": use the type mapped to the entity class.
     * WebPage is the page itself, the Standard requires a specific type for the entity.
     */
    private function resolveSchemaType(array $page): string
    {
        if (!empty($page['tx_grounding_schema_type']) && $page['tx_grounding_schema_type'] !== 'WebPage') {
            return $page['tx_grounding_schema_type'];
        }

        return GroundingPage::DEFAULT_SCHEMA_TYPES[$page['tx_grounding_entity_class'] ?? ''] ?? 'WebPage';
    }
}
