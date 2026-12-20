# Grounding Page

**TYPO3 13.4 LTS and 14.3 LTS**

| Extension | TYPO3 | PHP |
|---|---|---|
| 14.x | 13.4, 14.3 | 8.2 or newer |

Adds the page type "Grounding Page" and the content element "Grounding Section" to TYPO3. With them, editors build fact pages about a company, product, person or other entity according to the [Grounding Page Standard 2.0](https://groundingpage.com/spec/). The page is rendered by your site package like any other page. The extension adds the structured content and the JSON-LD.

You don't need a new page: an existing About us, company or product page can become a Grounding Page and keep its URL and content. Standard 2.0 explicitly allows this.

## Requirements

- TYPO3 13.4 or 14.3 with `fluid_styled_content` and `rte_ckeditor`
- PHP 8.2 or newer
- Optional: `seo` for the robots meta tag

## Installation

Composer:

```bash
composer require id/grounding-page
```

Classic mode: upload the ZIP file of the [GitHub release](https://github.com/ingeniumdesign/grounding_page/releases) in the Extension Manager.

Then:

1. Include the TypoScript before your site package: the static template "Grounding Page", or the Site Set `id/grounding-page` as a dependency of your site package's set.
2. Analyze the database structure and flush all caches.
3. Editor groups: allow the page type "Grounding Page", the content element "Grounding Section", the table `tx_groundingpage_domain_model_entry` and the Grounding Page fields of `pages`, `tt_content` and the entries.

## Usage

1. Create a page of the type "Grounding Page". In the tab "Grounding Page" select the entity class and enter the fact review (reviewer and date). Schema.org type and status are optional.
2. Add Grounding Sections in column 0 and choose a section type:

| Section type | Content |
|---|---|
| 1 – Introduction | Heading (H1, name of the entity), lead sentence, optional notice |
| 2 – Core Facts | Label and value, e.g. Founded: 2012 |
| 3 – FAQ | Question and answer |
| 4 – Official Profiles and Identifiers | Link text and web address of profiles of this entity, e.g. Wikidata, LinkedIn |
| 5 – References | Link text and web address of sources about the entity |
| 6 – Closing | Disambiguation and trust signals, plus the fact review from the page properties |

Put the Introduction first and the Closing last. Other content elements can go in between. Each translation needs its own sections. The Grounding Section is only available on Grounding Pages.

### Existing About us page

1. Change the page type of the About us page to "Grounding Page". URL and content stay.
2. Enter the name of the entity (e.g. the company name) as page title, it is the name in the structured data. For the menu, use the field "Navigation Title" (e.g. "About us").
3. Fill in the tab "Grounding Page" and add the Introduction at the top and the Closing at the end. The existing content stays in between.

## Output

- Introduction, Core Facts, FAQ and Official Profiles each add a JSON-LD block. Introduction, Core Facts and Official Profiles describe the same entity via one `@id` (URL of the default language plus `#entity`), FAQ adds an `FAQPage`.
- The templates use plain HTML without a CSS framework. Style the classes (`grounding-section`, `lead-definition`, `data-grid`, `faq-item`, `grounding-meta`, `review-notice` and so on) in your site package, or override the templates.
- If your site package already renders an H1, set the header type of the Introduction to "Hidden".

## Custom templates

Set your own paths via TypoScript constants and copy only the files you change from `Resources/Private/Templates/ContentElements/` and `Resources/Private/Partials/ContentElements/`:

```typoscript
tt_content.grounding_section.view {
    templateRootPath = EXT:your_sitepackage/Resources/Private/Templates/GroundingSection/
    partialRootPath = EXT:your_sitepackage/Resources/Private/Partials/GroundingSection/
}
```

The page module preview is set via Page TSconfig:

```typoscript
mod.web_layout.tt_content.preview.grounding_section = EXT:your_sitepackage/Resources/Private/Templates/Preview/GroundingSection.html
```

The lead sentence uses the editor preset `grounding_page_minimal`. If your site package sets `RTE.config.tt_content.bodytext.preset`, add `RTE.config.tt_content.bodytext.types.grounding_section.preset = grounding_page_minimal`.

## Links

- [Grounding Page Standard](https://groundingpage.com/spec/)
- [Technical Implementation](https://groundingpage.com/spec/technical-implementation/)
- [Entity Ontology](https://groundingpage.com/spec/entity-ontology/)
- [Changelog](CHANGELOG.md)

## License

GPL-2.0-or-later, see [LICENSE](LICENSE).

The extension icon is based on the logo of the Grounding Page Standard and is used with permission.

## Contact

Sebastian Schmal, [INGENIUMDESIGN](https://www.ingeniumdesign.de/), info@ingeniumdesign.de

Issues and pull requests: [GitHub](https://github.com/ingeniumdesign/grounding_page/issues)
