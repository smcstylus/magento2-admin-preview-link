<?php
declare(strict_types=1);

/**
 * ============================================================
 *  SMCstylus_AdminPreviewLink – Frontend URL for a product
 * ============================================================
 *
 * One place that turns a product and a store view into the address a
 * shopper would use. Both the grid column and the preview button ask
 * this class, so they cannot drift apart.
 *
 * What it takes care of:
 *
 *  • It only hands out an address the storefront will actually show:
 *    the product must be in the store's website, enabled and visible
 *    in that store view. Otherwise it says why, instead of building a
 *    /catalog/product/view/id/<id> link that answers 404.
 *
 *  • A Not Visible Individually product (typically a configurable's
 *    variant) is previewed on the first parent the storefront shows,
 *    with the variant's options preselected through #attribute=option.
 *
 *  • With no store view picked (All Store Views) it uses the default
 *    store view, or the first other view that shows the product.
 *
 *  • It prefers the plain product rewrite over a category scoped one,
 *    so a preview opens /product-name rather than
 *    /some-category/product-name.
 *
 *  • When two store views share a base URL, the address alone does not
 *    say which of them should render. The store is then named
 *    explicitly, otherwise the preview silently shows a different
 *    store than the one selected.
 *
 *  • A shown product without a rewrite falls back to the direct catalog
 *    path, which works but is not the address customers see. The caller
 *    is told, so it can say why rather than leaving someone puzzled.
 *
 * The product URL model is deliberately not used: in the admin area it
 * builds admin URLs, secret key and all, even under store emulation.
 *
 * @package   SMCstylus_AdminPreviewLink
 * @category  Model
 * @version   1.4.0
 * @license   MIT
 * @author    Mihai Calin Simion <simion.mihai.calin@gmail.com>
 * @author    SMCstylus Dev Team <https://www.smcstylus.com/>
 */

namespace SMCstylus\AdminPreviewLink\Model;

use Magento\Catalog\Api\Data\ProductInterface;
use Magento\Catalog\Model\Product\Attribute\Source\Status;
use Magento\Catalog\Model\Product\Visibility;
use Magento\Catalog\Model\ResourceModel\Product as ProductResource;
use Magento\CatalogUrlRewrite\Model\ProductUrlRewriteGenerator;
use Magento\Framework\EntityManager\MetadataPool;
use Magento\Framework\UrlInterface;
use Magento\Store\Api\Data\StoreInterface;
use Magento\Store\Model\StoreManagerInterface;
use Magento\UrlRewrite\Model\UrlFinderInterface;
use Magento\UrlRewrite\Service\V1\Data\UrlRewrite;

class PreviewUrl
{
    private const HIDDEN_WEBSITE = 'website';
    private const HIDDEN_DISABLED = 'disabled';
    private const HIDDEN_INVISIBLE = 'invisible';

    /** @var StoreManagerInterface */
    private StoreManagerInterface $storeManager;

    /** @var UrlFinderInterface */
    private UrlFinderInterface $urlFinder;

    /** @var ProductResource */
    private ProductResource $productResource;

    /** @var Visibility */
    private Visibility $visibility;

    /** @var MetadataPool */
    private MetadataPool $metadataPool;

    /**
     * @param StoreManagerInterface $storeManager
     * @param UrlFinderInterface $urlFinder
     * @param ProductResource $productResource
     * @param Visibility $visibility
     * @param MetadataPool $metadataPool
     */
    public function __construct(
        StoreManagerInterface $storeManager,
        UrlFinderInterface $urlFinder,
        ProductResource $productResource,
        Visibility $visibility,
        MetadataPool $metadataPool
    ) {
        $this->storeManager = $storeManager;
        $this->urlFinder = $urlFinder;
        $this->productResource = $productResource;
        $this->visibility = $visibility;
        $this->metadataPool = $metadataPool;
    }

    /**
     * The storefront address of a product in one store view.
     *
     * A store id of 0 or less means All Store Views: the default store
     * view is tried first, then the others, and the first that shows the
     * product wins.
     *
     * "url" is null when the storefront would not show the product;
     * "reason" then says why. "via_parent" is true when the address is
     * the parent product's page with this variant preselected.
     *
     * @param int $productId
     * @param int $storeId
     * @return array{url: ?string, rewritten: bool, via_parent: bool, reason: ?string}
     * @throws \Magento\Framework\Exception\NoSuchEntityException
     */
    public function get(int $productId, int $storeId): array
    {
        if ($storeId > 0) {
            return $this->forStore($productId, $this->storeManager->getStore($storeId));
        }

        $stores = $this->storeManager->getStores();
        $default = $this->storeManager->getDefaultStoreView();
        if ($default !== null) {
            $stores = [(int)$default->getId() => $default] + $stores;
        }

        // ponytail: a few small queries per store view tried (website, status,
        // visibility, parents), only for rows the default view does not show;
        // batch per grid page if this ever gets slow.
        $first = null;
        foreach ($stores as $store) {
            $preview = $this->forStore($productId, $store);
            if ($preview['url'] !== null) {
                return $preview;
            }
            $first = $first ?? $preview;
        }

        return $first ?? $this->unavailable((string)__('No store view is set up.'));
    }

    /**
     * The address in one given store view, if the storefront shows it there.
     *
     * @param int $productId
     * @param StoreInterface $store
     * @return array{url: ?string, rewritten: bool, via_parent: bool, reason: ?string}
     */
    private function forStore(int $productId, StoreInterface $store): array
    {
        $hidden = $this->hiddenBecause($productId, $store);
        if ($hidden === null) {
            return $this->address($productId, $store, '', false);
        }

        if ($hidden === self::HIDDEN_INVISIBLE) {
            foreach ($this->parents($productId) as $parent) {
                if ($this->hiddenBecause((int)$parent['entity_id'], $store) === null) {
                    return $this->address(
                        (int)$parent['entity_id'],
                        $store,
                        $this->variantFragment($parent, $productId, (int)$store->getId()),
                        true
                    );
                }
            }
        }

        $reasons = [
            self::HIDDEN_WEBSITE => __('Not in this store view\'s website'),
            self::HIDDEN_DISABLED => __('Disabled in this store view'),
            self::HIDDEN_INVISIBLE => __('Not visible individually in this store view'),
        ];

        return $this->unavailable((string)$reasons[$hidden]);
    }

    /**
     * Why the storefront product page would answer 404, or null if it
     * renders. Mirrors its checks: website, status, visibility.
     *
     * @param int $productId
     * @param StoreInterface $store
     * @return string|null One of the HIDDEN_* constants
     */
    private function hiddenBecause(int $productId, StoreInterface $store): ?string
    {
        $storeId = (int)$store->getId();
        $websiteIds = array_map('intval', $this->productResource->getWebsiteIds($productId));

        if (!in_array((int)$store->getWebsiteId(), $websiteIds, true)) {
            return self::HIDDEN_WEBSITE;
        }

        if ((int)$this->rawValue($productId, 'status', $storeId) !== Status::STATUS_ENABLED) {
            return self::HIDDEN_DISABLED;
        }

        if (!in_array((int)$this->rawValue($productId, 'visibility', $storeId), $this->visibility->getVisibleInSiteIds(), true)) {
            return self::HIDDEN_INVISIBLE;
        }

        return null;
    }

    /**
     * One attribute's store view value, falling back to the default one.
     *
     * Asked one at a time on purpose: given several attributes, the
     * resource returns a bare scalar whenever only one of them has a value,
     * and then it is impossible to tell which.
     *
     * @param int $productId
     * @param string $code
     * @param int $storeId
     * @return mixed
     */
    private function rawValue(int $productId, string $code, int $storeId)
    {
        $value = $this->productResource->getAttributeRawValue($productId, $code, $storeId);

        return is_array($value) ? null : $value;
    }

    /**
     * Composite products (configurable, grouped, bundle) that contain this one.
     *
     * @param int $productId
     * @return array<int, array{entity_id: string, type_id: string, link_id: string}>
     */
    private function parents(int $productId): array
    {
        $linkField = $this->metadataPool->getMetadata(ProductInterface::class)->getLinkField();
        $connection = $this->productResource->getConnection();

        // catalog_product_relation keeps the parent by link field (row_id on
        // editions with content staging) and the child by entity_id.
        $select = $connection->select()
            ->from(['r' => $this->productResource->getTable('catalog_product_relation')], [])
            ->join(
                ['e' => $this->productResource->getTable('catalog_product_entity')],
                'e.' . $linkField . ' = r.parent_id',
                ['entity_id', 'type_id', 'link_id' => $linkField]
            )
            ->where('r.child_id = ?', $productId)
            ->order('e.entity_id');

        return $connection->fetchAll($select);
    }

    /**
     * "#attribute_id=option_id&..." for a configurable parent: the storefront
     * swatches and dropdowns read it and preselect this variant.
     *
     * @param array $parent Row from parents()
     * @param int $childId
     * @param int $storeId
     * @return string
     */
    private function variantFragment(array $parent, int $childId, int $storeId): string
    {
        if ($parent['type_id'] !== 'configurable') {
            return '';
        }

        $connection = $this->productResource->getConnection();
        $attributes = $connection->fetchPairs(
            $connection->select()
                ->from(['sa' => $this->productResource->getTable('catalog_product_super_attribute')], [])
                ->join(
                    ['ea' => $this->productResource->getTable('eav_attribute')],
                    'ea.attribute_id = sa.attribute_id',
                    ['attribute_id', 'attribute_code']
                )
                ->where('sa.product_id = ?', (int)$parent['link_id'])
                ->order('sa.position')
        );

        $options = [];
        foreach ($attributes as $attributeId => $code) {
            $value = $this->rawValue($childId, (string)$code, $storeId);
            if ($value !== null && $value !== false && $value !== '') {
                $options[(int)$attributeId] = (int)$value;
            }
        }

        return $options ? '#' . http_build_query($options) : '';
    }

    /**
     * The storefront address of a product the storefront shows.
     *
     * @param int $productId
     * @param StoreInterface $store
     * @param string $fragment "#..." or ''
     * @param bool $viaParent
     * @return array{url: string, rewritten: bool, via_parent: bool, reason: null}
     */
    private function address(int $productId, StoreInterface $store, string $fragment, bool $viaParent): array
    {
        $baseUrl = rtrim($store->getBaseUrl(UrlInterface::URL_TYPE_LINK), '/');
        $requestPath = $this->findRequestPath($productId, (int)$store->getId());
        $url = $baseUrl . '/' . ltrim(
            $requestPath ?? 'catalog/product/view/id/' . $productId,
            '/'
        );

        if ($this->shareBaseUrl($store, $baseUrl)) {
            $url .= (strpos($url, '?') === false ? '?' : '&') . '___store=' . rawurlencode($store->getCode());
        }

        return [
            'url' => $url . $fragment,
            'rewritten' => $requestPath !== null,
            'via_parent' => $viaParent,
            'reason' => null,
        ];
    }

    /**
     * No address, and why.
     *
     * @param string $reason
     * @return array{url: null, rewritten: false, via_parent: false, reason: string}
     */
    private function unavailable(string $reason): array
    {
        return ['url' => null, 'rewritten' => false, 'via_parent' => false, 'reason' => $reason];
    }

    /**
     * The rewritten path for this product, preferring the plain product
     * rewrite over the ones generated for a category path.
     *
     * @param int $productId
     * @param int $storeId
     * @return string|null
     */
    private function findRequestPath(int $productId, int $storeId): ?string
    {
        $rewrites = $this->urlFinder->findAllByData([
            UrlRewrite::ENTITY_ID => $productId,
            UrlRewrite::ENTITY_TYPE => ProductUrlRewriteGenerator::ENTITY_TYPE,
            UrlRewrite::STORE_ID => $storeId,
            UrlRewrite::REDIRECT_TYPE => 0,
        ]);

        $categoryScoped = null;
        foreach ($rewrites as $rewrite) {
            $path = (string)$rewrite->getRequestPath();
            if ($path === '') {
                continue;
            }

            // A rewrite carrying metadata belongs to a category path; the one
            // without is the product's own address.
            if (!$rewrite->getMetadata()) {
                return $path;
            }

            $categoryScoped = $categoryScoped ?? $path;
        }

        return $categoryScoped;
    }

    /**
     * Does another store view answer on the same base URL?
     *
     * @param StoreInterface $store
     * @param string $baseUrl The store's own link base URL, without trailing slash
     * @return bool
     */
    private function shareBaseUrl(StoreInterface $store, string $baseUrl): bool
    {
        foreach ($this->storeManager->getStores() as $other) {
            if ((int)$other->getId() === (int)$store->getId()) {
                continue;
            }

            if (rtrim($other->getBaseUrl(UrlInterface::URL_TYPE_LINK), '/') === $baseUrl) {
                return true;
            }
        }

        return false;
    }
}
