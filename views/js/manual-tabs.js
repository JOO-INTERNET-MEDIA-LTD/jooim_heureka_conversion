/* Scoped progressive enhancement: all settings and documentation remain visible without JS. */
(function(d){
 'use strict';
 d.querySelectorAll('[data-manual-tabs]').forEach(function(root){
  if(root.dataset.manualBound)return;root.dataset.manualBound='1';
  var tabs=Array.from(root.querySelectorAll('[data-manual-tab]'));
  function activate(tab,focus){tabs.forEach(function(t){var active=t===tab;t.setAttribute('aria-selected',String(active));t.tabIndex=active?0:-1;var panel=d.getElementById(t.getAttribute('aria-controls'));if(panel)panel.hidden=!active;});if(focus)tab.focus();}
  tabs.forEach(function(tab,index){tab.addEventListener('click',function(e){e.preventDefault();activate(tab,false);});tab.addEventListener('keydown',function(e){var n=e.key==='Home'?0:e.key==='End'?tabs.length-1:e.key==='ArrowRight'?(index+1)%tabs.length:e.key==='ArrowLeft'?(index+tabs.length-1)%tabs.length:-1;if(n>=0){e.preventDefault();activate(tabs[n],true);}});});
  root.addEventListener('invalid',function(e){var panel=e.target.closest('[role=tabpanel]');var tab=panel&&tabs.find(function(t){return t.getAttribute('aria-controls')===panel.id;});if(tab)activate(tab,false);},true);
  if(tabs.length)activate(tabs[0],false);
 });
})(document);
