<?php

declare(strict_types=1);

/*
 * (c) 2026 Sebastian Schmal - INGENIUMDESIGN <info@ingeniumdesign.de>
 *
 * This file is part of the TYPO3 extension "grounding_page".
 */

namespace ID\GroundingPage\ViewHelpers;

use TYPO3Fluid\Fluid\Core\ViewHelper\AbstractViewHelper;

/**
 * Renders a JSON-LD script block with FAQPage schema for FAQ section entries.
 *
 * Each entry is rendered as a Question with an acceptedAnswer (Answer).
 * The entry_key field is used as the question name, entry_value as the answer text.
 *
 * Usage:
 *   <gp:faqJsonLd entries="{entries}" />
 *
 * Output example:
 *   {
 *     "@context": "https://schema.org",
 *     "@type": "FAQPage",
 *     "mainEntity": [
 *       {
 *         "@type": "Question",
 *         "name": "What is INGENIUMDESIGN?",
 *         "acceptedAnswer": {
 *           "@type": "Answer",
 *           "text": "INGENIUMDESIGN is a full-service internet agency..."
 *         }
 *       }
 *     ]
 *   }
 */
class FaqJsonLdViewHelper extends AbstractViewHelper
{
    /**
     * @var bool
     */
    protected $escapeOutput = false;

    public function initializeArguments(): void
    {
        $this->registerArgument('entries', 'array', 'Array of FAQ entry records (question/answer pairs)', true);
    }

    public function render(): string
    {
        $entries = $this->arguments['entries'];

        if (empty($entries)) {
            return '';
        }

        $questions = [];
        foreach ($entries as $entry) {
            // DatabaseQueryProcessor wraps each record in a 'data' sub-array
            $record = $entry['data'] ?? $entry;

            $question = $record['entry_key'] ?? '';
            $answer = $record['entry_value'] ?? '';

            if ($question === '' || $answer === '') {
                continue;
            }

            $questions[] = [
                '@type' => 'Question',
                'name' => $question,
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => $answer,
                ],
            ];
        }

        if (empty($questions)) {
            return '';
        }

        $jsonLd = [
            '@context' => 'https://schema.org',
            '@type' => 'FAQPage',
            'mainEntity' => $questions,
        ];

        $json = json_encode($jsonLd, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG);

        return '<script type="application/ld+json">' . "\n" . $json . "\n" . '</script>';
    }
}
