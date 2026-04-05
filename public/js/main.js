/**
 * Main JavaScript file for BookKeep application
 */

// Smooth scroll behavior
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
  anchor.addEventListener('click', function (e) {
    e.preventDefault();
    const target = document.querySelector(this.getAttribute('href'));
    if (target) {
      target.scrollIntoView({
        behavior: 'smooth',
        block: 'start'
      });
    }
  });
});

// Add animation to elements on scroll
const observerOptions = {
  threshold: 0.1,
  rootMargin: '0px 0px -50px 0px'
};

const observer = new IntersectionObserver((entries) => {
  entries.forEach(entry => {
    if (entry.isIntersecting) {
      entry.target.classList.add('slide-in');
      observer.unobserve(entry.target);
    }
  });
}, observerOptions);

// Observe cards and sections
document.querySelectorAll('.hover-lift, .slide-in-element').forEach(el => {
  observer.observe(el);
});

// Active link in navbar
function setActiveNavLink() {
  const currentPage = window.location.pathname;
  document.querySelectorAll('nav a').forEach(link => {
    const href = link.getAttribute('href');
    if (href === currentPage) {
      link.classList.add('text-blue-600', 'font-bold');
      link.classList.remove('text-gray-700');
    }
  });
}

setActiveNavLink();

// Mobile menu toggle
const mobileMenuBtn = document.getElementById('mobileMenuBtn');
if (mobileMenuBtn) {
  mobileMenuBtn.addEventListener('click', () => {
    const menu = document.getElementById('mobileMenu');
    menu.classList.toggle('hidden');
  });
}

// Close mobile menu when a link is clicked
document.querySelectorAll('#mobileMenu a').forEach(link => {
  link.addEventListener('click', () => {
    const menu = document.getElementById('mobileMenu');
    menu.classList.add('hidden');
  });
});

// Form validation helpers
function validateEmail(email) {
  const regex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
  return regex.test(email);
}

function validatePhone(phone) {
  const regex = /^[\d\s\-\+\(\)\.]+$/;
  return phone.length >= 7 && regex.test(phone);
}

// Smooth scroll to top button
function createScrollToTopButton() {
  const button = document.createElement('button');
  button.innerHTML = '↑';
  button.setAttribute('aria-label', 'Scroll to top');
  button.className = 'fixed bottom-8 right-8 w-12 h-12 bg-blue-600 text-white rounded-full shadow-lg hover:bg-blue-700 transition opacity-0 pointer-events-none z-40';
  button.id = 'scrollToTopBtn';
  document.body.appendChild(button);

  window.addEventListener('scroll', () => {
    if (window.pageYOffset > 300) {
      button.classList.remove('opacity-0', 'pointer-events-none');
    } else {
      button.classList.add('opacity-0', 'pointer-events-none');
    }
  });

  button.addEventListener('click', () => {
    window.scrollTo({
      top: 0,
      behavior: 'smooth'
    });
  });
}

createScrollToTopButton();

// Log page load time (development)
window.addEventListener('load', () => {
  const perfData = window.performance.timing;
  const pageLoadTime = perfData.loadEventEnd - perfData.navigationStart;
  console.debug('Page load time: ' + pageLoadTime + 'ms');
});

// Service worker registration (optional, for PWA)
if ('serviceWorker' in navigator) {
  // Uncomment to enable service worker
  // navigator.serviceWorker.register('/sw.js').catch(err => console.log('SW registration failed'));
}

// Accessibility: Keyboard navigation
document.addEventListener('keydown', (e) => {
  // Skip to main content on Alt+M
  if (e.altKey && e.key === 'm') {
    document.querySelector('main')?.focus();
  }
});

// Cookie consent (optional)
function initCookieConsent() {
  const cookieConsent = localStorage.getItem('cookieConsent');
  if (!cookieConsent) {
    const banner = document.createElement('div');
    banner.className = 'fixed bottom-0 left-0 right-0 bg-gray-900 text-white p-4 shadow-lg z-50';
    banner.innerHTML = `
      <div class="max-w-6xl mx-auto flex justify-between items-center flex-wrap gap-4">
        <p class="text-sm">We use cookies to improve your experience. By using our site, you consent to our cookie policy.</p>
        <div class="flex gap-3">
          <button onclick="this.parentElement.parentElement.remove()" class="px-4 py-2 bg-gray-700 rounded hover:bg-gray-600 text-sm">Decline</button>
          <button onclick="acceptCookies()" class="px-4 py-2 bg-blue-600 rounded hover:bg-blue-700 text-sm">Accept</button>
        </div>
      </div>
    `;
    document.body.appendChild(banner);
  }
}

function acceptCookies() {
  localStorage.setItem('cookieConsent', 'true');
  document.querySelector('[class*="bg-gray-900"]')?.remove();
}

// Uncomment to enable cookie consent
// initCookieConsent();

console.log('BookKeep App - JavaScript loaded successfully');
