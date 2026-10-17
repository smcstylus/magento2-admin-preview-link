# SMCstylus Admin Preview Link (Magento 2)

Adds a 'Preview Page' link next to the Save button on product edit and a Preview column in the Magento product grid. Fully integrated with SMCstylus MainCore.

## What it does

- **Product edit page:** a `Preview Page` button next to Save opens the product on the
  storefront, in the store view picked in the page's Scope switcher.
- **Product grid:** a `Preview` column follows the grid's Store View switcher.
- Only real storefront pages are linked: the product's own URL rewrite, `___store=<code>`
  when two store views share a base URL. A product the storefront would answer 404 for
  (not in the website, disabled, Not Visible Individually with no shown parent) gets the
  reason instead.
- A Not Visible Individually variant opens on its parent product (configurable, grouped,
  bundle); for a configurable, its options are preselected through `#<attribute_id>=<option_id>`.
- With All Store Views, the default store view is used, or the first other one that shows
  the product.
- Admin texts in English, Romanian, French, German and Italian.

## Requirements

- Magento 2.4.5 – 2.4.6-p15
- PHP 8.1 – 8.3
- SMCstylus_MainCore>=1.7.0

## Admin

- **SMCstylus Tools → Admin Preview Link**

Every module also ships the standard **Help** and **About** pages under the same menu.

## Install

```bash
bin/magento module:enable SMCstylus_AdminPreviewLink
bin/magento setup:upgrade
bin/magento cache:flush
```

## Links

- [Repository](https://github.com/smcstylus/magento2-admin-preview-link)
- [Documentation](https://smcstylus.com/docs/magento/modules/admin-preview-link)
- [Changelog](https://smcstylus.com/changelog/magento/modules/admin-preview-link)

## License

MIT
