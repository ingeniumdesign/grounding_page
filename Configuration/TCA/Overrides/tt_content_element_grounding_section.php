<?php

declare(strict_types=1);

/*
 * (c) 2026 Sebastian Schmal - INGENIUMDESIGN <info@ingeniumdesign.de>
 *
 * This file is part of the TYPO3 extension "grounding_page".
 *
 * Content element "Grounding Section" (CType: grounding_section)
 * Provides a section type selector (Introduction / Core Facts / FAQ / Official Profiles and Identifiers /
 * References / Closing), the texts of introduction and closing and IRRE inline records for entries.
 */

use TYPO3\CMS\Core\Utility\ExtensionManagementUtility;

defined('TYPO3') or die();

(static function (): void {
    $ll = 'LLL:EXT:grounding_page/Resources/Private/Language/locallang.xlf:';

    // Register the Grounding Section as a CType option (also builds the new content element wizard entry)
    ExtensionManagementUtility::addTcaSelectItem(
        'tt_content',
        'CType',
        [
            'label' => $ll . 'tt_content.CType.grounding_section',
            'description' => $ll . 'tt_content.CType.grounding_section.description',
            'value' => 'grounding_section',
            'icon' => 'content-grounding-section',
            'group' => 'default',
        ]
    );

    // Add custom columns: section type selector, texts of introduction and closing, IRRE entries
    $newColumns = [
        'tx_grounding_section_type' => [
            'exclude' => true,
            'label' => $ll . 'tt_content.tx_grounding_section_type',
            'description' => $ll . 'tt_content.tx_grounding_section_type.description',
            'onChange' => 'reload',
            'config' => [
                'type' => 'select',
                'renderType' => 'selectSingle',
                'items' => [
                    [
                        'label' => $ll . 'tt_content.tx_grounding_section_type.intro',
                        'value' => 'intro',
                    ],
                    [
                        'label' => $ll . 'tt_content.tx_grounding_section_type.facts',
                        'value' => 'facts',
                    ],
                    [
                        'label' => $ll . 'tt_content.tx_grounding_section_type.faq',
                        'value' => 'faq',
                    ],
                    [
                        'label' => $ll . 'tt_content.tx_grounding_section_type.profiles',
                        'value' => 'profiles',
                    ],
                    [
                        'label' => $ll . 'tt_content.tx_grounding_section_type.links',
                        'value' => 'links',
                    ],
                    [
                        'label' => $ll . 'tt_content.tx_grounding_section_type.closing',
                        'value' => 'closing',
                    ],
                ],
                'default' => 'facts',
                'size' => 1,
                'maxitems' => 1,
            ],
        ],
        'tx_grounding_human_notice_text' => [
            'exclude' => true,
            'label' => $ll . 'tt_content.tx_grounding_human_notice_text',
            'description' => $ll . 'tt_content.tx_grounding_human_notice_text.description',
            'displayCond' => 'FIELD:tx_grounding_section_type:=:intro',
            'config' => [
                'type' => 'text',
                'enableRichtext' => true,
                'richtextConfiguration' => 'grounding_page_minimal',
                'rows' => 3,
                'softref' => 'typolink_tag,email[subst],url',
                'eval' => 'trim',
            ],
        ],
        'tx_grounding_disambiguation_text' => [
            'exclude' => true,
            'label' => $ll . 'tt_content.tx_grounding_disambiguation_text',
            'description' => $ll . 'tt_content.tx_grounding_disambiguation_text.description',
            'displayCond' => 'FIELD:tx_grounding_section_type:=:closing',
            'config' => [
                'type' => 'text',
                'enableRichtext' => true,
                'richtextConfiguration' => 'grounding_page_minimal',
                'rows' => 3,
                'softref' => 'typolink_tag,email[subst],url',
                'eval' => 'trim',
                'placeholder' => $ll . 'tt_content.tx_grounding_disambiguation_text.placeholder',
            ],
        ],
        'tx_grounding_trust_signals_text' => [
            'exclude' => true,
            'label' => $ll . 'tt_content.tx_grounding_trust_signals_text',
            'description' => $ll . 'tt_content.tx_grounding_trust_signals_text.description',
            'displayCond' => 'FIELD:tx_grounding_section_type:=:closing',
            'config' => [
                'type' => 'text',
                'enableRichtext' => true,
                'richtextConfiguration' => 'grounding_page_minimal',
                'rows' => 3,
                'softref' => 'typolink_tag,email[subst],url',
                'eval' => 'trim',
                'placeholder' => $ll . 'tt_content.tx_grounding_trust_signals_text.placeholder',
            ],
        ],
        'tx_grounding_entries' => [
            'exclude' => true,
            'label' => $ll . 'tt_content.tx_grounding_entries',
            // Introduction and closing have texts instead of entries
            'displayCond' => 'FIELD:tx_grounding_section_type:!IN:intro,closing',
            'config' => [
                'type' => 'inline',
                'foreign_table' => 'tx_groundingpage_domain_model_entry',
                'foreign_field' => 'content_element',
                'foreign_sortby' => 'sorting',
                'maxitems' => 9999,
                'appearance' => [
                    'collapseAll' => true,
                    'expandSingle' => true,
                    'useSortable' => true,
                    'showPossibleLocalizationRecords' => true,
                    'showAllLocalizationLink' => true,
                    'newRecordLinkTitle' => $ll . 'tt_content.tx_grounding_entries.addItem',
                    'levelLinksPosition' => 'top',
                ],
            ],
        ],
    ];

    ExtensionManagementUtility::addTCAcolumns('tt_content', $newColumns);

    // Show the own icon in page and list module
    $GLOBALS['TCA']['tt_content']['ctrl']['typeicon_classes']['grounding_section'] = 'content-grounding-section';

    // Define showitem layout for the Grounding Section CE
    $GLOBALS['TCA']['tt_content']['types']['grounding_section'] = [
        'showitem' => '
            --div--;LLL:EXT:core/Resources/Private/Language/Form/locallang_tabs.xlf:general,
                --palette--;;general,
            --div--;' . $ll . 'tt_content.tab.groundingsection,
                tx_grounding_section_type,
                header;' . $ll . 'tt_content.header.groundingsection,
                header_layout,
                bodytext,
                tx_grounding_human_notice_text,
                tx_grounding_disambiguation_text,
                tx_grounding_trust_signals_text,
                tx_grounding_entries,
            --div--;LLL:EXT:core/Resources/Private/Language/Form/locallang_tabs.xlf:language,
                --palette--;;language,
            --div--;LLL:EXT:core/Resources/Private/Language/Form/locallang_tabs.xlf:access,
                hidden,
                starttime,
                endtime,
        ',
        'columnsOverrides' => [
            // Introduction: core header as H1, closing: no heading of its own
            'header' => [
                'description' => $ll . 'tt_content.header.groundingsection.description',
                'displayCond' => 'FIELD:tx_grounding_section_type:!=:closing',
            ],
            'header_layout' => [
                'displayCond' => 'FIELD:tx_grounding_section_type:=:intro',
            ],
            // Introduction: lead sentence (definition of the entity)
            'bodytext' => [
                'label' => $ll . 'tt_content.bodytext.groundingsection',
                'description' => $ll . 'tt_content.bodytext.groundingsection.description',
                'displayCond' => 'FIELD:tx_grounding_section_type:=:intro',
                'config' => [
                    'enableRichtext' => true,
                    'richtextConfiguration' => 'grounding_page_minimal',
                    'rows' => 3,
                    // Checked by the form only (like all TCA required fields), not for other section types
                    'required' => true,
                    'placeholder' => $ll . 'tt_content.bodytext.groundingsection.placeholder',
                ],
            ],
        ],
    ];
})();
