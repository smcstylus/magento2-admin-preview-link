<?php
declare(strict_types=1);

/**
 * ============================================================
 *  SMCstylus_AdminPreviewLink – PreviewLink UI Column
 * ============================================================
 *
 * Adds a "Preview" link column to the admin product grid.
 *
 * The store view is the grid's own Store View filter; none picked
 * means All Store Views, resolved by PreviewUrl. A row the storefront
 * would not show gets the reason instead of a link; a variant that is
 * Not Visible Individually links to its parent's page.
 *
 * @package   SMCstylus_AdminPreviewLink
 * @category  Ui\Component\Listing\Columns
 * @version   1.4.0
 * @license   MIT
 * @author    Mihai Calin Simion <simion.mihai.calin@gmail.com>
 * @author    SMCstylus Dev Team <https://www.smcstylus.com/>
 */

namespace SMCstylus\AdminPreviewLink\Ui\Component\Listing\Columns;

use Magento\Framework\Escaper;
use Magento\Framework\View\Element\UiComponent\ContextInterface;
use Magento\Framework\View\Element\UiComponentFactory;
use Magento\Ui\Component\Listing\Columns\Column;
use SMCstylus\AdminPreviewLink\Model\PreviewUrl;
use SMCstylus\MainCore\Logger\LoggerManager;

class PreviewLink extends Column
{
    private PreviewUrl $previewUrl;
    private Escaper $escaper;
    private \Monolog\Logger $logger;

    public function __construct(
        ContextInterface $context,
        UiComponentFactory $uiComponentFactory,
        PreviewUrl $previewUrl,
        Escaper $escaper,
        LoggerManager $loggerManager,
        array $components = [],
        array $data = []
    ) {
        parent::__construct($context, $uiComponentFactory, $components, $data);

        $this->previewUrl = $previewUrl;
        $this->escaper = $escaper;
        $this->logger = $loggerManager->getForModule('SMCstylus_AdminPreviewLink');
    }

    public function prepareDataSource(array $dataSource): array
    {
        if (!isset($dataSource['data']['items']) || !is_array($dataSource['data']['items'])) {
            return $dataSource;
        }

        $columnName = (string)$this->getData('name');
        // The grid's Store View switcher arrives as filters[store_id].
        $storeId = (int)$this->context->getFilterParam('store_id', 0);

        foreach ($dataSource['data']['items'] as &$item) {
            $item[$columnName] = '';

            if (!isset($item['entity_id'])) {
                continue;
            }

            $productId = (int)$item['entity_id'];

            try {
                $preview = $this->previewUrl->get($productId, $storeId);
            } catch (\Throwable $e) {
                $this->logger->warning('Preview URL generation failed', [
                    'module' => 'SMCstylus_AdminPreviewLink',
                    'product_id' => $productId,
                    'store_id' => $storeId,
                    'error' => $e->getMessage(),
                ]);
                continue;
            }

            $item[$columnName] = $preview['url'] !== null
                ? sprintf(
                    '<a class="smc-preview-link" href="%s" target="_blank" rel="noopener" '
                    . 'onclick="event.stopPropagation();">%s</a>',
                    $this->escaper->escapeHtmlAttr($preview['url']),
                    $this->escaper->escapeHtml($preview['via_parent'] ? __('Preview (parent)') : __('Preview'))
                )
                : sprintf(
                    '<span class="smc-preview-off">%s</span>',
                    $this->escaper->escapeHtml($preview['reason'])
                );
        }

        return $dataSource;
    }
}
