/* Aakar — shared front-end behaviour */
(function () {
  'use strict';

  // ── Custom cursor (pointer devices only) ──
  var dot = document.getElementById('cursorDot');
  var ring = document.getElementById('cursorRing');
  var finePointer = window.matchMedia('(pointer:fine)').matches;

  if (dot && ring && finePointer) {
    var mx = 0, my = 0, rx = 0, ry = 0;
    document.addEventListener('mousemove', function (e) {
      mx = e.clientX; my = e.clientY;
      dot.style.left = mx + 'px'; dot.style.top = my + 'px';
    });
    (function anim() {
      rx += (mx - rx) * 0.12; ry += (my - ry) * 0.12;
      ring.style.left = rx + 'px'; ring.style.top = ry + 'px';
      requestAnimationFrame(anim);
    })();
    var hoverTargets = 'a,button,.card,.service-cat-head,.list-item,.logo-cell,.pillar,.proj-tab,.team-mini,.person-card,.auth-tag,.client-logo';
    document.querySelectorAll(hoverTargets).forEach(function (el) {
      el.addEventListener('mouseenter', function () {
        ring.style.width = '52px'; ring.style.height = '52px';
        ring.style.borderColor = 'rgba(200,164,90,.85)';
        dot.style.transform = 'translate(-50%,-50%) scale(1.8)';
      });
      el.addEventListener('mouseleave', function () {
        ring.style.width = '36px'; ring.style.height = '36px';
        ring.style.borderColor = 'rgba(200,164,90,.5)';
        dot.style.transform = 'translate(-50%,-50%) scale(1)';
      });
    });
  } else if (dot && ring) {
    dot.style.display = 'none';
    ring.style.display = 'none';
  }

  // ── Scroll reveal ──
  var revealEls = document.querySelectorAll('.reveal');
  var revealAll = function () { revealEls.forEach(function (el) { el.classList.add('visible'); }); };

  if ('IntersectionObserver' in window) {
    var observer = new IntersectionObserver(function (entries) {
      entries.forEach(function (e) {
        if (e.isIntersecting) { e.target.classList.add('visible'); observer.unobserve(e.target); }
      });
    }, { threshold: 0.1, rootMargin: '0px 0px -5% 0px' });
    revealEls.forEach(function (el) { observer.observe(el); });
    // failsafe: never leave content hidden if the observer never fires for it
    setTimeout(revealAll, 2500);
  } else {
    revealAll();
  }

  // ── Nav background on scroll ──
  var nav = document.querySelector('nav');
  if (nav) {
    window.addEventListener('scroll', function () {
      nav.style.background = window.scrollY > 40 ? 'rgba(11,13,16,.99)' : 'rgba(11,13,16,.92)';
    });
  }

  // ── Mobile nav toggle ──
  var toggle = document.querySelector('.nav-toggle');
  var links = document.querySelector('.nav-links');
  if (toggle && links) {
    toggle.addEventListener('click', function () {
      var open = links.classList.toggle('open');
      toggle.classList.toggle('open', open);
      toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
    });
    links.querySelectorAll('a').forEach(function (a) {
      a.addEventListener('click', function () {
        links.classList.remove('open');
        toggle.classList.remove('open');
        toggle.setAttribute('aria-expanded', 'false');
      });
    });
  }

  // ── Service accordion (what-we-do) ──
  window.aakarToggleService = function (head) {
    var cat = head.closest('.service-cat');
    var isOpen = cat.classList.contains('open');
    document.querySelectorAll('.service-cat').forEach(function (c) { c.classList.remove('open'); });
    if (!isOpen) cat.classList.add('open');
  };

  // ── Project table tabs (clients-projects) ──
  window.aakarShowTab = function (id, btn) {
    document.querySelectorAll('.proj-content').forEach(function (t) { t.classList.remove('active'); });
    document.querySelectorAll('.proj-tab').forEach(function (b) { b.classList.remove('active'); });
    var target = document.getElementById('tab-' + id);
    if (target) target.classList.add('active');
    btn.classList.add('active');
  };
})();
