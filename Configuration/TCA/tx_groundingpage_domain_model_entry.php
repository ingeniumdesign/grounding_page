<?php

declare(strict_types=1);

/*
 * (c) 2026 Sebastian Schmal - INGENIUMDESIGN <info@ingeniumdesign.de>
 *
 * This file is part of the TYPO3 extension "grounding_page".
 */

$ll = 'LLL:EXT:grounding_page/Resources/Private/Language/locallang.xlf:';
$entryLl = $ll . 'tx_groundingpage_domain_model_entry.';

// Field names, help texts and examples per section type of the content element
$sectionTypeTexts = static fn (string $sectionType, string $labels): array => [
    'showitem' => 'entry_key, entry_value, hidden, --palette--;;language',
    'columnsOverrides' => [
        'entry_key' => [
            'label' => $entryLl . 'entry_key.' . $labels,
            'description' => $entryLl . 'entry_key.' . $sectionType . '.description',
            'config' => [
                'placeholder' => $entryLl . 'entry_key.' . $sectionType . '.placeholder',
            ],
        ],
        'entry_value' => [
            'label' => $entryLl . 'entry_value.' . $labels,
            'description' => $entryLl . 'entry_value.' . $sectionType . '.description',
            'config' => [
                'placeholder' => $entryLl . 'entry_value.' . $sectionType . '.placeholder',
            ],
        ],
    ],
];

return [
    'ctrl' => [
        'title' => $ll . 'tx_groundingpage_domain_model_entry',
        'label' => 'entry_key',
        'label_alt' => 'entry_value',
        'label_alt_force' => true,
        'tstamp' => 'tstamp',
        'crdate' => 'crdate',
        'delete' => 'deleted',
        'enablecolumns' => [
            'disabled' => 'hidden',
        ],
        'sortby' => 'sorting',
        'languageField' => 'sys_language_uid',
        'transOrigPointerField' => 'l10n_parent',
        'transOrigDiffSourceField' => 'l10n_diffsource',
        // Record type = section type of the content element (like sys_file_reference 'uid_local:type')
        'type' => 'content_element:tx_grounding_section_type',
        'iconfile' => 'EXT:grounding_page/Resources/Public/Icons/content-grounding-section.svg',
        'hideTable' => true,
        'security' => [
            'ignorePageTypeRestriction' => true,
        ],
    ],
    'types' => [
        // Fallback: content element not saved yet, its section type is the default "facts"
        '0' => $sectionTypeTexts('facts', 'facts'),
        'facts' => $sectionTypeTexts('facts', 'facts'),
        'faq' => $sectionTypeTexts('faq', 'faq'),
        'profiles' => $sectionTypeTexts('profiles', 'link'),
        'links' => $sectionTypeTexts('links', 'link'),
    ],
    'palettes' => [
        // Hidden, but required: new entries get the language of the content element
        'language' => [
            'showitem' => 'sys_language_uid, l10n_parent',
            'isHiddenPalette' => true,
        ],
    ],
    'columns' => [
        'hidden' => [
            'exclude' => true,
            'label' => 'LLL:EXT:core/Resources/Private/Language/locallang_general.xlf:LGL.visible',
            'config' => [
                'type' => 'check',
                'renderType' => 'checkboxToggle',
                'items' => [
                    [
                        'label' => '',
                        'invertStateDisplay' => true,
                    ],
                ],
            ],
        ],
        'sys_language_uid' => [
            'label' => 'LLL:EXT:core/Resources/Private/Language/locallang_general.xlf:LGL.language',
            'config' => [
                'type' => 'language',
            ],
        ],
        'l10n_parent' => [
            'displayCond' => 'FIELD:sys_language_uid:>:0',
            'label' => 'l10n_parent',
            'config' => [
                'type' => 'select',
                'renderType' => 'selectSingle',
                'items' => [
                    ['label' => '', 'value' => 0],
                ],
                'foreign_table' => 'tx_groundingpage_domain_model_entry',
                'foreign_table_where' => 'AND {#tx_groundingpage_domain_model_entry}.{#pid}=###CURRENT_PID### AND {#tx_groundingpage_domain_model_entry}.{#sys_language_uid} IN (-1,0)',
                'default' => 0,
            ],
        ],
        'l10n_diffsource' => [
            'config' => [
                'type' => 'passthrough',
            ],
        ],
        // Parent content element, also source of the record type (must be a relation, not passthrough)
        'content_element' => [
            'label' => $entryLl . 'content_element',
            'config' => [
                'type' => 'group',
                'allowed' => 'tt_content',
                'size' => 1,
                'maxitems' => 1,
                'relationship' => 'manyToOne',
                'hideSuggest' => true,
            ],
        ],
        'entry_key' => [
            'exclude' => true,
            'label' => $entryLl . 'entry_key',
            'config' => [
                'type' => 'input',
                'size' => 40,
                'max' => 255,
                'eval' => 'trim',
                'required' => true,
            ],
        ],
        'entry_value' => [
            'exclude' => true,
            'label' => $entryLl . 'entry_value',
            'config' => [
                'type' => 'text',
                'rows' => 3,
                'eval' => 'trim',
                'required' => true,
            ],
        ],
    ],
];
