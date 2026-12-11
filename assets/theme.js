const menuToggle = document.getElementById('menu-toggle');
      const nav = document.getElementById('main-nav');
      menuToggle?.addEventListener('click', () => {
        const open = nav.classList.toggle('open');
        menuToggle.setAttribute('aria-expanded', String(open));
        menuToggle.setAttribute('aria-label', open ? 'Close navigation' : 'Open navigation');
        document.body.classList.toggle('menu-open', open);
      });
      nav?.querySelectorAll('a').forEach(link => link.addEventListener('click', () => {
        nav.classList.remove('open');
        menuToggle.setAttribute('aria-expanded', 'false');
        menuToggle.setAttribute('aria-label', 'Open navigation');
        document.body.classList.remove('menu-open');
      }));

      document.querySelectorAll('.faq-item').forEach(item => {
        const question = item.querySelector('.faq-question');
        const answer = item.querySelector('.faq-answer');
        if (item.classList.contains('open')) answer.style.maxHeight = answer.scrollHeight + 'px';
        question.addEventListener('click', () => {
          const isOpen = item.classList.toggle('open');
          question.setAttribute('aria-expanded', String(isOpen));
          answer.style.maxHeight = isOpen ? answer.scrollHeight + 'px' : '0px';
          trackEvent('faq_interaction', { question: question.textContent.trim() });
        });
      });

      const trackEvent = (eventName, detail = {}) => {
        window.dataLayer = window.dataLayer || [];
        window.dataLayer.push({ event: eventName, ...detail });
      };



      document.addEventListener('click', event => {
        const trigger = event.target.closest('a[href="#trial-modal"], [data-open-trial]');
        if (!trigger) return;
        event.preventDefault();
        event.stopImmediatePropagation();
        trackEvent('cta_click', { label: trigger.textContent.trim(), source: trigger.closest('section')?.id || 'header' });
        if (window.elementorProFrontend?.modules?.popup) {
          window.elementorProFrontend.modules.popup.showPopup({ id: 17 });
        }
      }, true);

      document.querySelectorAll('a[href="#trial-modal"], [data-open-trial]').forEach(trigger => {
        trigger.addEventListener('click', () => {
          trackEvent('cta_click', { label: trigger.textContent.trim(), source: trigger.closest('section')?.id || 'header' });
        });
      });

      document.querySelectorAll('.pricing-tabs').forEach(tablist => {
        const tabs = [...tablist.querySelectorAll('[role="tab"]')];
        const activateTab = tab => {
          tabs.forEach(item => {
            const active = item === tab;
            item.classList.toggle('active', active);
            item.setAttribute('aria-selected', String(active));
            item.tabIndex = active ? 0 : -1;
            document.getElementById(item.getAttribute('aria-controls')).hidden = !active;
          });
        };
        tabs.forEach((tab, index) => tab.addEventListener('click', () => activateTab(tab)));
        tablist.addEventListener('keydown', event => {
          const index = tabs.indexOf(document.activeElement);
          if (index < 0 || !['ArrowLeft', 'ArrowRight', 'Home', 'End'].includes(event.key)) return;
          event.preventDefault();
          const next = event.key === 'Home' ? 0 : event.key === 'End' ? tabs.length - 1 : (index + (event.key === 'ArrowRight' ? 1 : -1) + tabs.length) % tabs.length;
          tabs[next].focus();
          activateTab(tabs[next]);
        });
      });

      const testimonialTrack = document.getElementById('testimonial-track');
      const testimonialCards = [...testimonialTrack.querySelectorAll('.testimonial-card')];
      const testimonialDots = document.getElementById('testimonial-dots');
      const testimonialCount = document.getElementById('testimonial-count');
      const testimonialPrev = document.getElementById('testimonial-prev');
      const testimonialNext = document.getElementById('testimonial-next');
      let testimonialIndex = 0;
      let testimonialVisible = 3;

      const getTestimonialVisible = () => window.innerWidth <= 560 ? 1 : window.innerWidth <= 820 ? 2 : 3;
      const renderTestimonialDots = (maxIndex) => {
        testimonialDots.innerHTML = '';
        for (let index = 0; index <= maxIndex; index += 1) {
          const dot = document.createElement('button');
          dot.className = 'testimonial-dot';
          dot.type = 'button';
          dot.setAttribute('aria-label', `Show testimonial group ${index + 1}`);
          dot.addEventListener('click', () => {
            testimonialIndex = index;
            updateTestimonials(false);
          });
          testimonialDots.appendChild(dot);
        }
      };

      const updateTestimonials = (rebuildDots = true) => {
        testimonialVisible = getTestimonialVisible();
        testimonialTrack.style.setProperty('--cards-visible', testimonialVisible);
        const maxIndex = Math.max(0, testimonialCards.length - testimonialVisible);
        testimonialIndex = Math.min(testimonialIndex, maxIndex);
        if (rebuildDots) renderTestimonialDots(maxIndex);
        const cardWidth = testimonialCards[0]?.getBoundingClientRect().width || 0;
        testimonialTrack.style.transform = `translate3d(-${testimonialIndex * (cardWidth + 16)}px, 0, 0)`;
        testimonialCount.textContent = `Showing ${testimonialIndex + 1}–${Math.min(testimonialIndex + testimonialVisible, testimonialCards.length)} of ${testimonialCards.length}`;
        [...testimonialDots.children].forEach((dot, index) => {
          dot.classList.toggle('active', index === testimonialIndex);
          dot.setAttribute('aria-current', index === testimonialIndex ? 'true' : 'false');
        });
      };

      testimonialPrev.addEventListener('click', () => {
        const maxIndex = Math.max(0, testimonialCards.length - testimonialVisible);
        testimonialIndex = testimonialIndex >= 1 ? testimonialIndex - 1 : maxIndex;
        updateTestimonials(false);
      });
      testimonialNext.addEventListener('click', () => {
        const maxIndex = Math.max(0, testimonialCards.length - testimonialVisible);
        testimonialIndex = testimonialIndex < maxIndex ? testimonialIndex + 1 : 0;
        updateTestimonials(false);
      });
      let testimonialResizeTimer;
      window.addEventListener('resize', () => {
        window.clearTimeout(testimonialResizeTimer);
        testimonialResizeTimer = window.setTimeout(() => updateTestimonials(true), 120);
      });
      updateTestimonials(true);

      const mobileCtaBar = document.getElementById('mobile-cta-bar');
      let mobileCtaVisible = false;
      window.addEventListener('scroll', () => {
        const shouldShow = window.innerWidth <= 820 && window.scrollY > 520;
        if (shouldShow === mobileCtaVisible) return;
        mobileCtaVisible = shouldShow;
        mobileCtaBar.classList.toggle('visible', shouldShow);
        document.body.classList.toggle('mobile-cta-visible', shouldShow);
      }, { passive: true });
    
