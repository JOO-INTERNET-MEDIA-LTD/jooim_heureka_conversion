/* Run from the module root with JavaScriptCore: jsc tests/tracking.js */
'use strict';
var checks = 0;
function check(ok, message) { checks++; if (!ok) { throw new Error(message); } }
function fixture(configs, initial, loading) {
    var listeners = {}, domListeners = {}, scripts = [], calls = [];
    var nodes = configs.map(function (config) { return {textContent: typeof config === 'string' ? config : JSON.stringify(config)}; });
    var state = {
        window: { jooimAnalyticsConsent: initial, addEventListener: function (name, callback) { listeners[name] = callback; } },
        document: { readyState: loading ? 'loading' : 'complete', querySelectorAll: function () { return nodes; },
            head: { appendChild: function (script) { scripts.push(script); } },
            createElement: function () { return {}; },
            addEventListener: function (name, callback) { domListeners[name] = callback; } },
        scripts: scripts, calls: calls,
        event: function (value) { listeners['jooim:analytics-consent']({detail: value}); },
        ready: function () { domListeners.DOMContentLoaded(); }
    };
    state.window.heureka = function () { calls.push(Array.prototype.slice.call(arguments)); };
    return state;
}
function execute(state) { window = state.window; document = state.document; load('views/js/tracking.js'); }
var window, document;
var product = {market:'sk',page:'product_detail'};
var order = {market:'cz',page:'thank_you',shop:1,publicKey:'public-measurement-id',order:{orderId:'123',
    items:[{id:'42_7',name:'Product " & <test>',price:12,quantity:2}],adjustment:-4,total:20,currency:'CZK'}};
var denied = fixture([product,order],false);execute(denied);
check(denied.scripts.length===0 && denied.calls.length===0,'no SDK or queue before consent');
denied.event('true');check(denied.scripts.length===0,'string consent is not permission');
denied.event(true);
check(denied.scripts.length===2,'both SDK pages after consent');
check(denied.scripts[0].src==='https://www.heureka.sk/ocm/sdk.js?version=2&page=product_detail','SK product endpoint');
check(denied.scripts[1].src==='https://www.heureka.cz/ocm/sdk.js?version=2&page=thank_you','CZ purchase endpoint');
check(denied.calls[0][0]==='authenticate','authentication queued first');
check(denied.calls[1][0]==='set_order_id' && denied.calls[1][1]==='123','stable order identity');
check(denied.calls[2][0]==='add_product' && denied.calls[2][1]==='42_7','feed item ID');
check(denied.calls[2][2]==='Product " & <test>','product name remains data');
check(denied.calls[3][0]==='add_additional_item' && denied.calls[3][2]==='-4','negative discount additional item');
check(denied.calls[4][0]==='set_total_vat' && denied.calls[4][1]==='20','order total');
check(denied.calls[5][0]==='set_currency' && denied.calls[5][1]==='CZK','order currency');
check(denied.calls[denied.calls.length-1][0]==='send','send is last');
var count=denied.calls.length;denied.event(true);
check(denied.calls.length===count && denied.scripts.length===2,'repeated grant does not duplicate');
denied.event(false);denied.event(true);
check(denied.calls.length===count,'revoke and regrant do not duplicate');
execute(denied);check(denied.calls.length===count,'script re-execution is guarded');
var duplicated=fixture([order,order],true);execute(duplicated);
check(duplicated.scripts.length===1 && duplicated.calls.filter(function(c){return c[0]==='send';}).length===1,'duplicate DOM payload suppressed');
var delayed=fixture([product],true,true);execute(delayed);
check(delayed.scripts.length===0,'waits for DOM');delayed.ready();check(delayed.scripts.length===1,'initial grant after DOM ready');
var revoked=fixture([product],false,true);execute(revoked);revoked.window.jooimHeurekaConsent(false);revoked.ready();
check(revoked.scripts.length===0,'revocation blocks later processing');
var invalid=fixture(['{broken',{market:'attacker.invalid',page:'product_detail'},{market:'sk',page:'../escape'}],true);execute(invalid);
check(invalid.scripts.length===0,'malformed data and invalid endpoints fail closed');
var noConsent=fixture([product],undefined);execute(noConsent);check(noConsent.scripts.length===0,'missing CMP defaults to denied');
var bridged=fixture([product],true);
var actual=false;
bridged.window.JooboxConsent={version:'2.0',allowed:function(category){return category==='analytics'&&actual;}};
execute(bridged);check(bridged.scripts.length===0,'Joobox denial overrides legacy grant');
actual=true;bridged.window.jooimHeurekaConsent(false);check(bridged.scripts.length===1,'Joobox grant overrides legacy denial');
var waiting=fixture([Object.assign({cmpExpected:true},product)],true);execute(waiting);check(waiting.scripts.length===0,'Missing active CMP fails closed');
print('Passed '+checks+' isolated JavaScript checks.');
