/**
 * Animazioni tipo Joomla JA / T3: reveal allo scroll + rispetto prefers-reduced-motion.
 * Usato su tutte le pagine PHP (footer) e su index.html statico.
 */
(function () {
  if (document.body.dataset.cedimAnimInited === "1") return;

  var mqReduce = window.matchMedia("(prefers-reduced-motion: reduce)");
  if (mqReduce.matches) {
    document.documentElement.classList.add("cedim-html--no-motion");
    document.body.dataset.cedimAnimInited = "1";
    return;
  }

  function pushUnique(list, el) {
    if (!el || el.closest("#redim-cookiehint-bottom")) return;
    if (list.indexOf(el) !== -1) return;
    list.push(el);
  }

  function addAll(list, sel, staggerStep) {
    var n = document.querySelectorAll(sel);
    for (var i = 0; i < n.length; i++) {
      if (staggerStep) {
        n[i].style.setProperty("--cedim-reveal-delay", String(i * staggerStep) + "s");
      }
      pushUnique(list, n[i]);
    }
  }

  var animTargets = [];

  addAll(animTargets, ".slider-content-inner > *", 0.07);
  addAll(animTargets, ".home-numero-banner-wrap", 0);
  addAll(animTargets, ".acm-features .feature-card", 0.06);
  addAll(animTargets, ".story-block", 0);
  addAll(animTargets, ".acm-features.style-2 > .container", 0);
  addAll(animTargets, ".acm-features.style-3 .features-item", 0.1);
  addAll(animTargets, ".section-inner.style1#ja-form > .container", 0);
  addAll(animTargets, ".stats-list > li", 0.09);
  addAll(animTargets, ".acm-hero .hero-content-inner", 0);
  addAll(animTargets, "main.page-main .page-inner-wrap > .row > div", 0.1);

  var footCols = document.querySelectorAll("#t3-footer .t3-footnav.row > div");
  for (var f = 0; f < footCols.length; f++) {
    footCols[f].style.setProperty("--cedim-reveal-delay", String(f * 0.08) + "s");
    pushUnique(animTargets, footCols[f]);
  }

  animTargets.forEach(function (el) {
    el.classList.add("cedim-animate");
  });

  if (!("IntersectionObserver" in window)) {
    animTargets.forEach(function (el) {
      el.classList.add("is-visible");
    });
    document.body.dataset.cedimAnimInited = "1";
    return;
  }

  var io = new IntersectionObserver(
    function (entries, obs) {
      entries.forEach(function (entry) {
        if (!entry.isIntersecting) return;
        entry.target.classList.add("is-visible");
        obs.unobserve(entry.target);
      });
    },
    { root: null, rootMargin: "0px 0px -7% 0px", threshold: 0.06 }
  );

  animTargets.forEach(function (el) {
    io.observe(el);
  });

  /** Statistiche home: numeri da 0 al valore quando `.stats-list` entra in vista. */
  (function initStatsCounters() {
    var root = document.querySelector(".uber-stats .stats-list");
    if (!root) return;

    var nodes = root.querySelectorAll(".stats-item-counter");
    if (!nodes.length) return;

    var items = [];
    for (var i = 0; i < nodes.length; i++) {
      var el = nodes[i];
      var target = parseInt(String(el.textContent || "").replace(/\D/g, ""), 10);
      if (isNaN(target)) target = 0;
      items.push({ el: el, target: target });
    }

    function easeOutQuart(t) {
      return 1 - Math.pow(1 - t, 4);
    }

    function animateOne(el, target, t0, delayMs, durationMs) {
      function step(ts) {
        if (ts < t0 + delayMs) {
          requestAnimationFrame(step);
          return;
        }
        var u = Math.min(1, (ts - t0 - delayMs) / durationMs);
        el.textContent = String(Math.round(target * easeOutQuart(u)));
        if (u < 1) requestAnimationFrame(step);
        else el.textContent = String(target);
      }
      requestAnimationFrame(step);
    }

    function run() {
      var t0 = performance.now();
      for (var j = 0; j < items.length; j++) {
        items[j].el.textContent = "0";
      }
      for (var k = 0; k < items.length; k++) {
        animateOne(items[k].el, items[k].target, t0, k * 95, 1250);
      }
    }

    if (!("IntersectionObserver" in window)) {
      return;
    }

    var obs = new IntersectionObserver(
      function (entries, o) {
        entries.forEach(function (entry) {
          if (!entry.isIntersecting) return;
          o.disconnect();
          run();
        });
      },
      { root: null, rootMargin: "0px 0px -6% 0px", threshold: 0.1 }
    );
    obs.observe(root);
  })();

  document.body.dataset.cedimAnimInited = "1";
})();
