<?php

declare(strict_types=1);

/*
 * (c) 2026 Sebastian Schmal - INGENIUMDESIGN <info@ingeniumdesign.de>
 *
 * This file is part of the TYPO3 extension "grounding_page".
 */

use ID\GroundingPage\Constants\GroundingPage;
use TYPO3\CMS\Core\Utility\ExtensionManagementUtility;

defined('TYPO3') or die();

(static function (): void {
    $ll = 'LLL:EXT:grounding_page/Resources/Private/Language/locallang.xlf:';

    // Entity class select items with a translated hint, the stored value stays the English class name
    $entityClassItems = [['label' => '', 'value' => '']];
    foreach (GroundingPage::ENTITY_CLASSES as $entityClass => $group) {
        $entityClassItems[] = [
            'label' => $ll . 'pages.tx_grounding_entity_class.' . str_replace(' ', '_', strtolower($entityClass)),
            'value' => $entityClass,
            'group' => $group,
        ];
    }

    // Schema type select items with a translated hint, the stored value stays the type name
    $schemaTypeItems = [['label' => $ll . 'pages.tx_grounding_schema_type.auto', 'value' => '']];
    foreach (GroundingPage::SCHEMA_TYPES as $schemaType) {
        $schemaTypeItems[] = [
            'label' => $ll . 'pages.tx_grounding_schema_type.' . $schemaType,
            'value' => $schemaType,
        ];
    }

    // Add columns to pages TCA
    $groundingColumns = [
        'tx_grounding_entity_class' => [
            'exclude' => true,
            // Same entity in all languages, maintained in the default language
            'l10n_mode' => 'exclude',
            'l10n_display' => 'defaultAsReadonly',
            'label' => $ll . 'pages.tx_grounding_entity_class',
            'description' => $ll . 'pages.tx_grounding_entity_class.description',
            'config' => [
                'type' => 'select',
                'renderType' => 'selectSingle',
                'items' => $entityClassItems,
                'itemGroups' => [
                    'actors' => $ll . 'pages.tx_grounding_entity_class.group.actors',
                    'offerings' => $ll . 'pages.tx_grounding_entity_class.group.offerings',
                    'knowledge' => $ll . 'pages.tx_grounding_entity_class.group.knowledge',
                    'evidence' => $ll . 'pages.tx_grounding_entity_class.group.evidence',
                    'context' => $ll . 'pages.tx_grounding_entity_class.group.context',
                ],
                'required' => true,
                'size' => 1,
                'maxitems' => 1,
            ],
        ],
        'tx_grounding_schema_type' => [
            'exclude' => true,
            // Same entity in all languages, maintained in the default language
            'l10n_mode' => 'exclude',
            'l10n_display' => 'defaultAsReadonly',
            'label' => $ll . 'pages.tx_grounding_schema_type',
            'description' => $ll . 'pages.tx_grounding_schema_type.description',
            'config' => [
                'type' => 'select',
                'renderType' => 'selectSingle',
                'items' => $schemaTypeItems,
                'size' => 1,
                'maxitems' => 1,
            ],
        ],
        'tx_grounding_status' => [
            'exclude' => true,
            'label' => $ll . 'pages.tx_grounding_status',
            'description' => $ll . 'pages.tx_grounding_status.description',
            'config' => [
                'type' => 'select',
                'renderType' => 'selectSingle',
                'items' => [
                    ['label' => $ll . 'pages.tx_grounding_status.none', 'value' => ''],
                    ['label' => $ll . 'pages.tx_grounding_status.active', 'value' => 'active'],
                    ['label' => $ll . 'pages.tx_grounding_status.deprecated', 'value' => 'deprecated'],
                ],
                'default' => 'active',
                'size' => 1,
                'maxitems' => 1,
            ],
        ],
        'tx_grounding_reviewed_by' => [
            'exclude' => true,
            'label' => $ll . 'pages.tx_grounding_reviewed_by',
            'description' => $ll . 'pages.tx_grounding_reviewed_by.description',
            'config' => [
                'type' => 'input',
                'size' => 30,
                'max' => 255,
                'eval' => 'trim',
                'required' => true,
                'placeholder' => $ll . 'pages.tx_grounding_reviewed_by.placeholder',
            ],
        ],
        'tx_grounding_reviewed_by_type' => [
            'exclude' => true,
            'label' => $ll . 'pages.tx_grounding_reviewed_by_type',
            'description' => $ll . 'pages.tx_grounding_reviewed_by_type.description',
            'config' => [
                'type' => 'select',
                'renderType' => 'selectSingle',
                'items' => [
                    ['label' => $ll . 'pages.tx_grounding_reviewed_by_type.person', 'value' => 'Person'],
                    ['label' => $ll . 'pages.tx_grounding_reviewed_by_type.organization', 'value' => 'Organization'],
                ],
                'default' => 'Person',
                'size' => 1,
                'maxitems' => 1,
            ],
        ],
        'tx_grounding_last_reviewed' => [
            'exclude' => true,
            'label' => $ll . 'pages.tx_grounding_last_reviewed',
            'description' => $ll . 'pages.tx_grounding_last_reviewed.description',
            'config' => [
                'type' => 'datetime',
                'format' => 'date',
                'dbType' => 'date',
                'required' => true,
            ],
        ],
        'tx_grounding_spec_version' => [
            'exclude' => true,
            'label' => $ll . 'pages.tx_grounding_spec_version',
            'config' => [
                // No database column
                'type' => 'none',
                'renderType' => 'groundingPageSpecVersion',
            ],
        ],
    ];

    // Add the doktype to the page type selector
    ExtensionManagementUtility::addTcaSelectItem(
        'pages',
        'doktype',
        [
            'label' => 'LLL:EXT:grounding_page/Resources/Private/Language/locallang.xlf:pages.doktype.groundingpage',
            'value' => (string)GroundingPage::DOKTYPE,
            'icon' => 'apps-pagetree-groundingpage',
            'group' => 'default',
        ]
    );

    // Register icon for doktype in page tree
    $GLOBALS['TCA']['pages']['ctrl']['typeicon_classes'][GroundingPage::DOKTYPE] = 'apps-pagetree-groundingpage';

    ExtensionManagementUtility::addTCAcolumns('pages', $groundingColumns);

    // Copy the standard page type definition so our custom doktype has a showitem to modify.
    // Without this, addToAllTCAtypes() silently does nothing for unknown doktypes.
    $GLOBALS['TCA']['pages']['types'][GroundingPage::DOKTYPE] =
        $GLOBALS['TCA']['pages']['types'][\TYPO3\CMS\Core\Domain\Repository\PageRepository::DOKTYPE_DEFAULT];

    // v14: allow all records on Grounding Pages, v13: see ext_tables.php
    $GLOBALS['TCA']['pages']['types'][GroundingPage::DOKTYPE]['allowedRecordTypes'] = ['*'];

    // Add "Grounding Page" tab, only visible for doktype 11470
    ExtensionManagementUtility::addToAllTCAtypes(
        'pages',
        '--div--;' . $ll . 'pages.tab.groundingpage,'
        . 'tx_grounding_spec_version,'
        . 'tx_grounding_entity_class,'
        . 'tx_grounding_schema_type,'
        . '--palette--;;groundingReview,'
        . '--palette--;;groundingOptional,',
        (string)GroundingPage::DOKTYPE,
        'after:title'
    );

    // Define palette for optional fields
    $GLOBALS['TCA']['pages']['palettes']['groundingOptional'] = [
        'label' => $ll . 'pages.palette.optional',
        'showitem' => 'tx_grounding_status',
    ];

    // Define palette for the fact review
    $GLOBALS['TCA']['pages']['palettes']['groundingReview'] = [
        'label' => $ll . 'pages.palette.review',
        'showitem' =>
            'tx_grounding_reviewed_by, tx_grounding_reviewed_by_type, --linebreak--, ' .
            'tx_grounding_last_reviewed',
    ];
})();
