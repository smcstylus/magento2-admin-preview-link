<?php
declare(strict_types=1);

/**
 * ============================================================
 *  SMCstylus_AdminPreviewLink – Admin JS Config Block
 * ============================================================
 *
 * Injects the fully-qualified preview endpoint (admin frontName and
 * secret key included) plus the form_key for the product edit button.
 *
 * @package   SMCstylus_AdminPreviewLink
 * @category  Block
 * @version   1.0.0
 * @license   MIT
 * @author    Mihai Calin Simion <simion.mihai.calin@gmail.com>
 * @author    SMCstylus Dev Team <https://www.smcstylus.com/>
 */

namespace SMCstylus\AdminPreviewLink\Block\Adminhtml;

use Magento\Backend\Model\UrlInterface as BackendUrlInterface;
use Magento\Framework\Data\Form\FormKey;
use Magento\Framework\View\Element\Template;
use Magento\Framework\View\Element\Template\Context;

class JsConfig extends Template
{
    /**
     * @var BackendUrlInterface
     */
    private BackendUrlInterface $backendUrl;

    /**
     * @var FormKey
     */
    private FormKey $formKey;

    /**
     * === SECTION: Constructor
     */
    public function __construct(
        Context $context,
        BackendUrlInterface $backendUrl,
        FormKey $formKey,
        array $data = []
    ) {
        parent::__construct($context, $data);

        $this->backendUrl = $backendUrl;
        $this->formKey = $formKey;
    }

    /**
     * Returns admin AJAX endpoint URL (includes admin frontName + secret key).
     *
     * @return string
     */
    public function getPreviewAjaxUrl(): string
    {
        return (string)$this->backendUrl->getUrl('smcadminpreviewlink/preview/url');
    }

    /**
     * Returns current admin form_key.
     *
     * @return string
     */
    public function getFormKey(): string
    {
        return (string)$this->formKey->getFormKey();
    }
}
