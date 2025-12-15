(function () {
  function bindFaqAccordions(root) {
    (root || document).querySelectorAll('.faq-accordion').forEach(function (acc) {
      if (acc.__faqBound) return;
      acc.__faqBound = true;

      // Setup ARIA
      acc.querySelectorAll('.faq-item').forEach(function (item, i) {
        const q = item.querySelector('.faq-question');
        const a = item.querySelector('.faq-answer');
        if (!q || !a) return;
        const id = a.id || ('faq-ans-' + Date.now() + '-' + i);
        a.id = id;
        q.setAttribute('role', 'button');
        q.setAttribute('tabindex', '0');
        q.setAttribute('aria-controls', id);
        q.setAttribute('aria-expanded', item.classList.contains('active') ? 'true' : 'false');
      });

      // Click to toggle
      acc.addEventListener('click', function (e) {
        const q = e.target.closest('.faq-question, .faq-item');
        if (!q || !acc.contains(q)) return;

        // prevent toggling when clicking interactive stuff inside the answer
        if (e.target.closest('.faq-answer a, .faq-answer button, .faq-answer input, .faq-answer textarea')) return;

        const item = q.closest('.faq-item');
        if (!item) return;

        // toggle this item
        const isOpen = item.classList.toggle('active');
        const qEl = item.querySelector('.faq-question');
        if (qEl) qEl.setAttribute('aria-expanded', isOpen ? 'true' : 'false');

        // close siblings
        acc.querySelectorAll('.faq-item.active').forEach(function (open) {
          if (open !== item) {
            open.classList.remove('active');
            const oq = open.querySelector('.faq-question');
            if (oq) oq.setAttribute('aria-expanded', 'false');
          }
        });
      });

      // Keyboard: Enter/Space
      acc.addEventListener('keydown', function (e) {
        const q = e.target.closest('.faq-question');
        if (!q || !acc.contains(q)) return;
        if (e.key === 'Enter' || e.key === ' ') {
          e.preventDefault();
          q.click();
        }
      });
    });
  }

  // DOM ready
  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', function () { bindFaqAccordions(document); });
  } else {
    bindFaqAccordions(document);
  }

  // Elementor renders
  if (window.jQuery && window.elementorFrontend) {
    jQuery(window).on('elementor/frontend/init', function () {
      elementorFrontend.hooks.addAction('frontend/element_ready/global', function ($scope) {
        bindFaqAccordions($scope[0]);
      });
    });
  }
})();







/* Tiny, dependency-free slider for Section 7 */
(function () {
  "use strict";

  function initSection7(container, opts) {
    const settings = Object.assign({
      autoplay: true,
      delay: 3000,
      speed: 600,
      pauseOnHover: true
    }, opts || {});

    // Build a track wrapper around existing slides
    const children = Array.from(container.children);
    const track = document.createElement('div');
    track.className = 'section-7-track';
    children.forEach(el => track.appendChild(el));
    container.appendChild(track);

    const total = children.length;
    let index = 0;
    let timer = null;
    let isDown = false, startX = 0, deltaX = 0;

    // Dots host
    const dotsHost =
      (container.nextElementSibling && container.nextElementSibling.classList.contains('section-7-slider-dots'))
        ? container.nextElementSibling
        : (container.parentElement && container.parentElement.querySelector('.section-7-slider-dots'));

    // Create dots
    const dots = [];
    if (dotsHost) {
      dotsHost.innerHTML = '';
      for (let i = 0; i < total; i++) {
        const b = document.createElement('button');
        b.className = 'section-7-dot';
        b.type = 'button';
        b.setAttribute('aria-label', 'Go to slide ' + (i + 1));
        b.addEventListener('click', () => goTo(i));
        dotsHost.appendChild(b);
        dots.push(b);
      }
    }

    function setActiveDot(i) {
      dots.forEach((b, j) => {
        b.classList.toggle('is-active', j === i);
        b.setAttribute('aria-current', j === i ? 'true' : 'false');
      });
    }

    function applyTransform(percent, animate = true) {
      track.style.transition = animate ? `transform ${settings.speed}ms ease` : 'none';
      track.style.transform = `translateX(${percent}%)`;
    }

    function goTo(i, animate = true) {
      index = (i + total) % total;
      applyTransform(-index * 100, animate);
      setActiveDot(index);
    }
    function next() { goTo(index + 1); }
    function prev() { goTo(index - 1); }

    // Autoplay
    function start() {
      if (!settings.autoplay || total < 2) return;
      stop();
      timer = setInterval(next, settings.delay);
    }
    function stop() { if (timer) { clearInterval(timer); timer = null; } }

    if (settings.pauseOnHover) {
      container.addEventListener('mouseenter', stop);
      container.addEventListener('mouseleave', start);
    }

    // Swipe
    function onDown(e) {
      isDown = true;
      startX = (e.touches ? e.touches[0].clientX : e.clientX);
      deltaX = 0;
      track.style.transition = 'none';
      stop();
    }
    function onMove(e) {
      if (!isDown) return;
      const x = (e.touches ? e.touches[0].clientX : e.clientX);
      deltaX = x - startX;
      const width = container.clientWidth || 1;
      const dxPercent = (deltaX / width) * 100;
      applyTransform((-index * 100) + dxPercent, false);
    }
    function onUp() {
      if (!isDown) return;
      isDown = false;
      const width = container.clientWidth || 1;
      const threshold = Math.min(80, Math.max(40, width * 0.12)); // 12% width
      if (Math.abs(deltaX) > threshold) {
        deltaX < 0 ? next() : prev();
      } else {
        goTo(index);
      }
      start();
    }

    container.addEventListener('pointerdown', onDown);
    container.addEventListener('pointermove', onMove);
    container.addEventListener('pointerup', onUp);
    container.addEventListener('pointerleave', onUp);
    container.addEventListener('touchstart', onDown, { passive: true });
    container.addEventListener('touchmove', onMove, { passive: true });
    container.addEventListener('touchend', onUp);

    // Optional external arrows
    const wrap = container.closest('.section-7-wrap') || container.parentElement;
    const prevBtn = wrap && wrap.querySelector('.section-7-prev');
    const nextBtn = wrap && wrap.querySelector('.section-7-next');
    if (prevBtn) prevBtn.addEventListener('click', prev);
    if (nextBtn) nextBtn.addEventListener('click', next);

    // Init
    goTo(0, false);
    start();

    return { next, prev, goTo };
  }

  // Run on normal page load
  function boot(scope) {
    (scope || document).querySelectorAll('.section-7-slider').forEach(el => {
      if (!el.__section7_init) {
        el.__section7_init = true;
        initSection7(el, { autoplay: true, delay: 5000, speed: 600, pauseOnHover: true });
      }
    });
  }

  document.addEventListener('DOMContentLoaded', () => boot());

  // Elementor compatibility (if widget is loaded via AJAX)
  if (window.elementorFrontend && window.elementorFrontend.hooks) {
    const cb = (scope) => boot(scope[0] || document);
    elementorFrontend.hooks.addAction('frontend/element_ready/shortcode.default', cb);
    elementorFrontend.hooks.addAction('frontend/element_ready/html.default', cb);
  }
})();



