# Product Keywords Generator version notes

[English README](../README.md)

## Changes in version 1.0.2

- Settings moved to **Stores → Configuration → Extensions → Product Keywords Generator**.
- Added **Excluded Attribute Sets** immediately after **Excluded Attribute Codes**, with multiple selection support.
- Products in selected sets are skipped during regular generation, **Force Regenerate**, and **Preview**. Existing keywords and manual protection are preserved.
- An empty selection excludes no attribute sets. Skips during generation are recorded in the log.
- Updated Serbian translations and documentation.

## Changes in version 1.0.1

- New keyword order: full product name → `model` attribute value → model without spaces → remaining terms and values in their existing order.
- The `model` attribute is included even when it is not filterable. Empty values are skipped and duplicates are removed.
- Example: `BEKO UGRADNI KOMBINOVANI FRIŽIDER BCNE 400 E40SN, BCNE 400 E40SN, BCNE400E40SN, BEKO, UGRADNI, KOMBINOVANI, FRIŽIDER, BCNE, 400, E40SN`.
- The Rules form displays the appropriate selector for **Rule Type**: **Category** lists all categories and subcategories across all trees; **Attribute Set** lists all product attribute sets.
- Both selectors support search and multiple selections. The category tree supports every subcategory level.
- **Apply to Child Categories** is displayed only for category rules.
- Existing category and attribute set rules, `{category}`, and diacritic handling remain unchanged.

For previously processed products in **Generate Only Once** mode, apply the new order using **Force Regenerate**. Existing readiness checks and manual product protection still apply.
