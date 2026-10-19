<?php
/**
 * SMCstylus_AdminPreviewLink – Help Controller.
 *
 * Renders the Admin Preview Link manual. The page itself comes from the
 * shared template in SMCstylus_MainCore.
 *
 * @author    Mihai Calin Simion <simion.mihai.calin@gmail.com> | https://smcstylus.com
 * @copyright Copyright (c) 2026 Mihai Calin Simion
 * @license   MIT, see the LICENSE file
 * @link      https://github.com/smcstylus/magento2-admin-preview-link
 */

declare(strict_types=1);

namespace SMCstylus\AdminPreviewLink\Controller\Adminhtml\Help;

use Magento\Backend\App\Action;
use Magento\Backend\App\Action\Context;
use Magento\Framework\View\Result\Page;
use Magento\Framework\View\Result\PageFactory;

class Index extends Action
{
    public const ADMIN_RESOURCE = 'SMCstylus_AdminPreviewLink::help';

    /**
     * @var PageFactory
     */
    private PageFactory $resultPageFactory;

    /**
     * === SECTION: Constructor
     */
    public function __construct(
        Context $context,
        PageFactory $resultPageFactory
    ) {
        parent::__construct($context);

        $this->resultPageFactory = $resultPageFactory;
    }

    /**
     * === SECTION: Execute
     *
     * @return Page
     */
    public function execute()
    {
        $page = $this->resultPageFactory->create();
        $page->setActiveMenu('SMCstylus_AdminPreviewLink::help');
        $page->getConfig()->getTitle()->prepend(__('SMCstylus Preview Link - Help'));

        return $page;
    }
}
