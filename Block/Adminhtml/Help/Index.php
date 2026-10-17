<?php
declare(strict_types=1);

/**
 * ============================================================
 *  SMCstylus_AdminPreviewLink – Help page block
 * ============================================================
 *
 * The Admin Preview Link manual. Content only: the shared template in
 * SMCstylus_MainCore turns these sections into the page.
 *
 * @package   SMCstylus_AdminPreviewLink
 * @category  Block
 * @version   1.4.0
 * @license   MIT
 * @author    Mihai Calin Simion <simion.mihai.calin@gmail.com>
 * @author    SMCstylus Dev Team <https://www.smcstylus.com/>
 */

namespace SMCstylus\AdminPreviewLink\Block\Adminhtml\Help;

use SMCstylus\MainCore\Block\Adminhtml\AbstractHelp;

class Index extends AbstractHelp
{
    /**
     * @inheritdoc
     */
    public function getModuleSystemName(): string
    {
        return 'SMCstylus_AdminPreviewLink';
    }

    /**
     * @inheritdoc
     */
    public function getIconClass(): string
    {
        return 'ri-external-link-line';
    }

    /**
     * @inheritdoc
     */
    public function getAboutUrl(): ?string
    {
        return $this->getUrl('smcadminpreviewlink/about/index');
    }

    /**
     * @inheritdoc
     */
    public function getDocSections(): array
    {
        return [
            [
                'id' => 'where-it-shows-up',
                'title' => (string)__('Where it shows up'),
                'blocks' => [
                    ['type' => 'p', 'text' => (string)__('The module adds the same idea in two places on the product admin, both wired from `Block/Adminhtml/JsConfig.php` and the `Ui/Component/Listing/Columns/PreviewLink.php` grid column.')],
                    ['type' => 'ul', 'items' => [
                        (string)__('**Product edit page** — a `Preview Page` button is inserted next to the Save button by `preview-button.js`. It only appears once the page URL contains an `/id/<number>/` segment, so it is not there yet on **Add New Product** before the first save.'),
                        (string)__('**Product grid** — a `Preview` column is added to the default listing through `product_listing.xml`. It renders a `Preview` link for every row the storefront shows, and the reason (in grey) for every row it does not.'),
                    ]],
                    ['type' => 'note', 'text' => (string)__('Nothing here needs enabling. Both the button and the column are added unconditionally; there is no settings page for this module.')],
                ],
            ],
            [
                'id' => 'building-the-url',
                'title' => (string)__('How the preview URL is built'),
                'blocks' => [
                    ['type' => 'p', 'text' => (string)__('Both the grid column and the AJAX endpoint behind the button (`smcadminpreviewlink/preview/url`) build the URL the same way, entirely in PHP, without touching the product\'s own `getProductUrl()`.')],
                    ['type' => 'ol', 'items' => [
                        (string)__('Check the product the way the storefront product page does: assigned to the store\'s website, **Enable Product** on and **Visibility** other than Not Visible Individually, all read for that store view. If any check fails there is no link, only the reason, with one exception: a Not Visible Individually variant is previewed on its parent product, see below.'),
                        (string)__('Load the target store with `StoreManagerInterface::getStore($storeId)` and take its base URL (`URL_TYPE_LINK`) — the storefront host, never the admin host.'),
                        (string)__('Look up the URL rewrites for that product and store where the entity type is `product` and the redirect type is `0` (a direct rewrite, not a redirect record).'),
                        (string)__('Prefer the product\'s own rewrite over one generated for a category path, so the preview opens `/product-name` rather than `/some-category/product-name`.'),
                        (string)__('If a shown product has no rewrite at all, fall back to `/catalog/product/view/id/<id>`. That address works, but it is not the one customers see.'),
                        (string)__('If another store view answers on the same base URL, add `___store=<code>` to the address. Without it the storefront has no way to tell which of the two you meant and renders the wrong one.'),
                    ]],
                    ['type' => 'note', 'text' => (string)__('The product\'s own URL model is deliberately not used: in the admin area it resolves through the admin `UrlFactory`, which would prepend the admin front name and secret key even under store emulation. Building the URL from the store\'s base URL and the rewrite table sidesteps that.')],
                ],
            ],
            [
                'id' => 'store-view-resolution',
                'title' => (string)__('Store view resolution'),
                'blocks' => [
                    ['type' => 'h3', 'text' => (string)__('The Preview Page button')],
                    ['type' => 'p', 'text' => (string)__('On every click the button reads the store view from the edit page address (`/store/<id>/`), which is what the Scope switcher at the top of the page changes. With no store in the address (Default Values) it previews All Store Views.')],
                    ['type' => 'h3', 'text' => (string)__('The grid Preview column')],
                    ['type' => 'p', 'text' => (string)__('The column follows the grid\'s own **Store View** switcher. With **All Store Views** it previews All Store Views.')],
                    ['type' => 'h3', 'text' => (string)__('All Store Views')],
                    ['type' => 'p', 'text' => (string)__('The default store view is tried first; if the storefront does not show the product there, the first other store view that does show it is used. Only when no store view shows it do you get the reason, taken from the default store view.')],
                ],
            ],
            [
                'id' => 'unavailable-content',
                'title' => (string)__('Products the storefront does not show'),
                'blocks' => [
                    ['type' => 'p', 'text' => (string)__('The storefront answers 404 for a product that is not in the store\'s website, is disabled, or is Not Visible Individually in that store view. The module does not build a link for those; it says which of the three applies.')],
                    ['type' => 'p', 'text' => (string)__('A Not Visible Individually product that belongs to a configurable, grouped or bundle product is the exception: when the storefront shows that parent in the same store view, the preview opens the parent\'s page. For a configurable parent the address ends in `#<attribute_id>=<option_id>`, so the storefront preselects this variant\'s options. In the grid such a link reads `Preview (parent)`.')],
                    ['type' => 'ul', 'items' => [
                        (string)__('**Button:** an alert shows the reason; no page is opened.'),
                        (string)__('**Grid column:** the cell shows the reason in grey instead of a link.'),
                    ]],
                    ['type' => 'note', 'text' => (string)__('Visibility and status are store view attributes: a product can be visible in one store view and Not Visible Individually in another. Pick the store view you want to check.')],
                ],
            ],
            [
                'id' => 'troubleshooting',
                'title' => (string)__('Troubleshooting'),
                'blocks' => [
                    ['type' => 'table', 'head' => [(string)__('Symptom'), (string)__('Cause and fix')], 'rows' => [
                        [(string)__('No `Preview Page` button on the product edit page'), (string)__('The URL has no `/id/<number>/` segment yet. This happens on **Add New Product** before the first save; save the product once and reload the edit page.')],
                        [(string)__('The Preview column shows a grey reason instead of a link'), (string)__('The storefront would answer 404 for that product in that store view. Enable the product, set its Visibility, or assign it to the website, then reload the grid.')],
                        [(string)__('The button shows an alert instead of opening the page'), (string)__('Same cause as above: the alert names it. An HTTP error in the alert means the request itself failed (expired session, missing permission).')],
                        [(string)__('The request to `smcadminpreviewlink/preview/url` is forbidden'), (string)__('The endpoint uses the **Catalog > Inventory > Products** ACL resource, like the product edit page itself. Grant it to the admin role.')],
                        [(string)__('The grid shows `Preview (parent)`'), (string)__('The product is Not Visible Individually, so the link opens its parent product with this variant preselected. The variant has no page of its own.')],
                        [(string)__('The link shows `/catalog/product/view/id/...` instead of a readable address'), (string)__('The product is shown, but that store view has no URL rewrite for it. Reindex **Product URL Rewrites**, or save the product in that store view.')],
                        [(string)__('The preview opens the wrong language'), (string)__('Two store views share one base URL. The module appends `___store=<code>` for exactly this case, so if the address carries no such parameter the store views have distinct domains and the wrong one was selected in the admin.')],
                    ]],
                ],
            ],
        ];
    }
}
