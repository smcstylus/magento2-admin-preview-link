<?php
/**
 * ============================================================
 *  SMCstylus_AdminPreviewLink – Module Registration
 * ============================================================
 *
 * Registers the module within Magento's component registrar.
 *
 * @package   SMCstylus_AdminPreviewLink
 * @category  Registration
 * @version   1.0.0
 * @license   MIT
 * @author    Mihai Calin Simion <simion.mihai.calin@gmail.com>
 * @author    SMCstylus Dev Team <https://www.smcstylus.com/>
 */

use Magento\Framework\Component\ComponentRegistrar;

ComponentRegistrar::register(
    ComponentRegistrar::MODULE,
    'SMCstylus_AdminPreviewLink',
    __DIR__
);

