<!-- CONTACT PAGE - DYNAMIC REDESIGN -->
<style>
  .contact-shell {
    background:
      radial-gradient(1200px 520px at 0% 0%, rgba(59, 130, 246, 0.16), transparent 62%),
      radial-gradient(900px 460px at 100% 16%, rgba(15, 23, 42, 0.16), transparent 58%),
      linear-gradient(180deg, #f8fbff 0%, #eef4fb 52%, #f8fafc 100%);
  }

  .contact-reveal {
    opacity: 0;
    transform: translateY(24px);
    transition: opacity 640ms ease, transform 640ms ease;
  }

  .contact-reveal.visible {
    opacity: 1;
    transform: translateY(0);
  }

  .contact-tilt {
    transform-style: preserve-3d;
    transition: transform 220ms ease, box-shadow 220ms ease;
  }

  .contact-tilt::after {
    content: '';
    position: absolute;
    inset: 0;
    border-radius: inherit;
    pointer-events: none;
    background: radial-gradient(220px circle at var(--mx, 50%) var(--my, 50%), rgba(37, 99, 235, 0.2), transparent 62%);
    opacity: 0;
    transition: opacity 200ms ease;
  }

  .contact-tilt:hover::after {
    opacity: 1;
  }

  .contact-input {
    background: rgba(255, 255, 255, 0.8);
    border: 1px solid #cbd5e1;
    transition: border-color 150ms ease, box-shadow 150ms ease;
  }

  .contact-input:focus {
    border-color: #2563eb;
    box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.1);
    outline: none;
  }

  @media (prefers-reduced-motion: reduce) {
    .contact-reveal,
    .contact-tilt {
      transition: none;
    }
  }
</style>

<div class="contact-shell">
  <section class="py-20 text-slate-900">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="contact-reveal grid grid-cols-1 md:grid-cols-2 gap-8 items-center">
        <div>
          <p class="inline-flex items-center px-4 py-1.5 rounded-full text-xs tracking-[0.16em] uppercase bg-blue-100 text-blue-800 font-semibold">Start The Conversation</p>
          <h1 class="mt-6 text-4xl md:text-6xl font-bold">Let’s Build A Better Finance Workflow For Your Business</h1>
          <p class="mt-6 text-lg md:text-xl text-slate-700">Share your goals, current bottlenecks, or bookkeeping questions. We will recommend a practical next step.</p>
        </div>
        <div class="rounded-2xl overflow-hidden border border-slate-200 shadow-sm h-72 md:h-80">
          <img src="/images/services/we_hear_you.jpg" alt="We hear you note" class="w-full h-full object-cover">
        </div>
      </div>
    </div>
  </section>

  <section class="pb-6">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <article class="contact-reveal contact-tilt relative rounded-2xl border border-slate-200 bg-white p-7 text-center">
          <p class="text-xs uppercase tracking-[0.14em] text-slate-500">Phone</p>
          <a href="tel:<?= e($phone ?? '') ?>" class="mt-3 block text-2xl font-bold text-slate-900 hover:text-blue-700 transition"><?= e($phone ?? '') ?></a>
          <p class="text-sm text-slate-500 mt-2">Mon-Fri, 9am to 5pm</p>
        </article>

        <article class="contact-reveal contact-tilt relative rounded-2xl border border-slate-200 bg-white p-7 text-center" style="transition-delay: 80ms;">
          <p class="text-xs uppercase tracking-[0.14em] text-slate-500">Email</p>
          <a href="mailto:<?= e($email ?? '') ?>" class="mt-3 block text-2xl font-bold text-slate-900 hover:text-blue-700 transition break-words"><?= e($email ?? '') ?></a>
          <p class="text-sm text-slate-500 mt-2">Typical response within 24 hours</p>
        </article>

        <article class="contact-reveal contact-tilt relative rounded-2xl border border-slate-200 bg-white p-7 text-center" style="transition-delay: 140ms;">
          <p class="text-xs uppercase tracking-[0.14em] text-slate-500">WhatsApp</p>
          <a href="https://wa.me/<?= e($whatsappPhone ?? '') ?>" target="_blank" class="mt-3 inline-block px-5 py-2.5 rounded-lg bg-blue-600 text-white font-semibold hover:bg-blue-700 transition">Message Us</a>
          <p class="text-sm text-slate-500 mt-2">Great for quick questions</p>
        </article>
      </div>
    </div>
  </section>

  <section class="py-12">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="grid grid-cols-1 lg:grid-cols-5 gap-8 items-start">
        <div class="contact-reveal lg:col-span-2 rounded-2xl border border-slate-200 bg-slate-900 text-white p-8">
          <h2 class="text-3xl font-bold">Why Reach Out</h2>
          <div class="mt-7 space-y-5 text-slate-200">
            <div>
              <h3 class="font-semibold text-white">Questions about services</h3>
              <p class="text-sm mt-1">Get clarity on deliverables, timelines, and setup.</p>
            </div>
            <div>
              <h3 class="font-semibold text-white">Need a custom quote</h3>
              <p class="text-sm mt-1">Tell us your stage and volume for right-sized pricing.</p>
            </div>
            <div>
              <h3 class="font-semibold text-white">Want process guidance</h3>
              <p class="text-sm mt-1">We can suggest immediate fixes to improve reporting quality.</p>
            </div>
          </div>
        </div>

        <div class="contact-reveal lg:col-span-3 rounded-2xl border border-slate-200 bg-white p-8" style="transition-delay: 80ms;">
          <h2 class="text-2xl font-bold mb-6 text-slate-900">Send Us a Message</h2>
          <div id="formStatus"></div>

          <form id="contactForm" class="space-y-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
              <div>
                <label for="name" class="block text-slate-700 font-semibold mb-2">Your Name *</label>
                <input type="text" id="name" name="name" required class="contact-input w-full px-4 py-2.5 rounded-lg" placeholder="John Doe">
              </div>
              <div>
                <label for="email" class="block text-slate-700 font-semibold mb-2">Your Email *</label>
                <input type="email" id="email" name="email" required class="contact-input w-full px-4 py-2.5 rounded-lg" placeholder="john@example.com">
              </div>
            </div>

            <div>
              <label for="phone" class="block text-slate-700 font-semibold mb-2">Phone Number</label>
              <input type="tel" id="phone" name="phone" class="contact-input w-full px-4 py-2.5 rounded-lg" placeholder="(555) 123-4567">
            </div>

            <div>
              <label for="subject" class="block text-slate-700 font-semibold mb-2">Subject *</label>
              <input type="text" id="subject" name="subject" required class="contact-input w-full px-4 py-2.5 rounded-lg" placeholder="How can we help?">
            </div>

            <div>
              <label for="message" class="block text-slate-700 font-semibold mb-2">Message *</label>
              <textarea id="message" name="message" required rows="6" class="contact-input w-full px-4 py-2.5 rounded-lg" placeholder="Tell us about your needs..."></textarea>
            </div>

            <button type="submit" class="w-full px-6 py-3.5 bg-blue-600 text-white rounded-lg font-semibold hover:bg-blue-700 transition">Send Message</button>
          </form>
        </div>
      </div>
    </div>
  </section>
</div>

<script>
  (function () {
    const revealEls = document.querySelectorAll('.contact-reveal');
    const revealObserver = new IntersectionObserver((entries) => {
      entries.forEach((entry) => {
        if (entry.isIntersecting) {
          entry.target.classList.add('visible');
          revealObserver.unobserve(entry.target);
        }
      });
    }, { threshold: 0.15, rootMargin: '0px 0px -35px 0px' });

    revealEls.forEach((el) => revealObserver.observe(el));

    const tiltCards = document.querySelectorAll('.contact-tilt');
    tiltCards.forEach((card) => {
      card.addEventListener('mousemove', (event) => {
        const rect = card.getBoundingClientRect();
        const x = event.clientX - rect.left;
        const y = event.clientY - rect.top;
        const rotateY = ((x / rect.width) - 0.5) * 8;
        const rotateX = ((y / rect.height) - 0.5) * -8;

        card.style.setProperty('--mx', x + 'px');
        card.style.setProperty('--my', y + 'px');
        card.style.transform = 'perspective(900px) rotateX(' + rotateX.toFixed(2) + 'deg) rotateY(' + rotateY.toFixed(2) + 'deg) translateY(-4px)';
        card.style.boxShadow = '0 22px 42px rgba(15, 23, 42, 0.14)';
      });

      card.addEventListener('mouseleave', () => {
        card.style.transform = '';
        card.style.boxShadow = '';
      });
    });
  })();

  document.getElementById('contactForm').addEventListener('submit', async (e) => {
    e.preventDefault();

    const formData = new FormData(e.target);
    const data = Object.fromEntries(formData);
    const statusDiv = document.getElementById('formStatus');

    try {
      const response = await fetch('/contact/submit', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json'
        },
        body: JSON.stringify(data)
      });

      const result = await response.json();

      if (result.success) {
        statusDiv.innerHTML = '<div class="p-4 bg-green-100 border border-green-400 text-green-700 rounded-lg mb-6">Success: ' + result.message + '</div>';
        e.target.reset();
      } else {
        statusDiv.innerHTML = '<div class="p-4 bg-red-100 border border-red-400 text-red-700 rounded-lg mb-6">Error: ' + (result.errors || []).join(', ') + '</div>';
      }
    } catch (error) {
      statusDiv.innerHTML = '<div class="p-4 bg-red-100 border border-red-400 text-red-700 rounded-lg mb-6">Error: An error occurred. Please try again.</div>';
    }
  });
</script>
