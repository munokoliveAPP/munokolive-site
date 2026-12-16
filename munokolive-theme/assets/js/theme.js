(function () {
  'use strict';

  /* Marque le document : les animations ne s'activent que si le JavaScript tourne */
  document.documentElement.classList.add('js-reveal');

  /* Barre de progression de lecture */
  var progress = document.querySelector('.mk-progress');
  if (progress) {
    var updateProgress = function () {
      var h = document.documentElement.scrollHeight - window.innerHeight;
      var p = h > 0 ? window.scrollY / h : 0;
      progress.style.transform = 'scaleX(' + Math.min(1, Math.max(0, p)) + ')';
    };
    updateProgress();
    window.addEventListener('scroll', updateProgress, { passive: true });
    window.addEventListener('resize', updateProgress);
  }

  /* Sticky header shadow */
  var header = document.querySelector('.site-header');
  if (header) {
    var onScroll = function () {
      header.classList.toggle('is-stuck', window.scrollY > 12);
    };
    onScroll();
    window.addEventListener('scroll', onScroll, { passive: true });
  }

  /* Mobile navigation */
  var toggle = document.querySelector('.nav-toggle');
  if (toggle) {
    toggle.addEventListener('click', function () {
      var open = document.body.classList.toggle('nav-open');
      toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
    });
    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape' && document.body.classList.contains('nav-open')) {
        document.body.classList.remove('nav-open');
        toggle.setAttribute('aria-expanded', 'false');
      }
    });
  }

  /* Accordion menus on mobile */
  document.querySelectorAll('.nav-drawer .menu-item-has-children > a').forEach(function (link) {
    link.addEventListener('click', function (e) {
      if (window.matchMedia('(max-width: 1080px)').matches) {
        e.preventDefault();
        link.parentElement.classList.toggle('open');
      }
    });
  });

  /* Reveal on scroll */
  var items = document.querySelectorAll('[data-reveal]');
  if ('IntersectionObserver' in window && items.length) {
    var io = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        if (entry.isIntersecting) {
          var el = entry.target;
          var delay = parseInt(el.getAttribute('data-delay') || '0', 10);
          setTimeout(function () { el.classList.add('is-visible'); }, delay);
          io.unobserve(el);
        }
      });
    }, { threshold: 0.12, rootMargin: '0px 0px -60px 0px' });
    items.forEach(function (el) { io.observe(el); });
  } else {
    items.forEach(function (el) { el.classList.add('is-visible'); });
  }

  /* Animated counters */
  var counters = document.querySelectorAll('[data-count]');
  if ('IntersectionObserver' in window && counters.length) {
    var co = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        if (!entry.isIntersecting) return;
        var el = entry.target;
        var target = parseFloat(el.getAttribute('data-count')) || 0;
        var suffix = el.getAttribute('data-suffix') || '';
        var start = performance.now();
        var dur = 1400;
        var step = function (now) {
          var p = Math.min((now - start) / dur, 1);
          var eased = 1 - Math.pow(1 - p, 3);
          el.textContent = Math.round(target * eased) + suffix;
          if (p < 1) requestAnimationFrame(step);
        };
        requestAnimationFrame(step);
        co.unobserve(el);
      });
    }, { threshold: 0.5 });
    counters.forEach(function (el) { co.observe(el); });
  }

  /* Gallery lightbox */
  var trigger = document.querySelectorAll('[data-lightbox]');
  if (trigger.length) {
    var overlay = document.createElement('div');
    overlay.style.cssText = 'position:fixed;inset:0;z-index:9999;background:rgba(7,19,36,.94);display:none;place-items:center;padding:4vw;cursor:zoom-out';
    var img = document.createElement('img');
    img.style.cssText = 'max-width:100%;max-height:90vh;border-radius:12px;box-shadow:0 30px 80px rgba(0,0,0,.6)';
    overlay.appendChild(img);
    document.body.appendChild(overlay);
    overlay.addEventListener('click', function () { overlay.style.display = 'none'; });
    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape') overlay.style.display = 'none';
    });
    trigger.forEach(function (el) {
      el.addEventListener('click', function (e) {
        e.preventDefault();
        img.src = el.getAttribute('href') || el.getAttribute('src');
        overlay.style.display = 'grid';
      });
    });
  }
  /* Retour en haut */
  var toTop = document.querySelector('.mk-top');
  if (toTop) {
    var onTopScroll = function () {
      toTop.classList.toggle('is-on', window.scrollY > 600);
    };
    window.addEventListener('scroll', onTopScroll, { passive: true });
    onTopScroll();
    toTop.addEventListener('click', function () {
      window.scrollTo({ top: 0, behavior: 'smooth' });
    });
  }

  /* Parallaxe légère de l'image d'accueil (transform uniquement, sans image fixe) */
  var heroImg = document.querySelector('.hero-media img');
  var reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  if (heroImg && !reduce) {
    var heroTick = false;
    var moveHero = function () {
      var y = window.scrollY;
      if (y < window.innerHeight * 1.15) {
        heroImg.style.transform = 'translate3d(0,' + (y * 0.14).toFixed(1) + 'px,0) scale(1.03)';
      }
      heroTick = false;
    };
    window.addEventListener('scroll', function () {
      if (!heroTick) {
        heroTick = true;
        requestAnimationFrame(moveHero);
      }
    }, { passive: true });
    moveHero();
  }

  /* Sur téléphone : ouvrir l'application installée (WhatsApp, Facebook,
     YouTube, LinkedIn) au lieu du site web. Si l'application n'est pas
     installée, le lien web s'ouvre après 1,2 seconde. */
  var isPhone = /Android|iPhone|iPad|iPod|Mobile/i.test(navigator.userAgent);
  if (isPhone) {
    var appScheme = function (href) {
      var m = href.match(/wa\.me\/(\d+)(?:\?text=([^&]*))?/);
      if (m) {
        return 'whatsapp://send?phone=' + m[1] + (m[2] ? '&text=' + m[2] : '');
      }
      if (/facebook\.com\/munokolive/i.test(href)) {
        return 'fb://facewebmodal/f?href=' + encodeURIComponent(href);
      }
      if (/youtube\.com\/@/i.test(href)) {
        return 'vnd.youtube://' + href.replace(/^https?:\/\//, '');
      }
      if (/linkedin\.com\/company\//i.test(href)) {
        return 'linkedin://company/' + href.replace(/.*linkedin\.com\/company\//i, '').replace(/[\/?#].*$/, '');
      }
      if (/tiktok\.com\/@/i.test(href)) {
        var user = href.replace(/.*tiktok\.com\/@/i, '').replace(/[\/?#].*$/, '');
        return 'snssdk1233://user/profile/@' + user;
      }
      return '';
    };
    document.addEventListener('click', function (e) {
      var a = e.target && e.target.closest ? e.target.closest('a[href]') : null;
      if (!a) return;
      var scheme = appScheme(a.href);
      if (!scheme) return;
      e.preventDefault();
      var web = a.href;
      var timer = setTimeout(function () { window.location.href = web; }, 1200);
      var cancel = function () { clearTimeout(timer); };
      document.addEventListener('visibilitychange', function () {
        if (document.hidden) cancel();
      }, { once: true });
      window.addEventListener('pagehide', cancel, { once: true });
      window.location.href = scheme;
    }, true);
  }
})();
