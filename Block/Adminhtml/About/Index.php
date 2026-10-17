<?php
declare(strict_types=1);

/**
 * ============================================================
 *  SMCstylus_AdminPreviewLink – About page block
 * ============================================================
 *
 * Supplies the two things the module catalogue cannot know: what the
 * module actually does, and the order in which a store owner would
 * check it. Everything else comes from SMCstylus_MainCore.
 *
 * @package   SMCstylus_AdminPreviewLink
 * @category  Block
 * @version   1.0.2
 * @license   MIT
 * @author    Mihai Calin Simion <simion.mihai.calin@gmail.com>
 * @author    SMCstylus Dev Team <https://www.smcstylus.com/>
 */

namespace SMCstylus\AdminPreviewLink\Block\Adminhtml\About;

use SMCstylus\MainCore\Block\Adminhtml\AbstractAbout;

class Index extends AbstractAbout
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
     * Link to this module's Help page.
     *
     * @return string|null
     */
    public function getHelpUrl(): ?string
    {
        return $this->getUrl('smcadminpreviewlink/help/index');
    }

    /**
     * @inheritdoc
     */
    public function getCapabilityGroups(): array
    {
        return [
            [
                'label' => (string)__('Where it shows up'),
                'items' => [
                    ['icon' => 'ri-external-link-line', 'title' => (string)__('Product edit link'), 'text' => (string)__('A "Preview Page" link appears next to Save, opening the live frontend URL for that product.')],
                    ['icon' => 'ri-table-line', 'title' => (string)__('Grid column'), 'text' => (string)__('A Preview column in the product grid gives the same link without opening each product.')],
                ],
            ],
            [
                'label' => (string)__('How it resolves the URL'),
                'items' => [
                    ['icon' => 'ri-store-2-line', 'title' => (string)__('Store aware'), 'text' => (string)__('The link follows the store view picked in the product page scope or the grid\'s Store View switcher.')],
                    ['icon' => 'ri-route-line', 'title' => (string)__('Real rewrite'), 'text' => (string)__('Uses the product\'s actual URL rewrite when one exists, falling back to the canonical path otherwise.')],
                    ['icon' => 'ri-eye-off-line', 'title' => (string)__('Only pages that exist'), 'text' => (string)__('A variant opens on its parent with its options preselected; a product with no page gets the reason instead of a link that answers 404.')],
                ],
            ],
        ];
    }

    /**
     * @inheritdoc
     */
    public function getSetupSteps(): array
    {
        return [
            [
                'title' => (string)__('Open the product grid'),
                'text' => (string)__('Nothing to configure first: the Preview column and the product edit link appear automatically.'),
                'url' => $this->getUrl('catalog/product/index'),
                'link' => (string)__('Open product grid'),
            ],
            [
                'title' => (string)__('Pick a store view'),
                'text' => (string)__('Use the grid\'s Store View switcher, or the Scope switcher on the product page, to choose which store\'s frontend URL you want.'),
            ],
            [
                'title' => (string)__('Click Preview'),
                'text' => (string)__('The link opens the exact frontend URL for that product and store.'),
            ],
        ];
    }
}
