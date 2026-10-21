/* Copyright (c) 2026 JOO INTERNET MEDIA LTD. See LICENSE. */
(function (w, d) {
    'use strict';
    if (w.jooimHeurekaConsent && w.jooimHeurekaConsent.jooimHcBound) { return; }
    var externalGranted = w.jooimAnalyticsConsent === true;
    var domReady = d.readyState !== 'loading';
    var nativeSeen = false, nativeExpected = false, boundApi = null, brokenApi = null;
    var processed = [], orders = Object.create(null), sdks = Object.create(null), batches = [];

    // The actual Joobox v2 contract is authoritative; event detail is never a grant.
    function nativeApi() {
        var api = w.JooboxConsent;
        if (api) { nativeSeen = true; }
        return api && api.version === '2.0' && typeof api.allowed === 'function' && typeof api.register === 'function' ? api : null;
    }
    function allowed() {
        var api = nativeApi();
        if (api) {
            if (api === brokenApi) { return false; }
            try { return api.allowed('analytics') === true; } catch (ignored) { return false; }
        }
        return !nativeSeen && !nativeExpected && externalGranted;
    }
    function finite(value) { return typeof value === 'number' && isFinite(value); }
    function valid(config) {
        if (!config || ['sk', 'cz'].indexOf(config.market) === -1 ||
            ['product_detail', 'thank_you'].indexOf(config.page) === -1) { return false; }
        if (config.page === 'product_detail') { return !config.order; }
        var order = config.order;
        return typeof config.publicKey === 'string' && config.publicKey.length === 36 && /^[A-Za-z0-9]{36}$/.test(config.publicKey) &&
            finite(config.shop) && config.shop > 0 && Math.floor(config.shop) === config.shop &&
            order && typeof order.orderId === 'string' && order.orderId !== '' &&
            typeof order.currency === 'string' && order.currency.length === 3 && /^[A-Z]{3}$/.test(order.currency) &&
            finite(order.total) && order.total >= 0 && finite(order.adjustment) &&
            Array.isArray(order.items) && order.items.length > 0 && order.items.every(function (item) {
                return item && typeof item.id === 'string' && item.id !== '' && typeof item.name === 'string' && item.name !== '' &&
                    finite(item.price) && item.price >= 0 && finite(item.quantity) && item.quantity > 0 && Math.floor(item.quantity) === item.quantity;
            });
    }
    function queue() { return w.heureka && Array.isArray(w.heureka.q) ? w.heureka.q : []; }
    function queued(batch) {
        var current = queue();
        return batch.refs.some(function (entry) { return current.indexOf(entry) !== -1; });
    }
    function drop(record) {
        record.cancelled = true;
        var references = [];
        batches = batches.filter(function (batch) {
            if (batch.sdk !== record) { return true; }
            // Only retry actions still queued or awaiting their SDK. Never replay a handed-off order.
            if (!record.loaded || queued(batch)) {
                references = references.concat(batch.refs);
                var index = processed.indexOf(batch.node);
                if (index !== -1) { processed.splice(index, 1); }
                if (batch.identity) { delete orders[batch.identity]; }
                return false;
            }
            return true;
        });
        var current = queue();
        for (var i = current.length - 1; i >= 0; i--) {
            if (references.indexOf(current[i]) !== -1) { current.splice(i, 1); }
        }
        // Removing a pending script is best-effort cancellation, not an unload API.
        record.script.onload = record.script.onerror = null;
        if (record.script.parentNode) { record.script.parentNode.removeChild(record.script); }
        if (sdks[record.key] === record) { delete sdks[record.key]; }
    }
    function stop() {
        Object.keys(sdks).forEach(function (key) {
            var record = sdks[key];
            if (!record.loaded || batches.some(function (batch) { return batch.sdk === record && queued(batch); })) { drop(record); }
        });
    }
    function sdk(config) {
        var key = config.market + ':' + config.page;
        if (sdks[key]) { return sdks[key]; }
        var script = d.createElement('script');
        var record = {key: key, script: script, loaded: false, appended: false, cancelled: false};
        script.async = true;
        script.src = 'https://www.heureka.' + config.market + '/ocm/sdk.js?version=2&page=' + config.page;
        script.onload = function () {
            if (record.cancelled) { return; }
            if (!allowed()) { drop(record); return; }
            record.loaded = true;
        };
        script.onerror = function () { if (!record.cancelled) { drop(record); } };
        sdks[key] = record;
        return record;
    }
    function run() {
        if (!domReady) { return; }
        var payloads = [], markets = [];
        Array.prototype.forEach.call(d.querySelectorAll('.jooim-hc-payload'), function (node) {
            var config;
            try { config = JSON.parse(node.textContent); } catch (ignored) { return; }
            if (config && config.cmpExpected === true) { nativeExpected = true; }
            if (!valid(config)) { return; }
            payloads.push({node: node, config: config});
            if (markets.indexOf(config.market) === -1) { markets.push(config.market); }
        });
        if (!allowed()) { stop(); return; }
        // A standard shop page has one market. Avoid the global SDK country racing on ambiguous markup.
        if (markets.length !== 1 || (w.heureka && typeof w.heureka !== 'function')) { return; }
        w.ROIDataObject = 'heureka';
        w.heureka = w.heureka || function () { (w.heureka.q = w.heureka.q || []).push(arguments); };
        payloads.forEach(function (item) {
            if (!allowed() || processed.indexOf(item.node) !== -1) { return; }
            var config = item.config;
            var identity = config.order ? config.shop + ':' + config.publicKey + ':' + config.order.orderId : '';
            if (identity && orders[identity]) { processed.push(item.node); return; }
            w.heureka.c = config.market;
            var record = sdk(config), batch = {node: item.node, identity: identity, sdk: record, refs: []};
            function command() {
                var before = queue().length;
                w.heureka.apply(w, arguments);
                var after = queue();
                if (after.length === before + 1) { batch.refs.push(after[after.length - 1]); }
            }
            if (config.order) {
                command('authenticate', config.publicKey);
                command('set_order_id', config.order.orderId);
                config.order.items.forEach(function (product) {
                    command('add_product', product.id, product.name, String(product.price), String(product.quantity));
                });
                if (config.order.adjustment !== 0) {
                    command('add_additional_item', 'Shipping, discounts and rounding', String(config.order.adjustment), '1');
                }
                command('set_total_vat', String(config.order.total));
                command('set_currency', config.order.currency);
                command('send', 'Order');
                orders[identity] = true;
            }
            processed.push(item.node);
            batches.push(batch);
            if (!record.appended) {
                record.appended = true;
                try { d.head.appendChild(record.script); } catch (ignored) { drop(record); }
            }
        });
    }
    function sync() {
        var api = nativeApi();
        if (api && api !== boundApi && typeof api.register === 'function') {
            boundApi = api;
            try { api.register('analytics', run, stop); } catch (ignored) { brokenApi = api; stop(); }
        }
        run();
    }
    // Legacy/alternate CMP adapter is used only when a native banner is neither present nor expected.
    w.jooimHeurekaConsent = function (value) { externalGranted = value === true; sync(); };
    w.jooimHeurekaConsent.jooimHcBound = true;
    w.addEventListener('jooim:analytics-consent', function (event) { w.jooimHeurekaConsent(event.detail === true); });
    w.addEventListener('joobox:consent-ready', sync);
    w.addEventListener('joobox:consent', sync);
    if (!domReady) { d.addEventListener('DOMContentLoaded', function () { domReady = true; sync(); }); }
    sync();
})(window, document);
