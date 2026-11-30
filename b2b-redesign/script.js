/**
 * B2B Marketplace Redesign — JavaScript Controller
 * Vanilla JS: Modal, Sliders, Counters, Form Validation, and AJAX Submission
 */

document.addEventListener('DOMContentLoaded', () => {
  initHeroSlider();
  initTestimonialsSlider();
  initStatsCounters();
  initRequirementModal();
  initCharCounter();
  initMobileMenu();
});

/* ==========================================================================
   1. HERO BANNER SLIDER
   ========================================================================== */
function initHeroSlider() {
  const slides = document.querySelectorAll('.hero-slide');
  const dots = document.querySelectorAll('.slider-dot');
  const prevBtn = document.getElementById('heroPrevBtn');
  const nextBtn = document.getElementById('heroNextBtn');
  const sliderWrap = document.querySelector('.hero-slider-wrap');

  if (!slides.length) return;

  let currentIndex = 0;
  let autoPlayTimer = null;

  function showSlide(index) {
    if (index >= slides.length) currentIndex = 0;
    else if (index < 0) currentIndex = slides.length - 1;
    else currentIndex = index;

    slides.forEach((slide, i) => {
      slide.classList.toggle('active', i === currentIndex);
    });

    dots.forEach((dot, i) => {
      dot.classList.toggle('active', i === currentIndex);
    });
  }

  function nextSlide() {
    showSlide(currentIndex + 1);
  }

  function prevSlide() {
    showSlide(currentIndex - 1);
  }

  function startAutoPlay() {
    stopAutoPlay();
    autoPlayTimer = setInterval(nextSlide, 5000);
  }

  function stopAutoPlay() {
    if (autoPlayTimer) clearInterval(autoPlayTimer);
  }

  if (nextBtn) nextBtn.addEventListener('click', () => { nextSlide(); startAutoPlay(); });
  if (prevBtn) prevBtn.addEventListener('click', () => { prevSlide(); startAutoPlay(); });

  dots.forEach((dot, i) => {
    dot.addEventListener('click', () => {
      showSlide(i);
      startAutoPlay();
    });
  });

  if (sliderWrap) {
    sliderWrap.addEventListener('mouseenter', stopAutoPlay);
    sliderWrap.addEventListener('mouseleave', startAutoPlay);
  }

  startAutoPlay();
}

/* ==========================================================================
   2. TESTIMONIALS SLIDER
   ========================================================================== */
function initTestimonialsSlider() {
  const track = document.getElementById('testimonialTrack');
  const prevBtn = document.getElementById('testPrevBtn');
  const nextBtn = document.getElementById('testNextBtn');
  const cards = document.querySelectorAll('.testimonial-card');

  if (!track || !cards.length) return;

  let currentIndex = 0;

  function updateTestimonial() {
    track.style.transform = `translateX(-${currentIndex * 100}%)`;
  }

  if (nextBtn) {
    nextBtn.addEventListener('click', () => {
      currentIndex = (currentIndex + 1) % cards.length;
      updateTestimonial();
    });
  }

  if (prevBtn) {
    prevBtn.addEventListener('click', () => {
      currentIndex = (currentIndex - 1 + cards.length) % cards.length;
      updateTestimonial();
    });
  }
}

/* ==========================================================================
   3. ANIMATED STATS COUNTERS (Intersection Observer)
   ========================================================================== */
function initStatsCounters() {
  const counters = document.querySelectorAll('.stat-number');
  if (!counters.length) return;

  let hasAnimated = false;

  const observer = new IntersectionObserver((entries, obs) => {
    entries.forEach(entry => {
      if (entry.isIntersecting && !hasAnimated) {
        hasAnimated = true;
        counters.forEach(counter => {
          const target = +counter.getAttribute('data-target');
          const duration = 1800; // ms
          const stepTime = 20;
          const totalSteps = duration / stepTime;
          const increment = target / totalSteps;
          let current = 0;

          const timer = setInterval(() => {
            current += increment;
            if (current >= target) {
              counter.textContent = target.toLocaleString();
              clearInterval(timer);
            } else {
              counter.textContent = Math.ceil(current).toLocaleString();
            }
          }, stepTime);
        });
        obs.disconnect();
      }
    });
  }, { threshold: 0.3 });

  const statsSection = document.querySelector('.stats-section');
  if (statsSection) observer.observe(statsSection);
}

/* ==========================================================================
   4. POST REQUIREMENT MODAL (Shared Modal Controller)
   ========================================================================== */
function initRequirementModal() {
  const modalOverlay = document.getElementById('requirementModal');
  const modalCloseBtn = document.getElementById('modalCloseBtn');
  const successCloseBtn = document.getElementById('btnSuccessClose');
  const modalForm = document.getElementById('modalRequirementForm');
  const formWrap = document.getElementById('modalFormWrapper');
  const successWrap = document.getElementById('modalSuccessScreen');

  if (!modalOverlay) return;

  // Open modal triggers: buttons with data-open-modal or .btn-post-req / .btn-get-price
  document.querySelectorAll('[data-open-modal]').forEach(btn => {
    btn.addEventListener('click', (e) => {
      e.preventDefault();
      const prefillProduct = btn.getAttribute('data-product-name') || '';
      openModal(prefillProduct);
    });
  });

  // Hero Quick Form Submission
  const heroForm = document.getElementById('heroRfqForm');
  if (heroForm) {
    heroForm.addEventListener('submit', (e) => {
      e.preventDefault();
      const pName = document.getElementById('heroProductName').value.trim();
      const qty = document.getElementById('heroQuantity').value.trim();
      const unit = document.getElementById('heroUnit').value;
      const mobile = document.getElementById('heroMobile').value.trim();

      openModal(pName);
      if (qty) document.getElementById('modalQuantity').value = qty;
      if (unit) document.getElementById('modalUnit').value = unit;
      if (mobile) document.getElementById('modalMobile').value = mobile;
    });
  }

  window.openModal = function(prefillProduct = '') {
    // Reset view states
    formWrap.style.display = 'block';
    successWrap.style.display = 'none';
    clearErrors();

    if (prefillProduct) {
      document.getElementById('modalProductName').value = prefillProduct;
    }

    modalOverlay.classList.add('active');
    document.body.style.overflow = 'hidden';

    // Focus first input
    setTimeout(() => {
      const targetInput = prefillProduct 
        ? document.getElementById('modalQuantity') 
        : document.getElementById('modalProductName');
      if (targetInput) targetInput.focus();
    }, 150);
  };

  window.closeModal = function() {
    modalOverlay.classList.remove('active');
    document.body.style.overflow = '';
  };

  if (modalCloseBtn) modalCloseBtn.addEventListener('click', closeModal);
  if (successCloseBtn) successCloseBtn.addEventListener('click', closeModal);

  // Close on outside click
  modalOverlay.addEventListener('click', (e) => {
    if (e.target === modalOverlay) closeModal();
  });

  // Close on ESC key
  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape' && modalOverlay.classList.contains('active')) {
      closeModal();
    }
  });

  // Form Submission via AJAX
  if (modalForm) {
    modalForm.addEventListener('submit', async (e) => {
      e.preventDefault();
      clearErrors();

      // Collect field values
      const productName = document.getElementById('modalProductName').value.trim();
      const quantity = document.getElementById('modalQuantity').value.trim();
      const unit = document.getElementById('modalUnit').value;
      const reqTypeEl = document.querySelector('input[name="req_type"]:checked');
      const reqType = reqTypeEl ? reqTypeEl.value : 'One-time';
      const name = document.getElementById('modalName').value.trim();
      const countryCode = document.getElementById('modalCountryCode').value;
      const mobile = document.getElementById('modalMobile').value.trim();
      const email = document.getElementById('modalEmail').value.trim();
      const city = document.getElementById('modalCity').value.trim();
      const details = document.getElementById('modalDetails').value.trim();
      const terms = document.getElementById('modalTerms').checked;
      const honeypot = document.getElementById('modalHoneypot').value;

      // Validation
      let isValid = true;

      if (!productName) {
        showError('errModalProduct', 'modalProductName', 'Please specify what you want to buy.');
        isValid = false;
      }
      if (!quantity || isNaN(quantity) || Number(quantity) <= 0) {
        showError('errModalQuantity', 'modalQuantity', 'Please enter a valid quantity.');
        isValid = false;
      }
      if (!name) {
        showError('errModalName', 'modalName', 'Please enter your full name.');
        isValid = false;
      }

      // Mobile check (10 digits)
      const phoneClean = mobile.replace(/\D/g, '');
      if (!phoneClean || phoneClean.length !== 10) {
        showError('errModalMobile', 'modalMobile', 'Please enter a valid 10-digit mobile number.');
        isValid = false;
      }

      // Email check
      const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
      if (!email || !emailRegex.test(email)) {
        showError('errModalEmail', 'modalEmail', 'Please enter a valid email address.');
        isValid = false;
      }

      if (!city) {
        showError('errModalCity', 'modalCity', 'Please enter your city/country.');
        isValid = false;
      }

      if (!terms) {
        showError('errModalTerms', 'modalTerms', 'You must agree to the Terms & Privacy Policy.');
        isValid = false;
      }

      if (!isValid) return;

      // Disable button & show spinner
      const submitBtn = document.getElementById('btnModalSubmit');
      const btnText = document.getElementById('modalBtnText');
      const spinner = document.getElementById('modalSpinner');
      submitBtn.disabled = true;
      btnText.style.display = 'none';
      spinner.style.display = 'inline-block';

      try {
        const payload = {
          product_name: productName,
          quantity: quantity,
          unit: unit,
          req_type: reqType,
          name: name,
          mobile: `${countryCode} ${mobile}`,
          email: email,
          city: city,
          details: details,
          website_url: honeypot // Anti-spam
        };

        const response = await fetch('submit.php', {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json'
          },
          body: JSON.stringify(payload)
        });

        const result = await response.json();

        if (response.ok && result.success) {
          formWrap.style.display = 'none';
          successWrap.style.display = 'block';
          modalForm.reset();

          if (result.lead_id) {
            const refEl = document.getElementById('successRefId');
            if (refEl) refEl.textContent = result.lead_id;
          }

          // Auto-close after 3.5s
          setTimeout(() => {
            closeModal();
          }, 3500);
        } else {
          showToast(result.message || 'Unable to submit requirement. Please try again.', 'error');
        }
      } catch (err) {
        console.error('Submission failed:', err);
        showToast('Network or server connection failed. Please try again later.', 'error');
      } finally {
        submitBtn.disabled = false;
        btnText.style.display = 'inline-block';
        spinner.style.display = 'none';
      }
    });
  }
}

function showError(errElementId, inputElementId, message) {
  const errEl = document.getElementById(errElementId);
  const inputEl = document.getElementById(inputElementId);
  if (errEl) {
    errEl.querySelector('span').textContent = message;
    errEl.classList.add('visible');
  }
  if (inputEl) {
    inputEl.classList.add('input-error');
  }
}

function clearErrors() {
  document.querySelectorAll('.error-msg').forEach(el => el.classList.remove('visible'));
  document.querySelectorAll('.input-error').forEach(el => el.classList.remove('input-error'));
}

/* ==========================================================================
   5. CHARACTER COUNTER FOR TEXTAREA
   ========================================================================== */
function initCharCounter() {
  const textarea = document.getElementById('modalDetails');
  const counter = document.getElementById('charCount');
  if (!textarea || !counter) return;

  textarea.addEventListener('input', () => {
    const currentLen = textarea.value.length;
    counter.textContent = `${currentLen} / 500`;
  });
}

/* ==========================================================================
   6. MOBILE NAVIGATION DRAWER
   ========================================================================== */
function initMobileMenu() {
  const toggleBtn = document.getElementById('mobileMenuToggle');
  const drawer = document.getElementById('mobileDrawer');
  if (!toggleBtn || !drawer) return;

  toggleBtn.addEventListener('click', () => {
    drawer.classList.toggle('active');
    const icon = toggleBtn.querySelector('i');
    if (drawer.classList.contains('active')) {
      icon.className = 'fa-solid fa-xmark';
    } else {
      icon.className = 'fa-solid fa-bars';
    }
  });
}

/* ==========================================================================
   7. TOAST NOTIFICATION HELPER
   ========================================================================== */
function showToast(message, type = 'info') {
  let toast = document.getElementById('globalToast');
  if (!toast) {
    toast = document.createElement('div');
    toast.id = 'globalToast';
    toast.className = 'toast-notice';
    document.body.appendChild(toast);
  }

  toast.className = `toast-notice toast-${type} show`;
  toast.innerHTML = `<i class="fa-solid fa-${type === 'error' ? 'circle-exclamation' : 'check'}"></i> <span>${message}</span>`;

  setTimeout(() => {
    toast.classList.remove('show');
  }, 4000);
}
