(function () {
  var cedimBase =
    typeof window.CEDIM_BASE === "string" && window.CEDIM_BASE
      ? String(window.CEDIM_BASE).replace(/\/$/, "")
      : "";
  function cedimAbs(path) {
    if (!path || path.indexOf("//") === 0) return path;
    return cedimBase + path;
  }

  var toggle = document.getElementById("nav-toggle");
  var menu = document.getElementById("main-menu");
  var backdrop = document.getElementById("cedim-mobile-nav-backdrop");
  var navClose = document.getElementById("nav-close");

  function isMobileNav() {
    return window.matchMedia("(max-width: 991px)").matches;
  }

  function expandMobileSubmenus() {
    if (!isMobileNav()) return;
    document.querySelectorAll(".nav-level0 > li").forEach(function (li) {
      if (li.querySelector(".nav-child")) {
        li.classList.add("open");
      }
    });
  }

  function setMobileMenuOpen(open) {
    if (!menu || !toggle) return;
    menu.classList.toggle("is-open", !!open);
    if (open) {
      expandMobileSubmenus();
    }
    toggle.setAttribute("aria-expanded", open ? "true" : "false");
    if (isMobileNav()) {
      menu.setAttribute("aria-hidden", open ? "false" : "true");
    } else {
      menu.removeAttribute("aria-hidden");
    }
    document.body.classList.toggle("cedim-mobile-menu-open", !!open);
    if (backdrop) {
      if (open) {
        backdrop.removeAttribute("hidden");
      } else {
        backdrop.setAttribute("hidden", "");
      }
    }
  }

  if (toggle && menu) {
    toggle.addEventListener("click", function () {
      setMobileMenuOpen(!menu.classList.contains("is-open"));
    });
  }
  if (navClose) {
    navClose.addEventListener("click", function () {
      setMobileMenuOpen(false);
    });
  }
  if (backdrop) {
    backdrop.addEventListener("click", function () {
      setMobileMenuOpen(false);
    });
  }
  document.addEventListener("keydown", function (e) {
    if (e.key === "Escape" && menu && menu.classList.contains("is-open")) {
      setMobileMenuOpen(false);
    }
  });
  window.addEventListener("resize", function () {
    if (!isMobileNav() && menu && menu.classList.contains("is-open")) {
      setMobileMenuOpen(false);
    }
    if (menu && !isMobileNav()) {
      menu.removeAttribute("aria-hidden");
    } else if (menu && isMobileNav() && !menu.classList.contains("is-open")) {
      menu.setAttribute("aria-hidden", "true");
    }
  });

  if (menu && isMobileNav() && !menu.classList.contains("is-open")) {
    menu.setAttribute("aria-hidden", "true");
  }

  document.querySelectorAll(".nav-level0 > li").forEach(function (li) {
    var child = li.querySelector(".nav-child");
    var span = li.querySelector("span.sep");
    if (child && span) {
      span.addEventListener("click", function (e) {
        if (isMobileNav()) {
          e.preventDefault();
          li.classList.toggle("open");
        }
      });
    }
    var aTop = li.querySelector(":scope > a");
    if (child && aTop) {
      aTop.addEventListener("click", function (e) {
        if (!isMobileNav()) return;
        if (!li.classList.contains("open")) {
          e.preventDefault();
          li.classList.add("open");
        }
      });
    }
  });

  document.querySelectorAll(".nav-level0 > li > a").forEach(function (a) {
    var li = a.closest("li");
    if (!li || li.querySelector(".nav-child")) return;
    a.addEventListener("click", function () {
      if (isMobileNav()) setMobileMenuOpen(false);
    });
  });
  document.querySelectorAll(".t3-navbar .nav-child a").forEach(function (a) {
    a.addEventListener("click", function () {
      if (isMobileNav()) setMobileMenuOpen(false);
    });
  });

  var tabs = document.querySelectorAll(".nav-tabs a");
  var panes = document.querySelectorAll(".tab-pane");
  if (tabs.length && panes.length) {
    tabs.forEach(function (tab) {
      tab.addEventListener("click", function (e) {
        e.preventDefault();
        var name = tab.getAttribute("data-tab");
        tabs.forEach(function (t) {
          t.parentElement.classList.toggle("active", t === tab);
        });
        panes.forEach(function (p) {
          var show = p.getAttribute("data-pane") === name;
          p.classList.toggle("active", show);
          p.hidden = !show;
        });
      });
    });
  }

  var back = document.getElementById("back-to-top");
  if (back) {
    var backBtn = back.querySelector("button");
    function syncBackToTop() {
      if (window.scrollY > 320) back.classList.remove("hidden");
      else back.classList.add("hidden");
    }
    window.addEventListener("scroll", syncBackToTop, { passive: true });
    window.addEventListener("load", syncBackToTop);
    syncBackToTop();
    if (backBtn) {
      backBtn.addEventListener("click", function () {
        window.scrollTo({ top: 0, behavior: "smooth" });
      });
    }
  }

  var COOKIE_TTL_MS = 182 * 24 * 60 * 60 * 1000; /* 6 mesi (Linee guida cookie del Garante) */
  var COOKIE_KEY = "cedim_cookie_choice_v1";

  function hideCookie() {
    var el = document.getElementById("redim-cookiehint-bottom");
    if (el) el.style.display = "none";
  }

  function cookieChoiceIsFresh() {
    try {
      var raw = window.localStorage.getItem(COOKIE_KEY);
      if (!raw) return false;
      var parsed = JSON.parse(raw);
      if (!parsed || typeof parsed.ts !== "number") return false;
      return Date.now() - parsed.ts < COOKIE_TTL_MS;
    } catch (_err) {
      return false;
    }
  }

  function persistCookieChoice(choice) {
    try {
      window.localStorage.setItem(
        COOKIE_KEY,
        JSON.stringify({ choice: choice, ts: Date.now() })
      );
    } catch (_err) {
      // Ignore storage errors (private mode, blocked storage, etc.)
    }
  }

  function aggiornaConsensoGoogle(si) {
    if (typeof window.gtag !== "function") return;
    var v = si ? "granted" : "denied";
    window.gtag("consent", "update", { ad_storage: v, analytics_storage: v, ad_user_data: v, ad_personalization: "denied" });
  }

  /* riapre il banner (pulsante "Rivedi le tue scelte sui cookie" nella pagina privacy) */
  window.cedimRivediCookie = function () {
    var el = document.getElementById("redim-cookiehint-bottom");
    if (el) { el.style.display = ""; el.style.removeProperty("display"); }
  };

  if (cookieChoiceIsFresh()) {
    hideCookie();
  }
  var cOk = document.getElementById("cookiehintsubmit");
  var cNo = document.getElementById("cookiehintsubmitno");
  if (cOk) {
    cOk.addEventListener("click", function (e) {
      e.preventDefault();
      persistCookieChoice("accepted");
      aggiornaConsensoGoogle(true);
      hideCookie();
    });
  }
  if (cNo) {
    cNo.addEventListener("click", function (e) {
      e.preventDefault();
      persistCookieChoice("rejected");
      aggiornaConsensoGoogle(false);
      hideCookie();
    });
  }

  (function initHomeCardsCarousel() {
    var track = document.getElementById("cedim-home-cards-track");
    var dotsWrap = document.getElementById("cedim-home-cards-dots");
    if (!track || !dotsWrap) return;

    var cards = track.querySelectorAll(".feature-card");
    if (!cards.length) return;

    cards.forEach(function (_card, i) {
      var btn = document.createElement("button");
      btn.type = "button";
      btn.setAttribute("aria-label", "Vai al servizio " + (i + 1));
      if (i === 0) btn.classList.add("is-active");
      btn.addEventListener("click", function () {
        var card = cards[i];
        if (!card) return;
        track.scrollTo({
          left: card.offsetLeft,
          behavior: "smooth",
        });
      });
      dotsWrap.appendChild(btn);
    });

    function syncDots() {
      var idx = 0;
      var scrollLeft = track.scrollLeft;
      var max = track.scrollWidth - track.clientWidth;
      if (max <= 0) {
        idx = 0;
      } else {
        var ratio = scrollLeft / max;
        idx = Math.round(ratio * (cards.length - 1));
      }
      dotsWrap.querySelectorAll("button").forEach(function (btn, i) {
        btn.classList.toggle("is-active", i === idx);
      });
    }

    track.addEventListener("scroll", syncDots, { passive: true });
    window.addEventListener("resize", syncDots);
    syncDots();
  })();

  var formSection = document.getElementById("ja-form");
  if (
    formSection &&
    (window.location.hash === "#ja-form" || /[?&]contact=/.test(window.location.search))
  ) {
    window.setTimeout(function () {
      formSection.scrollIntoView({ behavior: "smooth", block: "start" });
    }, 120);
  }
})();
