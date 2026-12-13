# Changelog

All notable changes to the InPost von Halsky module will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.0.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [1.1.0] - 2026-12-13

### Added
- PrestaShop 9 support (9.0 – 9.2, tested on 9.2.1 with PHP 8.5). The same package keeps working on PrestaShop 8.x.

### Fixed
- Admin pages (Status, Background jobs, Offers, Orders, Category and Attribute mapping, bulk listing) failed on PrestaShop 9 with "You cannot use the render method if the Twig Bundle is not available", and CSRF-protected forms could not be validated: Symfony 6 no longer exposes private services through the global container. Controllers now get a dedicated service locator on Symfony 6 (`AbstractInpostAdminController`).
- Orders grid crashed on PrestaShop 9: `Tools::displayPrice()` was removed there. Order totals are now formatted with the back-office locale.
- Bulk actions (offer list close / reopen / delete, bulk listing from the product grid, bulk price and attribute edit, combination offers, attribute value mapping) returned "400 Bad Request" on PrestaShop 9 because Symfony 6 rejects array parameters read with `get()`.
- PHP 8.4 deprecation notices for implicitly nullable parameters in the category mapping service.

### Changed
- `ps_versions_compliancy` max raised to 9.99.99; the status panel treats PHP 8.1 – 8.5 as tested.
- Console commands declare their names with `#[AsCommand]` (Symfony 6.1+ deprecates `$defaultName`; the property stays for PrestaShop 8).

## [1.0.1] - 2026-12-11

### Changed
- User guide (`docs/quick-start.md`, `docs/quick-start.en.md`) restructured for onboarding: a 10-step quick start with "who does it" (you / IT) and a success checkpoint after every step, the detailed documentation in setup order, advanced features in a separate part, and a glossary.
- User guide: new Merchant Portal section with the Redirect URI, the five OAuth2 scopes the module requests and how to handle the Client Secret.
- User guide: production API addresses are set before connecting with OAuth2; prerequisites now list the account, server, product and ShipX requirements.
- User guide: first category download (a console command or a temporary schedule change), a ready-made cron request for the hosting, Redirect URI pitfalls and how to contact support.

### Fixed
- User guide: category sync is described as "once a day" (job schedules count from the previous run, not a fixed hour), and the PrestaShop CronJobs module is described correctly (it needs its own trigger and the module's task must be enabled there).

## [1.0.0] - 2026-11-09

First public release.

### Features
- OAuth2 connection to the InPost von Halsky API with automatic token refresh, integration status page and downloadable diagnostic report.
- Category mapping of shop categories to InPost leaf categories, with a mapping assistant that suggests categories by name, path and product names.
- Attribute value sources: every InPost category attribute takes its value from a PrestaShop feature, an attribute group (combinations) or a product field. Dictionary values are matched by name or by hand.
- Offers:
  - single offer form and bulk listing from the product grid;
  - one offer per combination;
  - category change of existing offers;
  - bulk close, reopen and delete;
  - delivery days from a product feature or a default.
- Bulk attribute edit of many offers at once, with a preview.
- Dedicated InPost prices: from a customer group with a percentage change and rounding, or a manual price per offer or in bulk. Prices in the shop never change.
- Offer attachments: user manuals, energy labels, certificates and safety information.
- Productization: offer data filled in from the InPost catalogue by EAN.
- Automatic synchronisation of product, stock, combination, feature and image changes. Offer statuses and asynchronous commands are followed until done.
- Orders:
  - event-driven creation of PrestaShop orders plus incremental import;
  - InPost prices and delivery cost, invoice details and the InPost payment method;
  - optional suppression of customer e-mails.
- ShipX integration: shipments for InPost orders in the InPost ShipX module.
- One cron dispatcher (`inpost:cron:run`) or the PrestaShop CronJobs module; background jobs panel with live progress.

### Requirements
- PrestaShop 8.0 – 8.x, PHP 8.1+.
- InPost von Halsky API SDK `inpostapi/inpost-vonhalsky-api-sdk-php` ^2.0.
