<?php

declare(strict_types=1);

/*
 * (c) 2026 Sebastian Schmal - INGENIUMDESIGN <info@ingeniumdesign.de>
 *
 * This file is part of the TYPO3 extension "grounding_page".
 */

namespace ID\GroundingPage\Constants;

/**
 * Central constants for the Grounding Page extension.
 */
final class GroundingPage
{
    /**
     * Grounding Page Standard specification version.
     * Updated by the developer on extension upgrades.
     */
    public const SPEC_VERSION = '2.0';

    /**
     * Official specification of the Grounding Page Standard (English).
     * The German version is at SPEC_URL . 'de/'.
     */
    public const SPEC_URL = 'https://groundingpage.com/spec/';

    /**
     * Custom page doktype for Grounding Pages.
     */
    public const DOKTYPE = 11470;

    /**
     * Entity classes of the Entity Ontology V2 with their group in the backend select.
     * The English class name is stored. Updated with new versions of the Standard.
     */
    public const ENTITY_CLASSES = [
        'Organization' => 'actors',
        'Person' => 'actors',
        'Group or Role' => 'actors',
        'Product' => 'offerings',
        'Service' => 'offerings',
        'Tool or Platform' => 'offerings',
        'Feature' => 'offerings',
        'Segment' => 'knowledge',
        'Field of Knowledge' => 'knowledge',
        'Concept' => 'knowledge',
        'Publication' => 'evidence',
        'Dataset' => 'evidence',
        'Standard' => 'evidence',
        'Method' => 'evidence',
        'Place' => 'context',
        'Event' => 'context',
        'Metric' => 'context',
        'Project' => 'context',
    ];

    /**
     * Schema.org types selectable for the entity.
     */
    public const SCHEMA_TYPES = [
        'Organization',
        'Person',
        'Product',
        'Service',
        'SoftwareApplication',
        'DefinedTerm',
        'Event',
        'Place',
        'CreativeWork',
        'Article',
        'TechArticle',
        'Dataset',
        'HowTo',
    ];

    /**
     * Schema.org type per entity class, used when the schema type is "Automatic".
     */
    public const DEFAULT_SCHEMA_TYPES = [
        'Organization' => 'Organization',
        'Person' => 'Person',
        'Group or Role' => 'Organization',
        'Product' => 'Product',
        'Service' => 'Service',
        'Tool or Platform' => 'SoftwareApplication',
        'Feature' => 'DefinedTerm',
        'Segment' => 'DefinedTerm',
        'Field of Knowledge' => 'DefinedTerm',
        'Concept' => 'DefinedTerm',
        'Publication' => 'CreativeWork',
        'Dataset' => 'Dataset',
        'Standard' => 'TechArticle',
        'Method' => 'DefinedTerm',
        'Place' => 'Place',
        'Event' => 'Event',
        'Metric' => 'DefinedTerm',
        'Project' => 'Organization',
    ];
}
