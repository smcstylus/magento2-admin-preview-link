<div align="center">

<picture>
  <source media="(prefers-color-scheme: dark)" srcset="media/readme/logo-light.svg">
  <img src="media/readme/logo.svg" alt="SMCstylus" width="72">
</picture>

# Admin Preview Link

**Open any product on the storefront straight from the admin — in the right store view, on a page that really exists.**

[![Magento](https://img.shields.io/badge/Magento-2.4.5%20–%202.4.6--p15-EE672F?logo=magento&logoColor=white)](#requirements)
[![PHP](https://img.shields.io/badge/PHP-8.1%20–%208.2-777BB4?logo=php&logoColor=white)](#requirements)
[![License: MIT](https://img.shields.io/badge/License-MIT-2ea44f)](LICENSE)
[![Languages](https://img.shields.io/badge/i18n-en%20·%20ro%20·%20fr%20·%20de%20·%20it-0a7bbb)](#highlights)

[Highlights](#highlights) · [How the link is built](#how-the-link-is-built) · [Screenshots](#screenshots) · [Install](#install) · [Documentation](https://github.com/smcstylus/magento2-admin-preview-link#readme)

<br>

<a href="media/readme/product-grid.png"><img src="media/readme/product-grid.png" alt="Product grid with the Preview column" width="900"></a>

<sub>The product grid with its Preview column: a link for every product the storefront shows, the reason for the others.</sub>

</div>

---

## Why

Magento's admin has no direct way to see the product you are editing as a customer sees it.
Guessing the URL fails as soon as there are several store views, URL rewrites per store, or
variants that have no page of their own — and an open tab that answers 404 tells you nothing.

## Highlights

<table>
<tr>
<td width="33%" valign="top">

### 🔗 Two places
A **Preview Page** button next to Save on the product edit page, and a **Preview** column in
the product grid.

</td>
<td width="33%" valign="top">

### 🏬 Store aware
The link follows the Scope switcher of the edit page, or the grid's Store View switcher.

</td>
<td width="33%" valign="top">

### 🎯 Real URLs only
The product's own URL rewrite for that store view, never a guessed path.

</td>
</tr>
<tr>
<td valign="top">

### 🚫 No dead links
A product the storefront would answer 404 for shows the reason instead of a link.

</td>
<td valign="top">

### 👪 Variants on their parent
A Not Visible Individually variant opens its configurable, grouped or bundle parent, with the
options preselected.

</td>
<td valign="top">

### ⚙️ Nothing to configure
Enable the module and both links appear. Admin texts in five languages.

</td>
</tr>
</table>

## How the link is built

1. The product is checked the way the storefront product page checks it: assigned to the store
   view's website, enabled and visible there.
2. The base URL is the target store view's storefront address.
3. The product's own URL rewrite for that store view is preferred over one generated for a
   category path; a shown product with no rewrite at all gets `catalog/product/view/id/<id>`.
4. `___store=<code>` is added when two store views answer on the same base URL.
5. With **All Store Views**, the default store view is used, or the first other one that shows
   the product.

| The grid shows | When |
| --- | --- |
| **Preview** | the storefront shows the product in that store view |
| **Preview (parent)** | the product is Not Visible Individually; its shown parent opens, options preselected through `#<attribute_id>=<option_id>` |
| *Disabled in this store view* | the product's status is Disabled there |
| *Not visible individually in this store view* | it has no shown parent to open instead |
| *Not in this store view's website* | the product is not assigned to that website |

## Screenshots

Click any screenshot to view it at full size.

**The Preview Page button on the product edit page**

<a href="media/readme/edit-button.png"><img src="media/readme/edit-button.png" alt="Preview Page button next to Save, with the Scope switcher open" width="900"></a>

<sub>Next to Save; it opens the product in the store view picked in the Scope switcher.</sub>

## Requirements

- Magento Open Source 2.4.5 – 2.4.6-p15
- PHP 8.1 – 8.2
- [SMCstylus_MainCore](https://github.com/smcstylus/magento2-main-core) >= 1.8.4

## Install

```bash
composer require smcstylus/module-admin-preview-link
bin/magento module:enable SMCstylus_AdminPreviewLink
bin/magento setup:upgrade
bin/magento cache:flush
```

Composer also installs SMCstylus Main Core, which the module needs.

<details>
<summary>Without Composer</summary>

Copy the module to `app/code/SMCstylus/AdminPreviewLink` and [Main Core](https://github.com/smcstylus/magento2-main-core) to `app/code/SMCstylus/MainCore`, then run
the `bin/magento` commands above, enabling `SMCstylus_MainCore` together with the module.

</details>

**Update:** `composer update smcstylus/module-admin-preview-link`, then `setup:upgrade` and `cache:flush`.

In the admin: **SMCstylus Tools → Admin Preview Link** — Help and About. The button and the
column need no settings.

## Links

- Repository: <https://github.com/smcstylus/magento2-admin-preview-link>
- Changelog: [CHANGELOG.md](CHANGELOG.md)
- Issues: <https://github.com/smcstylus/magento2-admin-preview-link/issues>
- Packagist: <https://packagist.org/packages/smcstylus/module-admin-preview-link>

## License

MIT. See [LICENSE](LICENSE).

© Mihai-Călin SIMION · smcstylus@gmail.com · [www.smcstylus.com](https://www.smcstylus.com) · [github.com/smcstylus](https://github.com/smcstylus)
