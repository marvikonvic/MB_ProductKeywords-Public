# Product Keywords Generator for Magento 2

![MB Product Keywords - Generate keywords for Magento 2 catalog search](docs/images/readme-banner-en.png)

![Version 1.0.2](https://img.shields.io/badge/version-1.0.2-blue)
![Magento 2.4.7-p3 tested](https://img.shields.io/badge/Magento-2.4.7--p3%20tested-orange)
![PHP 8.1-8.4](https://img.shields.io/badge/PHP-8.1--8.4-777BB4)

[Srpski](README.sr.md) · **English**

This Magento 2 module automatically generates content for the existing global `keywords` product attribute to improve internal catalog search through OpenSearch.

It uses the product name, eligible filterable attribute values, Category rules, Attribute Set rules, and manually defined synonyms. It provides Preview, readiness checks, controlled bulk processing, a dashboard, operational logs, and audit logs.

Public product documentation and screenshots.

## Table of contents

- [1. Overview](#product-keywords-generator-for-magento-2)
- [2. What's new](#2-whats-new)
- [3. Key features, tech stack, prerequisites and compatibility](#3-key-features-tech-stack-prerequisites-and-compatibility)
  - [3.1 Why is the module useful for catalog teams?](#31-why-is-the-module-useful-for-catalog-teams)
  - [Key features](#key-features)
  - [Tech stack](#tech-stack)
  - [Prerequisites](#prerequisites)
  - [Compatibility](#compatibility)
- [7. Usage](#7-usage)
- [8. Configuration](#8-configuration)
- [9. Screenshots](#9-screenshots)
  - [Navigation](#navigation)
  - [General settings](#general-settings)
  - [Readiness settings](#readiness-settings)
  - [Processing and logging](#processing-and-logging)
  - [Attribute set rule](#attribute-set-rule)
  - [Keyword jobs](#keyword-jobs)
  - [Product statuses — overview](#product-statuses--overview)
  - [Product statuses — waiting for data](#product-statuses--waiting-for-data)
  - [Product statuses — skip reasons](#product-statuses--skip-reasons)
  - [Generation log](#generation-log)
  - [Product keywords](#product-keywords)
  - [Product keywords — continued view](#product-keywords--continued-view)
- [11. Documentation](#11-documentation)

## 2. What's new

Module version 1.0.2 adds attribute-set exclusions and moves the Admin configuration under Extensions.

## 3. Key features, tech stack, prerequisites and compatibility

### 3.1 Why is the module useful for catalog teams?

Catalog teams can improve internal search and see which products need more data before keywords are generated.

### Key features

- Generate keywords from the product name, `model` attribute and eligible filterable attribute values.
- Add the model without spaces and remove duplicate keywords.
- Category and attribute set rules with custom terms, priorities and `{category}` support.
- Search and multiple selection of categories, subcategories and attribute sets in rules.
- Exclude individual attributes and entire attribute sets from processing.
- Preview, generation modes and Force Regenerate, respecting manual protection and excluded attribute sets.
- Product readiness checks for description, image, status, visibility and required attribute values.
- Asynchronous jobs, batch processing, CLI and automatic queuing after product save.
- Dashboard, product statuses, job monitoring, operational logs and audit logs.
- Configurable catalog search indexing, logging detail and log retention.
- Navigation buttons under Stores → Configuration → Extensions → Product Keywords Generator with ACL access control.
- English Admin text and Serbian Latin translations.

### Tech stack

Magento Catalog and EAV attributes, Magento cron for background jobs, and OpenSearch catalog indexing.

### Prerequisites

| Component | Requirement |
|---|---|
| Magento | A Magento 2 installation with the standard Catalog, CatalogSearch, Backend, Config, Cron, EAV and UI modules. Tested on **2.4.7-p3**. |
| PHP | **8.1–8.4**, using a version compatible with the installed Magento release. Staging testing is confirmed on **8.3.33**. |
| PHP extensions | Standard Magento PHP extensions, including `mbstring` for keyword processing. |

| Target attribute | An existing product attribute with the code `keywords`. |
| Cron | Active Magento cron for asynchronous jobs and regular processing. |
| Catalog search | Configured Magento catalog search and indexing; the module generates keywords for OpenSearch-backed search. |
| Administration | An Admin account with the appropriate ACL permissions for module settings and features. |

Confirmed test environment for **v1.0.2**: **Magento 2.4.7-p3 / PHP 8.3.33**. The PHP range does not mean that every Magento and PHP version combination has been tested.

### Compatibility

Version 1.0.2 was tested on Magento **2.4.7-p3** with PHP **8.3.33** in staging. The documented PHP range is 8.1–8.4, subject to Magento's PHP requirements.

## 7. Usage

Use Preview to inspect the generated keywords and the reason for each readiness or skip status before starting a bulk job. See [examples and processing workflows](docs/product-guide.md#en-examples).

## 8. Configuration

Find the settings under **Stores → Configuration → Extensions → Product Keywords Generator**. See [category and attribute set rules](docs/product-guide.md#en-category-and-attribute-set-rules) for rule priorities and expression examples.

## 9. Screenshots

The module on the Stagento installation. Screenshots show the settings and data used on that installation.

### Navigation

![Navigation](docs/images/navigation.png)

### General settings

![General settings](docs/images/general.png)

### Readiness settings

![Readiness settings](docs/images/readiness.png)

### Processing and logging

![Processing and logging](docs/images/processing-logging.png)

### Attribute set rule

![Attribute set rule](docs/images/rules.png)

### Keyword jobs

![Keyword jobs](docs/images/keyword-jobs.png)

### Product statuses — overview

![Product statuses — overview](docs/images/product-statuses-1.png)

### Product statuses — waiting for data

![Product statuses — waiting for data](docs/images/product-statuses-2.png)

### Product statuses — skip reasons

![Product statuses — skip reasons](docs/images/product-statuses-3.png)

### Generation log

![Generation log](docs/images/product-logs.png)

### Product keywords

![Product keywords](docs/images/keywords-1.png)

### Product keywords — continued view

![Product keywords — continued view](docs/images/keywords-2.png)

## 11. Documentation

- [Product guide](docs/product-guide.md)
- [Version notes](docs/changelog.md)
- [Public changelog](CHANGELOG.md)
