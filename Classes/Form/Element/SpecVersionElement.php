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

/**
 * Renders the Grounding Page Standard specification version as a read-only display in the backend.
 */
class SpecVersionElement extends AbstractFormElement
{
    public function render(): array
    {
        $result = $this->initializeResultArray();
        $version = GroundingPage::SPEC_VERSION;

        // Backend badge, readable in light and dark mode
        $result['html'] = '<div class="formengine-field-item t3js-formengine-field-item">'
            . '<div class="form-control-wrap">'
            . '<span class="badge text-bg-primary">'
            . htmlspecialchars('Grounding Page Standard v' . $version)
            . '</span>'
            . '</div>'
            . '</div>';
        $result['html'] = $this->wrapWithFieldsetAndLegend($result['html']);

        return $result;
    }
}
