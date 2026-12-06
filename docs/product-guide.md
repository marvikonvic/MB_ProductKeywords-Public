# Product Keywords Generator guide

[English README](../README.md)

- [Excluded attribute sets](#en-excluded-attribute-sets)
- [Existing target attribute](#en-existing-target-attribute)
- [Keyword sources](#en-keyword-sources)
- [Examples](#en-examples)
- [Product attributes](#en-product-attributes)
- [Attribute exclusion list](#en-attribute-exclusion-list)
- [Category and Attribute Set rules](#en-category-and-attribute-set-rules)
- [Suggestions without artificial intelligence](#en-suggestions-without-artificial-intelligence)
- [Readiness checks and statuses](#en-readiness-checks-and-statuses)
- [Products without eligible attributes](#en-products-without-eligible-attributes)
- [Readiness mode per Attribute Set](#en-readiness-mode-per-attribute-set)
- [Skipping and generation modes](#en-skipping-and-generation-modes)
- [Product processing record](#en-product-processing-record)
- [Dashboard](#en-dashboard)
- [Preview](#en-preview)
- [Jobs and bulk processing](#en-jobs-and-bulk-processing)
- [Operational and audit logs](#en-operational-and-audit-logs)
- [OpenSearch indexing](#en-opensearch-indexing)
- [Languages and scope](#en-languages-and-scope)
- [ACL and access](#en-acl-and-access)
- [Admin pages](#en-admin-pages)
- [Technical principles](#en-technical-principles)
- [Acceptance criteria](#en-acceptance-criteria)

<a id="en-excluded-attribute-sets"></a>

## Excluded attribute sets

In module configuration, **Excluded Attribute Sets** follows **Excluded Attribute Codes** and supports selecting multiple product attribute sets. Products in these sets are skipped during generation, including **Force Regenerate** and **Preview**. Existing keywords and manual protection state are preserved. An empty selection excludes no sets. The exclusion also applies to queued jobs when each product is processed.

<a id="en-existing-target-attribute"></a>

## Existing target attribute

Attribute code: `keywords`

<a id="en-keyword-sources"></a>

## Keyword sources

The final order is:

```text
Full product name
→ model attribute value
→ model without spaces
→ individual name terms
→ normalized variants
→ eligible Filterable (with results) attribute values
→ Attribute Set custom values
→ Category custom values
→ manually defined synonyms
```

The generator:

- Removes duplicates regardless of letter case
- Removes empty elements and repeated commas
- Preserves useful terms such as `32"`, `100Hz`, `4ms`, and model codes
- Adds useful variants such as `32`, `100 Hz`, `4 ms`, or a joined model code
- Respects the attribute length limit
- Uses stable ordering based on rule priority

<a id="en-examples"></a>

## Examples

Product name:

```text
Hisense TELEVIZOR 50A6Q 50" LED 4K SMART TV
```

Base result:

```text
Hisense TELEVIZOR 50A6Q 50" LED 4K SMART TV, Hisense, TELEVIZOR, 50A6Q, 50", 50, LED, 4K, 4 K, SMART, TV
```

Product name:

```text
BEKO APARAT ZA KAFU CEP 5464 DX
```

Filterable values:

```text
Type: Espresso coffee machines
System: Fully automatic
Appliance type: Built-in
```

Result:

```text
BEKO APARAT ZA KAFU CEP 5464 DX, BEKO, APARAT ZA KAFU, CEP 5464 DX, CEP5464DX, Espresso coffee machines, Fully automatic, Built-in
```

Only the attribute value is added. Labels such as `Type`, `System`, and `Appliance type` are not added to `keywords`.

<a id="en-product-attributes"></a>

## Product attributes

The module uses only values from attributes configured as:

```text
Use in Layered Navigation = Filterable (with results)
is_filterable = 1
```

It does not use:

- `Filterable (no results)`, which is `is_filterable = 2`;
- attributes with `is_filterable = 0`;
- Description or Short Description as keyword sources;
- Text Field attributes that do not meet the eligible filterable condition;
- attributes included in the exclusion list.

For Multiselect attributes, every selected option is added as a separate value. Empty values are skipped.

<a id="en-attribute-exclusion-list"></a>

## Attribute exclusion list

Admin configuration provides an editable `Excluded Attribute Codes` list.

Default values:

```text
boja_all
energetski_razred_all
```

Their values are never added, even if the attributes are `Filterable (with results)`.

Example:

```text
Type: Refrigerators with freezer
Appliance type: Built-in
Color: White                  [boja_all]
Energy class: E               [energetski_razred_all]
```

Added values:

```text
Refrigerators with freezer, Built-in
```

Administrators can add or remove attribute codes. Empty or unknown codes are ignored with a warning. Preview and logs show which values were excluded and why.

<a id="en-category-and-attribute-set-rules"></a>

## Category and Attribute Set rules

Rules are managed on a dedicated Admin page. Each rule contains:

- name;
- Active/Inactive status;
- Category or Attribute Set type;
- one or more categories or Attribute Sets;
- custom keyword values;
- priority;
- application mode, with Append as the default;
- `Apply to Child Categories` for Category rules.

When multiple active rules match, all are applied by priority and duplicate values are removed.

Attribute Set rules provide broad product-type terms. Category rules provide more specific commercial terms.

<a id="en-suggestions-without-artificial-intelligence"></a>

## Suggestions without artificial intelligence

The module can suggest:

- filterable attributes not yet used;
- common values per Attribute Set;
- joined and separated model variants;
- values already present in the product name;
- synonyms that an administrator can define and approve manually.

A suggestion does not modify a product until approved, except for deterministic values already permitted by configuration.

<a id="en-readiness-checks-and-statuses"></a>

## Readiness checks and statuses

Supported product statuses:

- `Waiting for Product Data` — required product data is missing;
- `Waiting for Product Attributes` — expected attribute values are missing;
- `Pending` — the product is ready and waiting for processing;
- `Generated` — the module generated `keywords` successfully;
- `Skipped` — the product was skipped according to configuration;
- `Manually Protected` — automatic changes are prohibited;
- `Error` — processing failed.

Ready-product transition:

```text
Waiting for Product Data / Waiting for Product Attributes
→ Pending
→ Generated
```

Readiness requirements are configurable:

- Require Description;
- Require Base Image;
- Require Filterable Attribute Value;
- required attribute codes per Attribute Set;
- check Enabled products only;
- check products visible in Catalog/Search only.

If the description, base image, or required attribute values are missing, the product remains in the corresponding Waiting status. The dashboard shows the exact reason and missing data.

<a id="en-products-without-eligible-attributes"></a>

## Products without eligible attributes

Two cases must be handled separately.

### The Attribute Set has eligible attributes, but the product has no values

The product receives:

```text
Waiting for Product Attributes
```

### The Attribute Set has no eligible filterable attributes

The product must not wait forever. The generator uses its name, normalized variants, Attribute Set rules, Category rules, and manual synonyms:

```text
Pending → Generated
```

The log records:

```text
Generated without product attribute values — no eligible filterable attributes exist in the Attribute Set.
```

Products that only have Text Field attributes follow the same behavior: those values are not used, and processing continues with other available sources.

<a id="en-readiness-mode-per-attribute-set"></a>

## Readiness mode per Attribute Set

Each Attribute Set supports one mode:

1. `Require Filterable Attributes` — all configured required values must be populated.
2. `Use Filterable Attributes When Available` — eligible values are used when present, but missing values do not block processing. This is the default.
3. `No Product Attributes Required` — processing does not require product attribute values.

For sets such as refrigerators, televisions, and coffee machines, an administrator can enable strict mode and select required attribute codes.

<a id="en-skipping-and-generation-modes"></a>

## Skipping and generation modes

The module keeps its own record of whether it previously processed a product. It does not rely only on whether `keywords` has a value.

Modes:

1. `Generate Only Once` — a previously generated product is `Skipped`. This is the default.
2. `Generate Only When Keywords Is Empty` — any product with an existing value is skipped.
3. `Regenerate When Source Data Changes` — processing repeats when relevant sources change.
4. `Always Regenerate` — used only for an explicit `Force Regenerate` action.

Skip reasons:

- already generated by module;
- keywords field is not empty;
- manually protected;
- generated value is unchanged.

Rule, exclusion-list, or attribute changes affect new processing and `Force Regenerate`. Previously processed products remain `Skipped` in `Generate Only Once` mode.

<a id="en-product-processing-record"></a>

## Product processing record

For each product, the module stores at least:

- product ID and store ID for traceability;
- status;
- last processing date;
- hash of relevant input data;
- result hash;
- last job ID;
- waiting or skip reason;
- last error.

Data is stored in module-owned tables created through Magento declarative schema.

<a id="en-dashboard"></a>

## Dashboard

The dashboard displays:

- total products;
- Waiting for Product Data;
- Waiting for Product Attributes;
- Pending;
- Generated with Attribute Values;
- Generated without Eligible Attributes;
- Skipped;
- Manually Protected;
- Errors;
- active Category and Attribute Set rule counts;
- latest job date, duration, and status;
- recent warnings and errors.

Clicking a Waiting status opens products with these columns:

```text
SKU | Product | Missing Description | Missing Image | Missing Attributes | Updated At
```

Dashboard actions:

- Generate Missing Keywords;
- Regenerate Selected Products;
- Regenerate All;
- Force Regenerate;
- Preview;
- Refresh Statistics;
- Reindex Catalog Search.

<a id="en-preview"></a>

## Preview

Preview does not modify the product and uses the same service logic as real generation. It displays:

```text
Product Name
Generated from Name
Included Filterable Attribute Values
Excluded Attribute Values and Reasons
Attribute Set Additions
Category Additions
Manual Synonyms
Missing Required Data
Matched Rules
Final Keywords
Warnings
```

<a id="en-jobs-and-bulk-processing"></a>

## Jobs and bulk processing

Bulk processing does not run in a single Admin HTTP request. It creates a job and processes products in controlled batches through Magento cron or a message queue.

A job contains:

- source: Admin, CLI, cron, or automatic processing;
- operation type and initiating administrator;
- start and finish time;
- Pending, Running, Completed, Completed with Errors, or Failed status;
- found, processed, changed, unchanged, skipped, waiting, and failed product counts.

CLI supports initial processing, missing-value processing, and explicit full regeneration.

<a id="en-operational-and-audit-logs"></a>

## Operational and audit logs

The operational log records what the generator did to products. The audit log records who created, changed, enabled, disabled, or deleted a rule, changed configuration, or started an operation.

A detailed entry can include:

- SKU and product ID;
- previous and new values;
- included and excluded attribute values;
- applied rules;
- result and waiting or skip reason;
- error and processing time.

Log settings:

- detailed logging;
- 30, 60, or 90-day retention;
- automatic cleanup;
- maximum detailed entry count;
- logging unchanged products;
- CSV export;
- manual deletion with ACL and confirmation.

<a id="en-opensearch-indexing"></a>

## OpenSearch indexing

After changing `keywords`, the module uses Magento's standard `catalogsearch_fulltext` indexing mechanism.

A bulk job does not run a full reindex after every product. Reindexing runs once after batch processing or changes are left to the indexer in schedule mode.

`Search Weight = 2` is not Magento's highest search weight. Before production, compare it with the weights of `name`, `sku`, `description`, and `short_description`, and test relevance using real search queries.

<a id="en-languages-and-scope"></a>

## Languages and scope

All module source strings are in English. Serbian Latin translations are provided through:

```text
i18n/sr_Latn_RS.csv
```

Serbian text is not hardcoded in PHP, XML, JavaScript, or PHTML files.

Because `keywords` is global, a product cannot have a separate value per Store View. A shared value may contain both Serbian and English terms.

The default product-name source is the `Default Values` scope. A future option may include names from selected Store Views in the shared global value.

<a id="en-acl-and-access"></a>

## ACL and access

```text
Keywords Generator
├── Dashboard
├── Rules
│   ├── View
│   ├── Save
│   └── Delete
├── Generate Keywords
├── Force Regenerate
├── Logs
│   ├── View
│   ├── Export
│   └── Delete
├── Reindex Search
└── Configuration
```

Initially, only an Admin role with `All / Full Access` can use the module. Other roles receive no automatic access, but individual resources can later be assigned through Magento Role Resources.

All data-changing Admin operations use POST, a Magento form key, ACL validation, and confirmation for risky bulk actions.

<a id="en-admin-pages"></a>

## Admin pages

- Dashboard;
- Rules;
- Jobs;
- Logs;
- Configuration.

<a id="en-technical-principles"></a>

## Technical principles

- Magento dependency injection without direct ObjectManager use;
- service contracts for business logic;
- repositories and ResourceModels for data access;
- `db_schema.xml` for module tables;
- separate generator, normalizer, attribute eligibility, readiness, rule matcher, job processor, and logger services;
- identical logic for Preview, automatic processing, and bulk processing;
- idempotent processing and protection against concurrent processing;
- transactions and locking where required;
- PHP strict types and Magento coding standards;
- no Magento core modifications.

<a id="en-acceptance-criteria"></a>

## Acceptance criteria

- Generates expected `keywords` from the product name and eligible sources.
- Uses only `Filterable (with results)` attribute values.
- Never uses `boja_all`, `energetski_razred_all`, or other excluded codes.
- Adds attribute values without attribute labels.
- Assigns an accurate Waiting status when required product data is missing.
- Does not leave products without eligible attributes waiting indefinitely.
- Applies Category and Attribute Set rules by priority.
- Does not store duplicates or empty elements.
- Generate Only Once skips previously processed products.
- Preview makes no data changes.
- Dashboard, jobs, and logs provide an accurate processing trail.
- Access is initially limited to Full Access Admin.
- Admin UI works in English and Serbian Latin.
- OpenSearch receives changes through Magento indexing.
- Manual values are not overwritten without an explicit mode or Force Regenerate action.
