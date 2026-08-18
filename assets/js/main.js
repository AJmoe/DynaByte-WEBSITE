/* DynaByte site behaviour: mobile nav, mobile dropdown, contact form. */
(function () {
  'use strict';

  var MOBILE_BREAKPOINT = 940;

  // ---- Mobile nav toggle (small popover under the icon, not a full-screen panel) ----
  var toggle = document.getElementById('navToggle');
  var navMain = document.querySelector('.nav-main');

  function closeNav() {
    document.body.classList.remove('nav-open');
    if (toggle) toggle.setAttribute('aria-expanded', 'false');
  }

  if (toggle) {
    toggle.addEventListener('click', function (e) {
      e.stopPropagation();
      var open = document.body.classList.toggle('nav-open');
      toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
    });
  }

  // Click outside the popover closes it.
  document.addEventListener('click', function (e) {
    if (!document.body.classList.contains('nav-open')) return;
    if (navMain && (navMain.contains(e.target) || (toggle && toggle.contains(e.target)))) return;
    closeNav();
  });

  // Escape closes it.
  document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape') closeNav();
  });

  // Resizing past the mobile breakpoint closes it (avoids a stuck popover).
  window.addEventListener('resize', function () {
    if (window.innerWidth >= MOBILE_BREAKPOINT) closeNav();
  });

  // ---- Solutions dropdown: click-to-toggle on mobile, hover on desktop ----
  window.dyToggleDropdown = function (event, link) {
    if (window.innerWidth >= MOBILE_BREAKPOINT) {
      return true; // desktop: hover handles it, let the click navigate
    }
    event.preventDefault();
    var li = link.closest('li');
    li.classList.toggle('dropdown-open');
    return false;
  };

  // ---- Theme toggle ----
  var themeToggle = document.getElementById('themeToggle');
  if (themeToggle) {
    themeToggle.addEventListener('click', function () {
      var root = document.documentElement;
      var current = root.getAttribute('data-theme');
      var isDark = current
        ? current === 'dark'
        : window.matchMedia('(prefers-color-scheme: dark)').matches;
      var next = isDark ? 'light' : 'dark';
      root.setAttribute('data-theme', next);
      try { localStorage.setItem('dy-theme', next); } catch (e) {}
    });
  }

  // ---- Header glass-on-scroll ----
  var header = document.querySelector('.site-header');
  if (header) {
    var onScroll = function () {
      header.classList.toggle('scrolled', window.scrollY > 8);
    };
    onScroll();
    window.addEventListener('scroll', onScroll, { passive: true });
  }

  // ---- Scroll-triggered reveal ----
  var revealEls = document.querySelectorAll('.reveal');
  if (revealEls.length) {
    if ('IntersectionObserver' in window) {
      var io = new IntersectionObserver(function (entries) {
        entries.forEach(function (entry) {
          if (entry.isIntersecting) {
            entry.target.classList.add('is-visible');
            io.unobserve(entry.target);
          }
        });
      }, { threshold: 0.01, rootMargin: '0px 0px -10px 0px' });
      revealEls.forEach(function (el) { io.observe(el); });
    } else {
      revealEls.forEach(function (el) { el.classList.add('is-visible'); });
    }
  }

  // ---- Slideshow ----
  var prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  document.querySelectorAll('[data-slideshow]').forEach(function (root) {
    var track = root.querySelector('.slideshow-track');
    var slides = Array.prototype.slice.call(root.querySelectorAll('.slide'));
    var dots = Array.prototype.slice.call(root.querySelectorAll('.dot'));
    var prevBtn = root.querySelector('.slide-nav.prev');
    var nextBtn = root.querySelector('.slide-nav.next');
    var index = 0;
    var timer = null;
    var AUTOPLAY_MS = 6000;

    function goTo(next) {
      index = (next + slides.length) % slides.length;
      track.style.transform = 'translateX(-' + (index * 100) + '%)';
      slides.forEach(function (slide, i) {
        var active = i === index;
        slide.classList.toggle('is-active', active);
        slide.setAttribute('aria-hidden', active ? 'false' : 'true');
      });
      dots.forEach(function (dot, i) {
        dot.classList.toggle('is-active', i === index);
      });
    }

    function stopAutoplay() {
      if (timer) { clearInterval(timer); timer = null; }
    }

    function startAutoplay() {
      if (prefersReducedMotion || slides.length < 2) return;
      stopAutoplay();
      timer = setInterval(function () { goTo(index + 1); }, AUTOPLAY_MS);
    }

    if (prevBtn) prevBtn.addEventListener('click', function () { goTo(index - 1); startAutoplay(); });
    if (nextBtn) nextBtn.addEventListener('click', function () { goTo(index + 1); startAutoplay(); });
    dots.forEach(function (dot, i) {
      dot.addEventListener('click', function () { goTo(i); startAutoplay(); });
    });

    root.addEventListener('keydown', function (e) {
      if (e.key === 'ArrowLeft') { goTo(index - 1); startAutoplay(); }
      if (e.key === 'ArrowRight') { goTo(index + 1); startAutoplay(); }
    });

    // Pause on hover/focus so a reader isn't fighting an autoplaying gallery.
    root.addEventListener('mouseenter', stopAutoplay);
    root.addEventListener('mouseleave', startAutoplay);
    root.addEventListener('focusin', stopAutoplay);
    root.addEventListener('focusout', startAutoplay);

    goTo(0);
    startAutoplay();
  });

  // ---- Contact form ----
  var form = document.getElementById('consultationForm');
  if (form) {
    form.addEventListener('submit', function (e) {
      e.preventDefault();
      var statusBox = document.getElementById('formStatus');
      var submitBtn = form.querySelector('button[type="submit"]');
      var originalLabel = submitBtn.textContent;

      submitBtn.disabled = true;
      submitBtn.textContent = 'Sending…';

      fetch('contact-handler.php', {
        method: 'POST',
        body: new FormData(form),
        headers: { 'X-Requested-With': 'XMLHttpRequest' }
      })
        .then(function (res) { return res.json(); })
        .then(function (data) {
          statusBox.style.display = 'block';
          if (data.ok) {
            statusBox.className = 'form-status ok';
            statusBox.textContent = data.message;
            form.reset();
          } else {
            statusBox.className = 'form-status err';
            statusBox.textContent = data.message;
          }
        })
        .catch(function () {
          statusBox.style.display = 'block';
          statusBox.className = 'form-status err';
          statusBox.textContent = 'Something went wrong sending this. Please email info@dynabyte.co.bw or call us directly instead.';
        })
        .finally(function () {
          submitBtn.disabled = false;
          submitBtn.textContent = originalLabel;
        });
    });
  }
})();
