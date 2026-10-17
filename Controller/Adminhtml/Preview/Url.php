<?php
declare(strict_types=1);

/**
 * ============================================================
 *  SMCstylus_AdminPreviewLink – Preview URL Controller
 * ============================================================
 *
 * Returns the storefront URL of a product in a store view, for the
 * Preview Page button on the product edit page.
 *
 * Security:
 *  • Admin-only, gated by the product catalog ACL resource
 *  • Returns JSON response
 *
 * Logging:
 *  • Failures go through SMCstylus MainCore LoggerManager
 *
 * @package   SMCstylus_AdminPreviewLink
 * @category  Controller
 * @version   1.4.0
 * @license   MIT
 * @author    Mihai Calin Simion <simion.mihai.calin@gmail.com>
 * @author    SMCstylus Dev Team <https://www.smcstylus.com/>
 */

namespace SMCstylus\AdminPreviewLink\Controller\Adminhtml\Preview;

use Magento\Backend\App\Action;
use Magento\Backend\App\Action\Context;
use Magento\Framework\App\Action\HttpGetActionInterface;
use Magento\Framework\Controller\Result\JsonFactory;
use SMCstylus\AdminPreviewLink\Model\PreviewUrl;
use SMCstylus\MainCore\Logger\LoggerManager;

class Url extends Action implements HttpGetActionInterface
{
    public const ADMIN_RESOURCE = 'Magento_Catalog::products';

    /**
     * @var JsonFactory
     */
    private JsonFactory $resultJsonFactory;

    /**
     * @var PreviewUrl
     */
    private PreviewUrl $previewUrl;

    /**
     * @var \Monolog\Logger
     */
    private \Monolog\Logger $logger;

    /**
     * @param Context $context
     * @param JsonFactory $resultJsonFactory
     * @param PreviewUrl $previewUrl
     * @param LoggerManager $loggerManager
     */
    public function __construct(
        Context $context,
        JsonFactory $resultJsonFactory,
        PreviewUrl $previewUrl,
        LoggerManager $loggerManager
    ) {
        parent::__construct($context);

        $this->resultJsonFactory = $resultJsonFactory;
        $this->previewUrl = $previewUrl;
        $this->logger = $loggerManager->getForModule('SMCstylus_AdminPreviewLink');
    }

    /**
     * Params:
     *  • product_id (int)
     *  • store (int) - store view id; 0 means All Store Views
     *
     * @return \Magento\Framework\Controller\Result\Json
     */
    public function execute()
    {
        $result = $this->resultJsonFactory->create();

        $productId = (int)$this->getRequest()->getParam('product_id');
        $storeId = (int)$this->getRequest()->getParam('store');

        if ($productId <= 0) {
            return $result->setData([
                'success' => false,
                'message' => (string)__('Missing or invalid product ID.'),
                'url' => null,
            ]);
        }

        try {
            $preview = $this->previewUrl->get($productId, $storeId);
        } catch (\Throwable $e) {
            $this->logger->error('Failed generating preview URL', [
                'module' => 'SMCstylus_AdminPreviewLink',
                'product_id' => $productId,
                'store_id' => $storeId,
                'error' => $e->getMessage(),
            ]);

            return $result->setData([
                'success' => false,
                'message' => (string)__('Error generating preview URL.'),
                'url' => null,
            ]);
        }

        if ($preview['url'] === null) {
            return $result->setData([
                'success' => false,
                'message' => (string)__(
                    'The storefront does not show this product: %1.',
                    $preview['reason']
                ),
                'url' => null,
            ]);
        }

        return $result->setData([
            'success' => true,
            'message' => $preview['rewritten']
                ? 'OK'
                : (string)__(
                    'No URL rewrite exists for this product in this store view, so the direct catalog path '
                    . 'is used. Reindex "Product URL Rewrites" if the product should have a search engine '
                    . 'friendly address.'
                ),
            'rewritten' => $preview['rewritten'],
            'via_parent' => $preview['via_parent'],
            'url' => $preview['url'],
        ]);
    }
}
