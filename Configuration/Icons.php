<?php

declare(strict_types=1);

/*
 * (c) 2026 Sebastian Schmal - INGENIUMDESIGN <info@ingeniumdesign.de>
 *
 * This file is part of the TYPO3 extension "grounding_page".
 */

use TYPO3\CMS\Core\Imaging\IconProvider\SvgIconProvider;

return [
    'grounding-page-extension' => [
        'provider' => SvgIconProvider::class,
        'source' => 'EXT:grounding_page/Resources/Public/Icons/Extension.svg',
    ],
    'apps-pagetree-groundingpage' => [
        'provider' => SvgIconProvider::class,
        'source' => 'EXT:grounding_page/Resources/Public/Icons/apps-pagetree-groundingpage.svg',
    ],
    'content-grounding-section' => [
        'provider' => SvgIconProvider::class,
        'source' => 'EXT:grounding_page/Resources/Public/Icons/content-grounding-section.svg',
    ],
];
