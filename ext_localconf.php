<?php

declare(strict_types=1);

/*
 * (c) 2026 Sebastian Schmal - INGENIUMDESIGN <info@ingeniumdesign.de>
 *
 * This file is part of the TYPO3 extension "grounding_page".
 */

use ID\GroundingPage\Form\Element\SpecVersionElement;

defined('TYPO3') or die();

(static function (): void {
    // Register custom form element for spec version display
    $GLOBALS['TYPO3_CONF_VARS']['SYS']['formEngine']['nodeRegistry'][1706000000] = [
        'nodeName' => 'groundingPageSpecVersion',
        'priority' => 40,
        'class' => SpecVersionElement::class,
    ];

    // Add the RTE Minimal Config
    $GLOBALS['TYPO3_CONF_VARS']['RTE']['Presets']['grounding_page_minimal'] = 'EXT:grounding_page/Configuration/RTE/grounding_page_minimal.yaml';
})();
