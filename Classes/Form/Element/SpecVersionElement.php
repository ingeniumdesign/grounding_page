<?php

declare(strict_types=1);

/*
 * (c) 2026 Sebastian Schmal - INGENIUMDESIGN <info@ingeniumdesign.de>
 *
 * This file is part of the TYPO3 extension "grounding_page".
 */

namespace ID\GroundingPage\Form\Element;

use ID\GroundingPage\Constants\GroundingPage;
use TYPO3\CMS\Backend\Form\Element\AbstractFormElement;
use TYPO3\CMS\Core\Imaging\IconFactory;
use TYPO3\CMS\Core\Imaging\IconSize;
use TYPO3\CMS\Core\Utility\GeneralUtility;

/**
 * Renders the Grounding Page Standard specification version as a read-only display in the backend,
 * with a link to the official specification.
 */
class SpecVersionElement extends AbstractFormElement
{
    public function render(): array
    {
        $result = $this->initializeResultArray();
        $version = GroundingPage::SPEC_VERSION;
        $languageService = $this->getLanguageService();

        // German backend opens the German version of the specification
        $specUrl = GroundingPage::SPEC_URL;
        if ($languageService->getLocale()?->getLanguageCode() === 'de') {
            $specUrl .= 'de/';
        }

        $icon = GeneralUtility::makeInstance(IconFactory::class)->getIcon('actions-window-open', IconSize::SMALL)->render();

        // Backend badge, readable in light and dark mode, and a core button opening the specification
        $result['html'] = '<div class="formengine-field-item t3js-formengine-field-item">'
            . '<div class="form-control-wrap">'
            . '<span class="badge text-bg-primary">'
            . htmlspecialchars('Grounding Page Standard v' . $version)
            . '</span>'
            . '<a class="btn btn-default btn-sm ms-2" href="' . htmlspecialchars($specUrl) . '" target="_blank" rel="noopener noreferrer">'
            . $icon . ' '
            . htmlspecialchars($languageService->sL('LLL:EXT:grounding_page/Resources/Private/Language/locallang.xlf:pages.tx_grounding_spec_version.link'))
            . '</a>'
            . '</div>'
            . '</div>';
        $result['html'] = $this->wrapWithFieldsetAndLegend($result['html']);

        return $result;
    }
}
