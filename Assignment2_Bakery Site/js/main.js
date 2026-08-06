/* ==========================================================================
   Engage Bakery - Main JavaScript File
   ========================================================================== */

document.addEventListener('DOMContentLoaded', function() {
  
  // 1. Header Sticky Scroll Effect
  const header = document.getElementById('header');
  const scrollup = document.getElementById('scrollup');

  window.addEventListener('scroll', function() {
    if (window.scrollY > 80) {
      header.classList.add('scrolled');
    } else {
      header.classList.remove('scrolled');
    }

    if (window.scrollY > 400) {
      if (scrollup) scrollup.classList.add('visible');
    } else {
      if (scrollup) scrollup.classList.remove('visible');
    }
  });

  // 2. Mobile Menu Toggle
  const mobileToggle = document.getElementById('mobile-menu-toggle');
  const mobileNav = document.getElementById('mobile-nav');

  if (mobileToggle && mobileNav) {
    mobileToggle.addEventListener('click', function() {
      mobileNav.classList.toggle('open');
    });
  }

  // 3. Counter Animation
  const counters = document.querySelectorAll('.counter-number');
  let animated = false;

  function runCounters() {
    counters.forEach(counter => {
      const target = +counter.getAttribute('data-target');
      if (!target) return;
      const speed = 200; // time in ms
      const increment = target / (speed / 10);

      let current = 0;
      const updateCount = () => {
        current += increment;
        if (current < target) {
          counter.innerText = Math.ceil(current);
          setTimeout(updateCount, 20);
        } else {
          counter.innerText = target;
        }
      };
      updateCount();
    });
  }

  // Trigger counters when scrolled into view
  const counterSection = document.querySelector('.vntd-counter-section');
  if (counterSection) {
    window.addEventListener('scroll', function() {
      const sectionPos = counterSection.getBoundingClientRect().top;
      const screenPos = window.innerHeight;
      if (sectionPos < screenPos && !animated) {
        animated = true;
        runCounters();
      }
    });
  }

  // 4. Lightbox Modal for Gallery
  const galleryItems = document.querySelectorAll('.gallery-item');
  const lightboxModal = document.getElementById('lightbox-modal');
  const lightboxImg = document.getElementById('lightbox-img');
  const lightboxClose = document.getElementById('lightbox-close');

  if (galleryItems && lightboxModal && lightboxImg) {
    galleryItems.forEach(item => {
      item.addEventListener('click', function(e) {
        e.preventDefault();
        const imgSrc = this.getAttribute('data-src') || this.querySelector('img').src;
        lightboxImg.src = imgSrc;
        lightboxModal.style.display = 'flex';
      });
    });

    if (lightboxClose) {
      lightboxClose.addEventListener('click', function() {
        lightboxModal.style.display = 'none';
      });
    }

    lightboxModal.addEventListener('click', function(e) {
      if (e.target === lightboxModal) {
        lightboxModal.style.display = 'none';
      }
    });
  }

  // 5. Scroll To Top Smooth
  if (scrollup) {
    scrollup.addEventListener('click', function(e) {
      e.preventDefault();
      window.scrollTo({
        top: 0,
        behavior: 'smooth'
      });
    });
  }

  // 6. Contact Form Simulation
  const contactForm = document.getElementById('engage-contact-form');
  const formResponse = document.getElementById('form-response');

  if (contactForm) {
    contactForm.addEventListener('submit', function(e) {
      e.preventDefault();
      const submitBtn = contactForm.querySelector('button[type="submit"]');
      const originalText = submitBtn.innerText;

      submitBtn.innerText = 'Sending...';
      submitBtn.disabled = true;

      setTimeout(() => {
        submitBtn.innerText = 'Message Sent!';
        submitBtn.style.backgroundColor = '#4CAF50';
        if (formResponse) {
          formResponse.innerHTML = '<div style="margin-top:15px; padding:12px; background:#e8f5e9; color:#2e7d32; border-radius:4px; font-weight:600;">Thank you! Your message has been sent successfully.</div>';
        }
        contactForm.reset();

        setTimeout(() => {
          submitBtn.innerText = originalText;
          submitBtn.disabled = false;
          submitBtn.style.backgroundColor = '';
        }, 4000);
      }, 1200);
    });
  }
});
