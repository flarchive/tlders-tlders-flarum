/*
 * TLDers Domain Prices: loads the TLDers widget script and re-runs it when
 * Flarum (a single-page app) renders new [tlders] placeholders.
 * Plain JavaScript, no build step.
 */
(function () {
  'use strict';

  var SRC = 'https://www.tlders.com/embed.js';
  var pending = false;

  function load() {
    pending = false;
    if (!document.querySelector('[data-tlders]:not([data-tlders-ready])')) return;
    // embed.js initialises on load, so a fresh script tag picks up new placeholders.
    var s = document.createElement('script');
    s.async = true;
    s.src = SRC;
    s.onload = function () { s.remove(); };
    document.head.appendChild(s);
  }

  function schedule() {
    if (pending) return;
    pending = true;
    setTimeout(load, 150);
  }

  function start() {
    schedule();
    new MutationObserver(schedule).observe(document.body, { childList: true, subtree: true });
  }

  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', start);
  else start();
})();
