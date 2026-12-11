/* Progressive enhancement: the page remains usable when this file does not run. */
(function () {
  'use strict';
  const header = document.querySelector('#site-header');
  const topButton = document.querySelector('.floating-top');
  const toggle = document.querySelector('.menu-toggle');
  const panel = document.querySelector('#mobile-menu');
  let lastFocus = null;

  const setScrolled = () => {
    const active = window.scrollY > 36;
    header?.classList.toggle('is-scrolled', active);
    topButton?.classList.toggle('is-visible', window.scrollY > 500);
  };
  window.addEventListener('scroll', setScrolled, { passive: true });
  setScrolled();
  topButton?.addEventListener('click', () => window.scrollTo({ top: 0, behavior: matchMedia('(prefers-reduced-motion: reduce)').matches ? 'instant' : 'smooth' }));

  const closeMenu = () => {
    if (!panel || !toggle) return;
    panel.classList.remove('is-open'); panel.setAttribute('aria-hidden', 'true');
    toggle.setAttribute('aria-expanded', 'false'); document.body.classList.remove('menu-open');
    lastFocus?.focus();
  };
  const openMenu = () => {
    if (!panel || !toggle) return;
    lastFocus = document.activeElement; panel.classList.add('is-open'); panel.setAttribute('aria-hidden', 'false');
    toggle.setAttribute('aria-expanded', 'true'); document.body.classList.add('menu-open');
    panel.querySelector('button, a')?.focus();
  };
  toggle?.addEventListener('click', () => toggle.getAttribute('aria-expanded') === 'true' ? closeMenu() : openMenu());
  panel?.querySelector('.menu-close')?.addEventListener('click', closeMenu);
  panel?.querySelectorAll('a').forEach(link => link.addEventListener('click', closeMenu));
  document.addEventListener('keydown', event => {
    if (event.key === 'Escape' && panel?.classList.contains('is-open')) closeMenu();
    if (event.key !== 'Tab' || !panel?.classList.contains('is-open')) return;
    const items = [...panel.querySelectorAll('a, button')].filter(el => !el.hasAttribute('disabled'));
    if (!items.length) return;
    if (event.shiftKey && document.activeElement === items[0]) { event.preventDefault(); items.at(-1).focus(); }
    else if (!event.shiftKey && document.activeElement === items.at(-1)) { event.preventDefault(); items[0].focus(); }
  });

  document.querySelectorAll('[data-booking-form]').forEach(form => {
    form.addEventListener('submit', event => {
      event.preventDefault();
      if (!form.reportValidity()) return;
      const data = new FormData(form);
      const message = [
        'Hello Nile Route,', '', 'I would like to request a quote for a private journey.', '',
        `Name: ${data.get('name') || ''}`,
        `Journey: ${data.get('journey') || ''}`,
        `Travel Date: ${data.get('date') || ''}`,
        `Passengers: ${data.get('passengers') || ''}`,
        `Pickup Location: ${data.get('pickup') || ''}`,
        `Additional Requests: ${data.get('requests') || ''}`, '', 'Thank you.'
      ].join('\n');
      const url = `https://wa.me/${form.dataset.whatsapp}?text=${encodeURIComponent(message)}`;
      window.open(url, '_blank', 'noopener,noreferrer');
      const status = form.querySelector('.form-status');
      if (status) status.textContent = 'Your message is ready in WhatsApp. Review it there and press Send.';
    });
  });

  const initMotion = () => {
    const reduce = matchMedia('(prefers-reduced-motion: reduce)').matches;
    if (!window.gsap || !window.ScrollTrigger || reduce) return;
    const { gsap, ScrollTrigger } = window;
    document.documentElement.classList.add('has-gsap');
    gsap.registerPlugin(ScrollTrigger);
    gsap.from('.hero-content > *', { y: 24, opacity: 0, duration: 0.85, stagger: 0.11, ease: 'power3.out', delay: 0.12 });
    gsap.matchMedia().add('(min-width: 1260px)', () => {
      gsap.to('.hero-media', { yPercent: 10, scale: 1, ease: 'none', scrollTrigger: { trigger: '.hero', start: 'top top', end: 'bottom top', scrub: 0.7 } });
      const track = document.querySelector('.destination-track');
      const chapter = document.querySelector('#destinations');
      if (track && chapter) {
        const travel = () => Math.max(0, track.scrollWidth - track.parentElement.clientWidth);
        gsap.to(track, { x: () => -travel(), ease: 'none', scrollTrigger: { trigger: chapter, start: 'top top', end: () => `+=${travel()}`, pin: true, scrub: 0.8, invalidateOnRefresh: true } });
      }
    });
    gsap.utils.toArray('.section:not(.section--dark) .story-copy, .destination, .route-copy, .service-copy, .journey-row').forEach((el, index) => {
      gsap.from(el, { y: 30, opacity: 0, duration: 0.72, delay: index % 4 * 0.04, ease: 'power2.out', scrollTrigger: { trigger: el, start: 'top 88%', once: true } });
    });
    const river = document.querySelector('.route-map .river');
    if (river) { const length = river.getTotalLength(); river.style.strokeDasharray = String(length); river.style.strokeDashoffset = String(length); gsap.to(river, { strokeDashoffset: 0, ease: 'none', scrollTrigger: { trigger: river, start: 'top 88%', end: 'bottom 20%', scrub: 1 } }); }
    if (window.Lenis) {
      const lenis = new window.Lenis({ autoRaf: false, smoothWheel: true, syncTouch: false });
      lenis.on('scroll', ScrollTrigger.update);
      gsap.ticker.add(time => lenis.raf(time * 1000));
      gsap.ticker.lagSmoothing(0);
      window.__nileRouteLenis = lenis;
    }
  };
  requestAnimationFrame(initMotion);
}());
