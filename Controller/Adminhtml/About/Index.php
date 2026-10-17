<?php
declare(strict_types=1);

/**
 * ============================================================
 *  SMCstylus_AdminPreviewLink – About Controller
 * ============================================================
 *
 * Displays a simple About page for the module under:
 * SMCstylus Tools > Admin Preview Link > About
 *
 * Logs via SMCstylus MainCore LoggerManager.
 *
 * @package   SMCstylus_AdminPreviewLink
 * @category  Controller
 * @version   1.0.0
 * @license   MIT
 * @author    Mihai Calin Simion <simion.mihai.calin@gmail.com>
 * @author    SMCstylus Dev Team <https://www.smcstylus.com/>
 */

namespace SMCstylus\AdminPreviewLink\Controller\Adminhtml\About;

use Magento\Backend\App\Action;
use Magento\Backend\App\Action\Context;
use Magento\Framework\View\Result\PageFactory;
use SMCstylus\MainCore\Logger\LoggerManager;

class Index extends Action
{
    public const ADMIN_RESOURCE = 'SMCstylus_AdminPreviewLink::about';

    /**
     * @var PageFactory
     */
    private PageFactory $resultPageFactory;

    /**
     * @var \Monolog\Logger
     */
    private \Monolog\Logger $logger;

    /**
     * === SECTION: Constructor
     */
    public function __construct(
        Context $context,
        PageFactory $resultPageFactory,
        LoggerManager $loggerManager
    ) {
        parent::__construct($context);

        $this->resultPageFactory = $resultPageFactory;
        $this->logger = $loggerManager->getForModule('SMCstylus_AdminPreviewLink');
    }

    /**
     * === SECTION: Execute
     *
     * @return \Magento\Framework\View\Result\Page
     */
    public function execute()
    {
        $this->logger->info('About page opened', [
            'module' => 'SMCstylus_AdminPreviewLink',
            'action' => 'smcadminpreviewlink/about/index'
        ]);

        $page = $this->resultPageFactory->create();
        $page->setActiveMenu('SMCstylus_AdminPreviewLink::about');
        $page->getConfig()->getTitle()->prepend(__('SMCstylus Preview Link - About'));

        return $page;
    }
}
