# Changelog

All notable changes to this extension are documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/).

## [14.4.2] - 2026-12-23

### Changed

- Content element "Grounding Section" and its entries use the logo of the Grounding Page Standard as icon (white on blue)

## [14.4.1] - 2026-12-20

### Added

- Tab "Grounding Page": button next to the standard version that opens the official specification (German backend: German version)

### Changed

- Extension and page tree icon based on the logo of the Grounding Page Standard (used with permission). Light background, so it is visible in light and dark mode
- README and extension description: an existing About us, company or product page can become a Grounding Page

## [14.4.0] - 2026-12-20

First public release.

**After the update:** flush all caches and update the reference index (v13: System → DB Check → Manage Reference Index, v14: System → Maintenance → Check and Update Reference Index). Save each Grounding Page in the default language once, so translations get its entity class and Schema.org type. Pages with the status "Draft" need another status. Site package: add CSS for the classes below if the sections should keep a box or badge look, and compare overridden templates with the new versions.

### Breaking

- **Templates without CSS framework:** the frontend templates use plain HTML and only the extension's own classes. Removed Bootstrap classes: `alert`, `card`, `badge`, `lead`, `text-dark`, `text-muted`, grid and spacing classes. Classes for styling: `grounding-section`, `grounding-section-{type}`, `lead-definition`, `grounding-human-notice`, `grounding-meta`, `grounding-status`, `grounding-status-active`, `grounding-status-deprecated`, `data-grid`, `faq-list`, `faq-item`, `faq-answer`, `grounding-disambiguation`, `grounding-trust-signals`, `grounding-footer`, `review-notice`
- The human notice no longer has `role="alert"` (screen readers announced it like an error message)
- Extension Configuration (`ext_conf_template.txt`) removed: entity classes, Schema.org types and the type per entity class are fixed in the code (`Classes/Constants/GroundingPage.php`) and updated with new versions of the Standard. Saved settings are ignored
- Status "Draft" removed (not defined by the Standard). Site package overrides of `Section/Intro.html`: drop the `draft` case and wrap the status row in `<f:if condition="{pageRecord.tx_grounding_status}">`

### Added

- `LICENSE` file (GPL-2.0-or-later)
- Composer: keywords and support links (issues, source)

### Changed

- Placeholders of lead sentence, disambiguation, trust signals and entries use generic examples ("Example Ltd" / "Muster GmbH") instead of real company names
- Backend field descriptions rewritten in short, plain language for editors (no technical terms)
- Entity class select shows translated names with a short hint, grouped like the Entity Ontology V2 (Actors, Offerings & Systems, Segments & Knowledge, Evidence, Context). Stored values are unchanged
- Entity class and Schema.org type are the same in all languages: maintained in the default language, translations show them read-only (`l10n_mode = exclude`, `l10n_display = defaultAsReadonly`). New translations get the values of the default language
- Schema.org type select shows a short hint per type
- Type per entity class: Feature, Method → `DefinedTerm`, Standard → `TechArticle`, Project → `Organization`
- Status: new option "No status" (no status on the page, no `creativeWorkStatus`). The status is only shown when set. "Active Definition" is shown as "Active" (DE "Aktiv"), the JSON-LD value stays "Active Definition"
- Entries of a Grounding Section have their own field names, help texts and examples per section type (core facts: Label / Value, FAQ: Question / Answer, profiles and references: Link text / Web address). The section type is the record type of the entries (`content_element:tx_grounding_section_type`, like `sys_file_reference`). Side effect: the reference index counts the entries, so deleting a section with entries shows "There are N reference(s) to this record!"
- Section types and headings "Official Profiles" → "Official Profiles and Identifiers" (DE "Offizielle Profile und Kennungen"), "Further Reading" → "References" (DE "Quellen"), like the reference pages of the Standard
- Help texts: reviewer type (for an organization, note internally who checked the facts), status, section type
- Requires PHP 8.2 and `rte_ckeditor` (the text editor preset of the Grounding Section is based on it), declared in `composer.json` and `ext_emconf.php`

### Removed

- Placeholder of the human notice
- Composer `replace` entry `typo3-ter/grounding-page`
- TCA option `localizeChildrenAtParentLocalization` of the entries (without effect since TYPO3 v9)

### Fixed

- Text editor of the Grounding Section: headings, quotes, tables and horizontal lines are removed as intended. The preset used package names instead of CKEditor plugin names, so nothing was removed. Text saved earlier keeps its markup until it is edited
- Link browser of the Grounding Section text fields: no example CSS classes ("Label for globalCss1", `customUrlCssClass`) and no preset target `_blank` anymore. The preset imported the example file `LinkBrowser.yaml` of the core
- Page module preview: hidden entries are marked "(hidden)" in TYPO3 v14 as well
- Official profiles: the own domain is excluded from `sameAs` regardless of upper and lower case (before only with identical spelling of the host)
- TYPO3 v14 shows the title "Grounding Page" in the Extension Manager (title from the `composer.json` description)

## [14.3.0] - 2026-12-20

**Before the update:** note lead sentence, human notice, disambiguation and trust signals of each Grounding Page (and each translation), the page properties no longer show them after the update. **After the update:** analyze the database structure (only add fields, do not remove unused fields yet), enter the texts in the Grounding Sections "Introduction" and "Closing", flush all caches and grant editors access to the new content element fields.

### Breaking

- **TYPO3 v12 is no longer supported.** Requires TYPO3 v13.4 or v14.3
- **Fields moved into the content element:** lead sentence (required field "Lead Sentence" of the Introduction, also the JSON-LD `description`), human notice (Introduction, shown when filled, the switch "Show Human Notice" is removed), disambiguation and trust signals (Closing). Removed page fields: `tx_grounding_lead_sentence`, `tx_grounding_human_notice_enabled`, `tx_grounding_human_notice_text`, `tx_grounding_disambiguation_text`, `tx_grounding_trust_signals_text`
- Templates: `Section/Intro.html` and `Section/Closing.html` read the texts from `{data}`, `<gp:jsonLd>` has the new argument `description`. Overrides in site packages must be adjusted

### Added

- **Page module preview** of the Grounding Section (type, texts and entries) via Page TSconfig `mod.web_layout.tt_content.preview.grounding_section`
- **Numbered section types** (1 – Introduction … 6 – Closing) and a help text with the recommended order

### Changed

- New content element wizard: the entry comes from the TCA item (core default since v13), the Page TSconfig block `mod.wizards.newContentElement` is removed

## [14.2.0] - 2026-12-19

**After the update:** run "Analyze Database Structure" and flush all caches. Existing Grounding Pages need the new required fields (reviewer and review date), a Grounding Section "Introduction" as first and a Grounding Section "Closing" as last element. If your site package overrides `GroundingSection.html` or `Section/*.html`, compare your copies with the new versions.

### Breaking

- **The page is rendered by the site package.** The extension no longer replaces the page template, so header, navigation and footer of the site stay. Removed: page templates, layouts and partials (`GroundingPage/Default.html`, `GroundingContent.html`, `Pages/*.html`), the constants `plugin.tx_grounding_page.view.*` and `tt_content.grounding_section.view.layoutRootPath`
- **H1, lead, info box and JSON-LD of the page properties** come from the new Grounding Section "Introduction". The H1 is the core header of this element (type "Default" renders H1)
- **Disambiguation, trust signals, fact review and standard version** come from the new Grounding Section "Closing"
- **Title tag:** no suffix " – Grounding Page" anymore, the site package or the TYPO3 default sets the title
- **Content element frame:** Grounding Sections use the content element layout `Default` of fluid_styled_content or the site package. The own layout `Layouts/ContentElements/GroundingPage.html` and the frame-free `Layouts/ContentElements/Default.html` are removed

### Added

- **TYPO3 v14 LTS** support. After an upgrade to v14, run "Analyze Database Structure" first
- **Grounding Page Standard v2.0** support
- **Fact review**: new page fields for reviewer, reviewer type and review date. Reviewer and date are required, shown in the Grounding Section "Closing" and in the JSON-LD (`reviewedBy`, `lastReviewed`)
- **Section types "Official Profiles"** (with `sameAs` JSON-LD) **and "Further Reading"** for the Grounding Section content element
- **Schema Type "Automatic"**: Schema.org type is derived from the entity class
- Works with site packages based on **PAGEVIEW** (TYPO3 v13+) and with any backend layout

### Changed

- **JSON-LD:** page properties are now a `@graph` with a `WebPage` node and the entity. Dates, language and status moved to `WebPage`
- Schema type `WebPage` removed from the list, the Standard requires a specific type. Pages that still have it use the type of the entity class
- **JSON-LD:** stable `@id` for the entity, also used by the Core Facts block
- Lead sentence is rendered before the human notice, with class `lead-definition`
- Disambiguation and Trust Signals headings have the page title as prefix
- Help text of the human notice: not recommended by the Standard
- Grounding Section: first tab is named "General"
- "Reviewed" in the info box shows the review date and is only displayed if reviewer and date are filled
- Closing: fact review and standard version are only displayed if reviewer and date are filled (Standard P-10)

### Fixed

- New entries in a Grounding Section that was copied to another language are saved in that language. Entries created there before this version must be created again
- List module no longer fails if the column "Standard-Version" is selected for pages
- Line breaks in facts and FAQ answers are displayed
- Grounding Section: own icon in page and list module, label of the tab "Access" (v12)
- Readable status badge "Draft"
- Entries that only exist in the translation of a Grounding Section are displayed. Entries added there earlier become visible after the update
- New Grounding Sections created next to a translated element are saved in that language (v12)
- JSON-LD: words in the lead sentence are no longer glued together at line breaks, list items and paragraphs
- Copied (v12–v14) or translated (v12/v13) content elements on Grounding Pages no longer get " (copy 1)" as header. Side effect of the same core setting: translated content elements on Grounding Pages no longer get the prefix "[Translate to …:]" in header and text. Elements copied or translated before keep their header, clear it manually

## [14.1.0] - 2026-03-10

### Added

- **Grounding Page Standard v1.5** support
- **FAQ section type**: Content element now supports both Core Facts and FAQ entries
  - Section type selector (Facts / FAQ) with form reload on change
  - FAQ frontend rendering with `<h3>` questions and `<p>` answers
  - FAQPage JSON-LD schema output (`@type: FAQPage` with `mainEntity` array of `Question`/`Answer`)
  - New `FaqJsonLdViewHelper` for FAQ-specific JSON-LD
- **H2 entity prefix**: Section headings use page title as prefix (e.g. "INGENIUMDESIGN: Core Facts")
- **Placeholder examples** on all text input fields:
  - Lead Sentence, Human Notice, Disambiguation (page properties)
  - Fact Key / Question, Fact Value / Answer (IRRE entries)
- Fluid template refactoring with partial-based dispatch (`Section/Facts.html`, `Section/Faq.html`)

### Changed

- Content element renamed from "Fact Grid" to **"Grounding Section"** (CType `grounding_section` unchanged for backward compatibility)
- IRRE labels generalized: "Add Fact" → "Add Entry", "Key" → "Key / Question", "Value" → "Value / Answer"

## [14.0.0] - 2026-03-01

### Added

- Custom page type "Grounding Page" (doktype 11470) with dedicated page tree icon
- "Grounding Page" tab in page properties (visible only for Grounding Page doktype)
- Page property fields:
  - Entity Class (select, 18 classes from Entity Ontology V2)
  - Schema Type (select, Schema.org @type with pre-selection from entity class mapping)
  - Lead Sentence (textarea, single-sentence definition)
  - Status (select: Active Definition / Draft / Deprecated)
  - Human Notice (toggle + textarea)
  - Disambiguation (textarea)
- Read-only Grounding Page Standard version display (v1.4) with dark mode support
- Content element "Fact Grid" with IRRE inline key/value records
  - Frontend rendering as semantic `<dl>/<dt>/<dd>` definition lists
  - Own JSON-LD output as `additionalProperty` (Schema.org PropertyValue)
  - Restricted to Grounding Page doktype via PageTSconfig
- JSON-LD output from page properties (@context, @type, name, description, url, inLanguage, dateModified)
  - Optional: dateCreated, creativeWorkStatus (mapped: active/draft/deprecated)
  - @type fallback to "WebPage" if not set
  - Language via SiteLanguageProcessor (BCP47 format, e.g. "de-DE")
- Dedicated Fluid page template with H1, lead definition, human notice, disambiguation, and standard content rendering
- Strict separation of Page and ContentElement Fluid directories (Layouts/Templates/Partials)
- Title tag via TYPO3 PageTitle system: `{pages.title} – Grounding Page`
- Extension configuration for entity classes, schema types, and default mapping (ext_conf_template.txt)
- Backend labels in English and German (XLF)
- SVG icons: Extension, PageTree, Content Element
- TYPO3 v12 LTS and v13 LTS compatibility:
  - PageDoktypeRegistry (not deprecated $GLOBALS['PAGES_TYPES'])
  - Configuration/Icons.php (file-based icon registration)
  - Configuration/page.tsconfig (auto-loading v12+v13)
  - Configuration/user.tsconfig (auto-loading v13, fallback for v12)
  - TypoScript conditions via traverse() syntax
  - Static template registration via TCA/Overrides/sys_template.php
- Composer and classic (non-Composer) installation support
- Site Set for TYPO3 v13 (experimental, static template recommended for now)
