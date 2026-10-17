/**
 * ============================================================
 *  SMCstylus_AdminPreviewLink – Product Edit Preview Button
 * ============================================================
 *
 * Store-aware preview:
 *  • Button is inserted once, before the Save split button.
 *  • On each click it reads the store view from the edit page URL
 *    (/store/<id>/ in the path; absent = Default Values) and asks the
 *    admin endpoint for the storefront address.
 *  • When the storefront would not show the product, the reason is
 *    shown in an alert instead of opening a page that answers 404.
 *
 * Uses injected:
 *  • window.SMC_ADMIN_PREVIEW_LINK.PREVIEW_AJAX_URL (includes admin frontName + secret key)
 *  • window.SMC_ADMIN_PREVIEW_LINK.FORM_KEY
 *
 * @package   SMCstylus_AdminPreviewLink
 * @category  Admin JS
 * @version   1.3.0
 * @license   MIT
 * @author    Mihai Calin Simion <simion.mihai.calin@gmail.com>
 * @author    SMCstylus Dev Team <https://www.smcstylus.com/>
 */

require(['jquery', 'Magento_Ui/js/modal/alert', 'mage/translate'], function ($, alert) {
    'use strict';

    function cfg() {
        return window.SMC_ADMIN_PREVIEW_LINK || {};
    }

    function appendParams(url, params) {
        var sep = (url.indexOf('?') >= 0) ? '&' : '?';
        var qs = Object.keys(params).map(function (k) {
            return encodeURIComponent(k) + '=' + encodeURIComponent(params[k]);
        }).join('&');
        return url + sep + qs;
    }

    function pathParam(name) {
        var m = window.location.pathname.match(new RegExp('/' + name + '/(\\d+)(/|$)'));
        return m ? parseInt(m[1], 10) : 0;
    }

    function insertButton($button) {
        var $row = $('.page-actions-buttons');

        if (!$row.length) {
            return false;
        }

        var $save = $row.find('.actions-split.save.primary');
        if ($save.length) {
            $save.first().before($button);
        } else {
            $row.append($button);
        }
        return true;
    }

    function setBusy($button, isBusy) {
        $button.prop('disabled', isBusy).css({ opacity: isBusy ? 0.7 : 1, cursor: isBusy ? 'wait' : 'pointer' });
    }

    function showMessage(text) {
        alert({ title: $.mage.__('Preview Page'), content: $('<div>').text(text).html() });
    }

    $(function () {
        var productId = pathParam('id');
        var previewBase = cfg().PREVIEW_AJAX_URL || '';

        if (!productId || !previewBase || $('.smc-preview-page-button').length) {
            return;
        }

        var $button = $('<button>', {
            type: 'button',
            text: $.mage.__('Preview Page'),
            class: 'action-secondary smc-preview-page-button'
        }).css({ marginLeft: '10px' });

        // The button row is rendered by UI components; wait for it.
        var attempts = 0;
        var timer = setInterval(function () {
            if (insertButton($button) || ++attempts >= 30) {
                clearInterval(timer);
            }
        }, 200);

        $button.on('click', function (e) {
            e.stopPropagation();
            setBusy($button, true);

            $.ajax({
                url: appendParams(previewBase, {
                    product_id: productId,
                    store: pathParam('store'),
                    form_key: cfg().FORM_KEY || ''
                }),
                method: 'GET',
                dataType: 'json'
            }).done(function (resp) {
                if (resp && resp.success && resp.url) {
                    window.open(resp.url, '_blank', 'noopener');
                } else {
                    showMessage((resp && resp.message) || $.mage.__('Preview unavailable.'));
                }
            }).fail(function (xhr) {
                showMessage($.mage.__('Preview request failed (HTTP %1).').replace('%1', xhr.status));
            }).always(function () {
                setBusy($button, false);
            });
        });
    });
});
