# Changelog

## [Unreleased]

### Changed

- Translated Romanian changelog text into English.

## [1.4.6] - 2026-12-09

### Changed

- Author identity and contact details (name Mihai-Călin SIMION, smcstylus@gmail.com, www.smcstylus.com); single author.

## [1.4.5] - 2026-10-19

### Changed

- Requires SMCstylus Main Core 1.8.4 or later: before 1.7.5 Main Core writes no module log in production mode, errors included, and before 1.8.3 the About page links documentation and support to a site that does not exist yet.

## [1.4.4] - 2026-10-19

### Changed

- PHP support is stated as 8.1 – 8.2, the versions Magento 2.4.6 supports; it said 8.3, which needs Magento 2.4.7 or later.

## [1.4.3] - 2026-10-19

### Changed

- The documentation and support links in `composer.json`, the README and the module catalogue point at the GitHub repository: its README and its issues.

## [1.4.2] - 2026-10-19

### Changed

- File headers give the author with email, website and the module's GitHub repository, in one format; the per-file `@version` tags, which no longer matched the module version, and the repeated feature lists are gone.
- The changelog, issues and home page links in `composer.json`, the README and the module catalogue point at the GitHub repository.

## [1.4.1] - 2026-10-19

### Fixed

- `composer.json` requires SMCstylus Main Core 1.7.0 or later, the version that provides the shared Help page this module uses (it asked for 1.6.0).

All notable changes to this module are documented in this file.

The format follows [Keep a Changelog](https://keepachangelog.com/en/1.1.0/).

> Draft generated from the module Git history; entries are commit messages,
> not user-facing release notes. Review before publication.

## [1.4.0] - 2026-10-17

### Added

- A Not Visible Individually variant previews on its parent (configurable, grouped, bundle)
  when the storefront shows that parent; for a configurable the address ends in
  `#<attribute_id>=<option_id>` so the variant's options are preselected. The grid labels
  such a link `Preview (parent)`
- Translations: en, ro, fr, de, it (`xx.csv` and `xx_XX.csv`) for every admin text,
  including the Help and About pages

### Fixed

- Links only for products the storefront shows: not in the store's website, disabled or
  Not Visible Individually now get the reason (grey in the grid, an alert on the button)
  instead of a `/catalog/product/view/id/<id>` link that answered 404
- The grid column follows the grid's Store View switcher (`filters[store_id]`); it used to
  ignore it and always preview the default store view
- The product page button reads the store view from the edit URL path (`/store/<id>/`);
  it used to look for a query parameter that is never there
- All Store Views: the default store view first, then the first other view that shows the product

### Changed

- The preview endpoint uses the `Magento_Catalog::products` ACL resource instead of About
- JS config injected only on the product edit page, no longer on every admin page; no
  console logging (it printed the endpoint URL with its secret key)
- Help and About pages describe the current behaviour
- Removed dead code: the no-op XML check in `registration.php`, unused logger and dependencies
- Correct tested Magento version (2.4.6-p15), magento2-* repository naming, README

## [1.2.0] - 2026-09-16

### Changed

- Preview the store view you actually picked

## [1.1.1] - 2026-09-16

### Changed

- Unify admin page titles

## [1.1.0] - 2026-09-16

### Changed

- Add shared Help page

## [1.0.3] - 2026-09-16

### Added

- About page on the shared SMCstylus layout

## [1.0.2] - 2026-09-16

### Changed

- Point the repository link at its own GitHub repo

## [1.0.1] - 2026-09-16

### Changed

- Relicense under MIT

## [1.0.0] - 2026-09-15

### Added

- Initial import of SMCstylus_AdminPreviewLink

