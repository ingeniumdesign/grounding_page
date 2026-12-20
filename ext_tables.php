<?php

declare(strict_types=1);

/*
 * (c) 2026 Sebastian Schmal - INGENIUMDESIGN <info@ingeniumdesign.de>
 *
 * This file is part of the TYPO3 extension "grounding_page".
 */

use ID\GroundingPage\Constants\GroundingPage;
use TYPO3\CMS\Core\DataHandling\PageDoktypeRegistry;
use TYPO3\CMS\Core\Information\Typo3Version;
use TYPO3\CMS\Core\Utility\GeneralUtility;

defined('TYPO3') or die();

(static function (): void {
    // v13: allow all records on Grounding Pages, v14: see TCA/Overrides/pages.php
    if (GeneralUtility::makeInstance(Typo3Version::class)->getMajorVersion() < 14) {
        GeneralUtility::makeInstance(PageDoktypeRegistry::class)->add(
            GroundingPage::DOKTYPE,
            [
                'allowedTables' => '*',
            ]
        );
    }
})();
