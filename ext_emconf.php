<?php

/*
 * (c) 2026 Sebastian Schmal - INGENIUMDESIGN <info@ingeniumdesign.de>
 *
 * This file is part of the TYPO3 extension "grounding_page".
 *
 * This program is free software; you can redistribute it and/or modify
 * it under the terms of the GNU General Public License as published by
 * the Free Software Foundation; either version 2 of the License, or
 * (at your option) any later version.
 */

$EM_CONF[$_EXTKEY] = [
    'title' => 'Grounding Page',
    'description' => 'A TYPO3 page type for structured, AI-readable entity pages based on the Grounding Page Standard v2.0, as a new page or on an existing About us page',
    'category' => 'fe',
    'author' => 'Sebastian Schmal',
    'author_email' => 'info@ingeniumdesign.de',
    'author_company' => 'INGENIUMDESIGN',
    'state' => 'stable',
    'version' => '14.4.2',
    'constraints' => [
        'depends' => [
            'php' => '8.2.0-8.99.99',
            'typo3' => '13.4.0-14.3.99',
            'fluid_styled_content' => '13.4.0-14.3.99',
            'rte_ckeditor' => '13.4.0-14.3.99',
        ],
        'conflicts' => [],
        'suggests' => [
            'seo' => '',
        ],
    ],
];
