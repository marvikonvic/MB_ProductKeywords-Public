# Changelog

All notable presentation and documented feature changes for the Product Keywords Generator are recorded here.

## 1.0.2

- Moved module settings to Stores → Configuration → Extensions → Product Keywords Generator.
- Added Excluded Attribute Sets with multiple selection support.
- Added configuration navigation links for Dashboard, Rules, Readiness Profiles, Jobs, Product Statuses, Logs and Audit Log.
- Reused the shared `mb_extensions` configuration tab and removed the duplicate Extensions tab.
- Corrected Admin grid registration scope so core grid data sources remain available.
- Updated bilingual documentation and staging verification details.

## 1.0.1

- Added the product `model` value immediately after the full product name in generated keywords.
- Added the model variant without spaces and retained case-insensitive de-duplication.
- Added searchable, multi-select Category and Attribute Set selectors to Rules.
- Added support for all category levels and existing `{category}` rule expansion.
