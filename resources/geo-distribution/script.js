/* ==========================================================================
   Our Geographic Distribution — behaviour
   - draws the dot maps from map-data.js
   - places the pins and their "Location Name" tooltips
   - World / India tab switch (click + arrow keys)
   - keeps the desktop canvas and pin sizes in step with the viewport
   ========================================================================== */
(function () {
  "use strict";

  var DATA = window.GEO_MAP_DATA;
  var section = document.querySelector(".geo");
  if (!DATA || !section) return;

  var SVG_NS = "http://www.w3.org/2000/svg";
  var DESIGN_WIDTH = 1440;       // desktop frame width
  var PLACEHOLDER_NAME = "Location Name";

  /* Pin box in Figma is 16 × 26; the glyph tip sits at (6.5, 25) inside it.
     India pins are the same component scaled to 13.8 × 22.4 (0.8625). */
  var PIN_TIP = { x: 6.5, y: 25 };
  var PIN_SCALE = { world: 1, india: 0.8625 };

  function parseDots(str) {
    return str.trim().split(/\s+/).map(function (pair) {
      var p = pair.split(",");
      return [parseFloat(p[0]), parseFloat(p[1])];
    });
  }

  /* ---------- dot maps ---------- */
  function buildSvg(width, height) {
    var svg = document.createElementNS(SVG_NS, "svg");
    svg.setAttribute("class", "geo__map-svg");
    svg.setAttribute("viewBox", "0 0 " + width + " " + height);
    /* "none" lets the mobile world map stretch exactly like the design does */
    svg.setAttribute("preserveAspectRatio", "none");
    svg.setAttribute("aria-hidden", "true");
    svg.setAttribute("focusable", "false");
    return svg;
  }

  function circlesMarkup(dots, r, isSmall, smallR) {
    var out = "";
    for (var i = 0; i < dots.length; i++) {
      var cx = dots[i][0], cy = dots[i][1];
      var radius = isSmall && isSmall(cx, cy) ? smallR : r;
      out += '<circle cx="' + cx + '" cy="' + cy + '" r="' + radius + '"/>';
    }
    return out;
  }

  function drawWorld(el) {
    var d = DATA.world;
    var svg = buildSvg(d.width, d.height);
    var markup = "";
    Object.keys(d.dots).forEach(function (color) {
      markup += '<g fill="' + color + '">' +
        circlesMarkup(parseDots(d.dots[color]), d.dotRadius) + "</g>";
    });
    svg.innerHTML = markup;
    el.appendChild(svg);
  }

  function drawIndia(el) {
    var d = DATA.india;
    var svg = buildSvg(d.width, d.height);
    /* Dots sit on a 7.43 grid; island dots fall between rows and are smaller. */
    var step = 7.43, originY = 30.7;
    function offGrid(cx, cy) {
      var row = (cy - originY) / step;
      return Math.abs(row - Math.round(row)) > 0.15;
    }
    svg.innerHTML = '<g fill="' + d.dotColor + '">' +
      circlesMarkup(parseDots(d.dots), d.dotRadius, offGrid, d.smallDotRadius) + "</g>";
    el.appendChild(svg);
  }

  /* ---------- pins ---------- */
  function createPin(pin, mapKey, frame) {
    var scale = PIN_SCALE[mapKey];
    var tipX = pin.x + PIN_TIP.x * scale;
    var tipY = pin.y + PIN_TIP.y * scale;
    var name = pin.name || PLACEHOLDER_NAME;
    var type = pin.type || "distribution";

    var btn = document.createElement("button");
    btn.type = "button";
    btn.className = "geo-pin geo-pin--" + type;
    btn.style.setProperty("--x", (tipX / frame.width * 100).toFixed(4) + "%");
    btn.style.setProperty("--y", (tipY / frame.height * 100).toFixed(4) + "%");
    btn.setAttribute("aria-label", name);
    btn.dataset.pinScale = scale;

    btn.innerHTML =
      '<svg class="geo-pin__glyph" aria-hidden="true" focusable="false"><use href="#geo-pin-glyph"/></svg>' +
      '<span class="geo-pin__tip" role="tooltip"></span>';
    btn.querySelector(".geo-pin__tip").textContent = name;
    return btn;
  }

  function drawPins(el, mapKey) {
    var d = DATA[mapKey];
    var frag = document.createDocumentFragment();
    d.pins.forEach(function (pin) {
      frag.appendChild(createPin(pin, mapKey, d));
    });
    el.appendChild(frag);
  }

  var maps = Array.prototype.slice.call(section.querySelectorAll("[data-map]"));
  maps.forEach(function (el) {
    var key = el.getAttribute("data-map");
    if (key === "world") drawWorld(el); else drawIndia(el);
    drawPins(el, key);
  });

  /* ---------- sizing ---------- */
  function updateSizes() {
    /* Desktop: scale the 1440 canvas down below 1440px wide */
    section.querySelectorAll(".geo__stage").forEach(function (stage) {
      var k = Math.min(1, stage.clientWidth / DESIGN_WIDTH);
      stage.style.setProperty("--k", k.toFixed(5));
    });

    /* Pins: size relative to the rendered map width (offsetWidth ignores transforms) */
    maps.forEach(function (el) {
      var key = el.getAttribute("data-map");
      var w = el.offsetWidth;
      if (!w) return;
      var s = (w / DATA[key].width) * PIN_SCALE[key];
      el.style.setProperty("--s", s.toFixed(4));
      el.querySelectorAll(".geo-pin").forEach(function (p) {
        p.style.setProperty("--s", s.toFixed(4));
      });
    });
  }

  if ("ResizeObserver" in window) {
    var ro = new ResizeObserver(updateSizes);
    ro.observe(section);
  } else {
    window.addEventListener("resize", updateSizes);
  }

  /* ---------- tooltips: flip to the left when they would leave the screen ---------- */
  function placeTip(pin) {
    pin.classList.remove("is-flipped");
    var tip = pin.querySelector(".geo-pin__tip");
    var pinBox = pin.getBoundingClientRect();
    /* tooltip size is unaffected by its hidden state */
    var needed = tip.offsetWidth + 30;
    var limit = document.documentElement.clientWidth - 8;
    if (pinBox.left + needed > limit) pin.classList.add("is-flipped");
  }

  function closeAll(except) {
    section.querySelectorAll(".geo-pin.is-open").forEach(function (p) {
      if (p !== except) {
        p.classList.remove("is-open");
        p.setAttribute("aria-expanded", "false");
      }
    });
  }

  section.addEventListener("mouseover", function (e) {
    var pin = e.target.closest(".geo-pin");
    if (pin) placeTip(pin);
  });
  section.addEventListener("focusin", function (e) {
    var pin = e.target.closest(".geo-pin");
    if (pin) placeTip(pin);
  });

  /* Tap / click toggles the tooltip (touch screens have no hover) */
  section.addEventListener("click", function (e) {
    var pin = e.target.closest(".geo-pin");
    if (!pin) { closeAll(); return; }
    var open = !pin.classList.contains("is-open");
    closeAll(pin);
    if (open) placeTip(pin);
    pin.classList.toggle("is-open", open);
    pin.setAttribute("aria-expanded", String(open));
  });
  document.addEventListener("click", function (e) {
    if (!section.contains(e.target)) closeAll();
  });
  document.addEventListener("keydown", function (e) {
    if (e.key === "Escape") closeAll();
  });

  /* ---------- World / India tabs ---------- */
  var tabs = Array.prototype.slice.call(section.querySelectorAll('[role="tab"]'));

  function selectTab(tab, focus) {
    tabs.forEach(function (t) {
      var on = t === tab;
      var panel = document.getElementById(t.getAttribute("aria-controls"));
      t.setAttribute("aria-selected", String(on));
      t.tabIndex = on ? 0 : -1;
      if (on) {
        if (panel.hidden) {
          panel.hidden = false;
          panel.classList.remove("is-entering");
          void panel.offsetWidth;          // restart the fade
          panel.classList.add("is-entering");
        }
      } else {
        panel.hidden = true;
      }
    });
    section.setAttribute("data-view", tab.id === "geo-tab-india" ? "india" : "world");
    closeAll();
    updateSizes();
    if (focus) tab.focus();
  }

  tabs.forEach(function (tab, i) {
    tab.addEventListener("click", function () { selectTab(tab); });
    tab.addEventListener("keydown", function (e) {
      var next = null;
      if (e.key === "ArrowRight" || e.key === "ArrowDown") next = tabs[(i + 1) % tabs.length];
      if (e.key === "ArrowLeft" || e.key === "ArrowUp") next = tabs[(i - 1 + tabs.length) % tabs.length];
      if (e.key === "Home") next = tabs[0];
      if (e.key === "End") next = tabs[tabs.length - 1];
      if (next) { e.preventDefault(); selectTab(next, true); }
    });
  });

  section.setAttribute("data-view", "world");
  updateSizes();
})();
