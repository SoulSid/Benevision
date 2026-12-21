/* Bene Vision — interactions : menu mobile, filtres, chargement progressif, lightbox */
(function () {
  'use strict';

  /* ---------- Menu mobile ---------- */
  var toggle = document.querySelector('.nav__toggle');
  var links = document.getElementById('nav-links');
  if (toggle && links) {
    toggle.addEventListener('click', function () {
      var open = links.classList.toggle('is-open');
      toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
    });
    links.querySelectorAll('a').forEach(function (a) {
      a.addEventListener('click', function () {
        links.classList.remove('is-open');
        toggle.setAttribute('aria-expanded', 'false');
      });
    });
  }

  /* ---------- Galerie (filtres + load more + lightbox) ---------- */
  var grid = document.getElementById('gallery-grid');
  if (!grid) return;

  var shots = Array.prototype.slice.call(grid.querySelectorAll('.shot'));
  var chips = Array.prototype.slice.call(document.querySelectorAll('#filter-chips .chip'));
  var countEl = document.getElementById('gallery-count');
  var loadMoreBtn = document.getElementById('load-more');
  var PAGE = 12;
  var STEP = 8;
  var state = { filter: 'tout', shown: PAGE };

  function matches(shot) {
    return state.filter === 'tout' || shot.getAttribute('data-cat') === state.filter;
  }

  function visibleShots() {
    return shots.filter(function (s) { return !s.classList.contains('is-hidden'); });
  }

  function apply() {
    var count = 0, revealed = 0;
    shots.forEach(function (s) {
      if (matches(s)) {
        count++;
        if (revealed < state.shown) { s.classList.remove('is-hidden'); revealed++; }
        else { s.classList.add('is-hidden'); }
      } else {
        s.classList.add('is-hidden');
      }
    });
    if (countEl) {
      var label = state.filter === 'tout' ? 'toutes catégories' : activeChipLabel();
      countEl.textContent = count + ' image' + (count > 1 ? 's' : '') + ' · ' + label;
    }
    if (loadMoreBtn) {
      if (revealed >= count) {
        loadMoreBtn.textContent = 'Fin de la sélection';
        loadMoreBtn.disabled = true;
        loadMoreBtn.style.opacity = '.5';
      } else {
        loadMoreBtn.textContent = "Charger plus d'images";
        loadMoreBtn.disabled = false;
        loadMoreBtn.style.opacity = '';
      }
    }
  }

  function activeChipLabel() {
    var on = document.querySelector('#filter-chips .chip.is-on');
    return on ? on.textContent.trim() : '';
  }

  chips.forEach(function (chip) {
    chip.addEventListener('click', function () {
      chips.forEach(function (c) { c.classList.remove('is-on'); });
      chip.classList.add('is-on');
      state.filter = chip.getAttribute('data-filter');
      state.shown = PAGE;
      apply();
    });
  });

  if (loadMoreBtn) {
    loadMoreBtn.addEventListener('click', function () {
      state.shown += STEP;
      apply();
    });
  }

  // Filtre initial via ancre (#slug) — depuis les liens de l'accueil.
  var hash = decodeURIComponent((location.hash || '').replace('#', ''));
  if (hash) {
    var target = chips.filter(function (c) { return c.getAttribute('data-filter') === hash; })[0];
    if (target) { target.click(); }
  }

  if (chips.length) { apply(); } else if (loadMoreBtn) { apply(); }

  /* ---------- Lightbox ---------- */
  var lb = document.getElementById('lightbox');
  if (!lb) return;
  var lbImg = document.getElementById('lb-img');
  var lbCap = document.getElementById('lb-cap');
  var current = -1;
  var pool = [];

  function openAt(shot) {
    pool = visibleShots();
    current = pool.indexOf(shot);
    show();
    lb.classList.add('is-open');
    lb.setAttribute('aria-hidden', 'false');
    document.body.style.overflow = 'hidden';
  }
  function show() {
    if (current < 0 || !pool[current]) return;
    var s = pool[current];
    lbImg.src = s.getAttribute('data-full');
    lbImg.alt = s.getAttribute('data-caption') || '';
    var cap = s.getAttribute('data-caption') || '';
    var cat = s.getAttribute('data-catname') || '';
    lbCap.textContent = cat ? (cap + ' — ' + cat) : cap;
  }
  function step(d) {
    if (!pool.length) return;
    current = (current + d + pool.length) % pool.length;
    show();
  }
  function close() {
    lb.classList.remove('is-open');
    lb.setAttribute('aria-hidden', 'true');
    document.body.style.overflow = '';
  }

  shots.forEach(function (s) {
    s.addEventListener('click', function () { openAt(s); });
  });
  document.getElementById('lb-close').addEventListener('click', close);
  document.getElementById('lb-prev').addEventListener('click', function (e) { e.stopPropagation(); step(-1); });
  document.getElementById('lb-next').addEventListener('click', function (e) { e.stopPropagation(); step(1); });
  lb.addEventListener('click', function (e) { if (e.target === lb) close(); });
  document.addEventListener('keydown', function (e) {
    if (!lb.classList.contains('is-open')) return;
    if (e.key === 'Escape') close();
    else if (e.key === 'ArrowRight') step(1);
    else if (e.key === 'ArrowLeft') step(-1);
  });
})();
