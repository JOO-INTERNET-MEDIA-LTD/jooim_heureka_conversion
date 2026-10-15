/* Copyright (c) 2026 JOO INTERNET MEDIA LTD. See LICENSE. */
(function (w, d) {
    'use strict';
    if (w.jooimHeurekaConsent) { return; }
    var granted = w.jooimAnalyticsConsent === true;
    var processed = [];
    var queuedOrders = Object.create(null);
    function cmp() { return w.JooboxConsent && w.JooboxConsent.version === '2.0' ? w.JooboxConsent : null; }
    function run() {
        if (cmp() ? !cmp().allowed('analytics') : !granted) {
            if (w.heureka && Array.isArray(w.heureka.q)) w.heureka.q = [];
            return;
        }
        var nodes = d.querySelectorAll('.jooim-hc-payload');
        Array.prototype.forEach.call(nodes, function (node) {
            if (processed.indexOf(node) !== -1) { return; }
            var config;
            try { config = JSON.parse(node.textContent); } catch (e) { return; }
            if (['sk', 'cz'].indexOf(config.market) === -1 ||
                ['product_detail', 'thank_you'].indexOf(config.page) === -1) { return; }
            if (config.cmpExpected && !cmp()) return;
            // Keep IDs scoped to this shop and key; no persistent browser storage is used.
            var identity = config.order ? config.shop + ':' + config.publicKey + ':' + config.order.orderId : '';
            if (identity && queuedOrders[identity]) { processed.push(node); return; }
            w.ROIDataObject = 'heureka';
            w.heureka = w.heureka || function () { (w.heureka.q = w.heureka.q || []).push(arguments); };
            w.heureka.c = config.market;
            if (config.order) {
                w.heureka('authenticate', config.publicKey);
                w.heureka('set_order_id', config.order.orderId);
                config.order.items.forEach(function (item) {
                    w.heureka('add_product', String(item.id), item.name, String(item.price), String(item.quantity));
                });
                if (config.order.adjustment !== 0) {
                    w.heureka('add_additional_item', 'Shipping, discounts and rounding', String(config.order.adjustment), '1');
                }
                w.heureka('set_total_vat', String(config.order.total));
                w.heureka('set_currency', config.order.currency);
                w.heureka('send', 'Order');
                queuedOrders[identity] = true;
            }
            var script = d.createElement('script');
            script.async = true;
            script.src = 'https://www.heureka.' + config.market + '/ocm/sdk.js?version=2&page=' + config.page;
            d.head.appendChild(script);
            processed.push(node);
        });
    }
    // CMP adapter: pass a real boolean, never a truthy string or general cookie consent.
    w.jooimHeurekaConsent = function (value) { granted = value === true; run(); };
    w.addEventListener('jooim:analytics-consent', function (event) {
        w.jooimHeurekaConsent(event.detail === true);
    });
    w.addEventListener('joobox:consent-ready', run);
    w.addEventListener('joobox:consent', run);
    if (d.readyState === 'loading') { d.addEventListener('DOMContentLoaded', run); } else { run(); }
})(window, document);
