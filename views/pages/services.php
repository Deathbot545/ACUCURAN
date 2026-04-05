<!-- SERVICES PAGE -->
<style>
  .services-shell {
    background:
      radial-gradient(1200px 500px at 0% 0%, rgba(37, 99, 235, 0.20), transparent 60%),
      radial-gradient(900px 500px at 100% 20%, rgba(15, 23, 42, 0.22), transparent 60%),
      linear-gradient(180deg, #f8fbff 0%, #eff4fb 48%, #f8fafc 100%);
  }

  .reveal {
    opacity: 0;
    transform: translateY(24px);
    transition: opacity 600ms ease, transform 600ms ease;
  }

  .reveal.visible {
    opacity: 1;
    transform: translateY(0);
  }

  .service-card {
    transform-style: preserve-3d;
    transition: transform 220ms ease, box-shadow 220ms ease;
    background: linear-gradient(165deg, rgba(255, 255, 255, 0.95), rgba(241, 245, 249, 0.92));
    box-shadow: 0 14px 40px rgba(15, 23, 42, 0.08);
  }

  .service-card::after {
    content: '';
    position: absolute;
    inset: 0;
    border-radius: inherit;
    pointer-events: none;
    background: radial-gradient(220px circle at var(--mx, 50%) var(--my, 50%), rgba(37, 99, 235, 0.22), transparent 60%);
    opacity: 0;
    transition: opacity 200ms ease;
  }

  .service-card:hover::after {
    opacity: 1;
  }

  .pricing-glow {
    position: relative;
    overflow: hidden;
  }

  .pricing-glow::before {
    content: '';
    position: absolute;
    inset: -2px;
    z-index: 0;
    border-radius: inherit;
    background: linear-gradient(110deg, rgba(37, 99, 235, 0.25), rgba(15, 23, 42, 0.16), rgba(37, 99, 235, 0.25));
    opacity: 0;
    transition: opacity 250ms ease;
  }

  .pricing-glow:hover::before {
    opacity: 1;
  }

  .pricing-glow > * {
    position: relative;
    z-index: 1;
  }

  .progress-line {
    transform: scaleX(0);
    transform-origin: left;
    transition: transform 900ms ease;
  }

  .progress-line.visible {
    transform: scaleX(1);
  }

  @media (prefers-reduced-motion: reduce) {
    .reveal,
    .service-card,
    .progress-line {
      transition: none;
    }
  }
</style>

<div class="services-shell">
  <section class="relative overflow-hidden py-20 text-slate-900">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="reveal text-center max-w-4xl mx-auto">
        <p class="inline-flex items-center px-4 py-1.5 rounded-full text-xs tracking-[0.16em] uppercase bg-blue-100 text-blue-800 font-semibold">Accounting Systems That Scale</p>
        <h1 class="mt-6 text-4xl md:text-6xl font-bold leading-tight">Services Built For Clear Financial Control</h1>
        <p class="mt-6 text-lg md:text-xl text-slate-700">From daily bookkeeping to strategic planning, every service is structured to reduce noise, improve decisions, and keep your business audit-ready.</p>
        <div class="mt-10 flex flex-col sm:flex-row justify-center gap-4">
          <a href="/contact" class="px-8 py-3.5 rounded-lg bg-blue-600 text-white font-semibold hover:bg-blue-700 transition shadow-lg shadow-blue-600/30">Book Strategy Call</a>
          <a href="#plans" class="px-8 py-3.5 rounded-lg border border-slate-300 text-slate-800 font-semibold hover:bg-slate-100 transition">Explore Pricing</a>
        </div>
      </div>

      <div class="reveal mt-14 grid grid-cols-1 md:grid-cols-3 gap-4">
        <div class="rounded-xl bg-white/80 backdrop-blur border border-slate-200 px-5 py-4">
          <p class="text-sm uppercase tracking-[0.14em] text-slate-500">Avg. Month-End Close</p>
          <p class="text-2xl font-bold mt-1 text-slate-900">3 Days</p>
        </div>
        <div class="rounded-xl bg-white/80 backdrop-blur border border-slate-200 px-5 py-4">
          <p class="text-sm uppercase tracking-[0.14em] text-slate-500">Client Retention</p>
          <p class="text-2xl font-bold mt-1 text-slate-900">96%</p>
        </div>
        <div class="rounded-xl bg-white/80 backdrop-blur border border-slate-200 px-5 py-4">
          <p class="text-sm uppercase tracking-[0.14em] text-slate-500">Report Accuracy</p>
          <p class="text-2xl font-bold mt-1 text-slate-900">99.7%</p>
        </div>
      </div>

      <div class="reveal mt-8 rounded-2xl overflow-hidden border border-slate-200 grid grid-cols-1 md:grid-cols-2">
        <img src="/images/services/bulb_notepad.jpg" alt="Notepad with light bulb sketch for strategy planning" class="w-full h-56 md:h-64 object-cover">
        <div class="relative">
          <img src="/images/services/we_hear_you.jpg" alt="Message saying we hear you" class="w-full h-56 md:h-64 object-cover">
          <div class="absolute inset-0 bg-slate-900/40 flex items-end">
            <p class="p-5 text-white text-sm md:text-base">We combine strategic thinking with close client listening before every engagement starts.</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <section class="py-12">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="reveal flex items-end justify-between gap-6 mb-8">
        <div>
          <h2 class="text-3xl md:text-4xl font-bold text-slate-900">Core Service Modules</h2>
          <p class="mt-2 text-slate-600">Move your cursor to explore each card. Scroll to reveal details progressively.</p>
        </div>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <?php foreach ($services ?? [] as $index => $service) : ?>
          <article class="reveal service-card relative rounded-2xl border border-slate-200 p-6" data-tilt style="transition-delay: <?= (int) $index * 70 ?>ms;">
            <div class="w-12 h-12 rounded-xl bg-slate-900 text-white flex items-center justify-center font-bold text-lg"><?= e($service['id'] ?? '') ?></div>
            <h3 class="mt-5 text-2xl font-bold text-slate-900"><?= e($service['title'] ?? '') ?></h3>
            <p class="mt-3 text-slate-600 leading-relaxed"><?= e($service['description'] ?? '') ?></p>
            <a href="/contact" class="inline-flex items-center mt-6 text-blue-700 font-semibold hover:text-blue-900 transition">Discuss this service <span class="ml-2">→</span></a>
          </article>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <section class="py-20">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="reveal text-center mb-14">
        <h2 id="plans" class="text-3xl md:text-4xl font-bold text-slate-900">Flexible Pricing Architecture</h2>
        <p class="mt-3 text-slate-600">Select the engagement level that matches your reporting cadence and growth stage.</p>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-3 gap-7">
        <article class="reveal pricing-glow rounded-2xl border border-slate-200 bg-white p-8">
          <h3 class="text-2xl font-bold text-slate-900">Startup</h3>
          <p class="text-slate-500 mt-1">For early-stage teams</p>
          <p class="mt-6 text-4xl font-bold text-blue-700">$299<span class="text-lg text-slate-500">/mo</span></p>
          <ul class="mt-7 space-y-3 text-slate-700">
            <li>Monthly bookkeeping</li>
            <li>Bank reconciliation</li>
            <li>Standard reports</li>
            <li>Email support</li>
          </ul>
          <a href="/contact" class="mt-8 block w-full text-center px-4 py-3 rounded-lg bg-slate-100 text-slate-900 font-semibold hover:bg-slate-200 transition">Start Startup Plan</a>
        </article>

        <article class="reveal pricing-glow rounded-2xl border-2 border-blue-600 bg-slate-900 text-white p-8 md:-translate-y-3">
          <p class="text-xs uppercase tracking-[0.2em] text-blue-200 font-semibold">Most Chosen</p>
          <h3 class="text-2xl font-bold mt-2">Professional</h3>
          <p class="text-slate-300 mt-1">For established operations</p>
          <p class="mt-6 text-4xl font-bold text-blue-300">$599<span class="text-lg text-slate-300">/mo</span></p>
          <ul class="mt-7 space-y-3 text-slate-200">
            <li>Everything in Startup</li>
            <li>Advanced management reports</li>
            <li>Tax planning support</li>
            <li>Priority monthly review</li>
          </ul>
          <a href="/contact" class="mt-8 block w-full text-center px-4 py-3 rounded-lg bg-blue-600 text-white font-semibold hover:bg-blue-700 transition">Start Professional Plan</a>
        </article>

        <article class="reveal pricing-glow rounded-2xl border border-slate-200 bg-white p-8">
          <h3 class="text-2xl font-bold text-slate-900">Enterprise</h3>
          <p class="text-slate-500 mt-1">For complex finance teams</p>
          <p class="mt-6 text-4xl font-bold text-blue-700">Custom</p>
          <ul class="mt-7 space-y-3 text-slate-700">
            <li>Dedicated advisor</li>
            <li>Payroll and compliance</li>
            <li>Custom KPI dashboards</li>
            <li>Quarterly strategy workshops</li>
          </ul>
          <a href="/contact" class="mt-8 block w-full text-center px-4 py-3 rounded-lg bg-blue-600 text-white font-semibold hover:bg-blue-700 transition">Request Enterprise Scope</a>
        </article>
      </div>
    </div>
  </section>

  <section class="py-10">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="reveal mb-8">
        <h2 class="text-3xl font-bold text-slate-900">Delivery Flow</h2>
        <p class="mt-2 text-slate-600">A transparent cycle so you always know what is happening and when.</p>
      </div>

      <div class="reveal relative rounded-2xl border border-slate-200 bg-white p-7 md:p-10 overflow-hidden">
        <img src="/images/hero/laptop_pen_phone_coffe.jpg" alt="Desk setup with laptop and coffee" class="absolute inset-0 w-full h-full object-cover opacity-[0.08] pointer-events-none">
        <div class="progress-line h-1.5 bg-gradient-to-r from-blue-600 via-slate-700 to-blue-500 rounded-full mb-10"></div>
        <div class="grid grid-cols-1 md:grid-cols-4 gap-7">
          <div>
            <p class="text-xs tracking-[0.14em] uppercase text-slate-500">Step 1</p>
            <h3 class="mt-2 font-bold text-slate-900">Discovery</h3>
            <p class="mt-2 text-slate-600 text-sm">We map systems, accounts, and reporting expectations.</p>
          </div>
          <div>
            <p class="text-xs tracking-[0.14em] uppercase text-slate-500">Step 2</p>
            <h3 class="mt-2 font-bold text-slate-900">Setup</h3>
            <p class="mt-2 text-slate-600 text-sm">We clean chart structures and automate recurring workflows.</p>
          </div>
          <div>
            <p class="text-xs tracking-[0.14em] uppercase text-slate-500">Step 3</p>
            <h3 class="mt-2 font-bold text-slate-900">Execution</h3>
            <p class="mt-2 text-slate-600 text-sm">Bookkeeping cycles run with QA checks and monthly close control.</p>
          </div>
          <div>
            <p class="text-xs tracking-[0.14em] uppercase text-slate-500">Step 4</p>
            <h3 class="mt-2 font-bold text-slate-900">Insights</h3>
            <p class="mt-2 text-slate-600 text-sm">You receive actionable reporting and strategic recommendations.</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <section class="py-20 bg-slate-900 text-white mt-12">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 text-center reveal">
      <h2 class="text-3xl md:text-4xl font-bold">Ready For Cleaner Books And Better Visibility?</h2>
      <p class="mt-4 text-slate-300 text-lg max-w-2xl mx-auto">Tell us where your current process is slowing down, and we will recommend a service stack that fits your business stage.</p>
      <div class="mt-9 flex flex-col sm:flex-row gap-4 justify-center">
        <a href="/contact" class="px-8 py-3 rounded-lg bg-blue-600 text-white font-semibold hover:bg-blue-700 transition">Request a Custom Plan</a>
        <a href="tel:<?= e($phone ?? '') ?>" class="px-8 py-3 rounded-lg border border-slate-400 text-white font-semibold hover:bg-white hover:text-slate-900 transition">Call Our Team</a>
      </div>
    </div>
  </section>
</div>

<script>
  (function () {
    const revealEls = document.querySelectorAll('.reveal');
    const revealObserver = new IntersectionObserver((entries) => {
      entries.forEach((entry) => {
        if (entry.isIntersecting) {
          entry.target.classList.add('visible');

          const progress = entry.target.querySelector('.progress-line');
          if (progress) {
            requestAnimationFrame(() => progress.classList.add('visible'));
          }

          revealObserver.unobserve(entry.target);
        }
      });
    }, { threshold: 0.15, rootMargin: '0px 0px -40px 0px' });

    revealEls.forEach((el) => revealObserver.observe(el));

    const tiltCards = document.querySelectorAll('[data-tilt]');
    tiltCards.forEach((card) => {
      card.addEventListener('mousemove', (event) => {
        const rect = card.getBoundingClientRect();
        const x = event.clientX - rect.left;
        const y = event.clientY - rect.top;
        const rotateY = ((x / rect.width) - 0.5) * 10;
        const rotateX = ((y / rect.height) - 0.5) * -10;

        card.style.setProperty('--mx', x + 'px');
        card.style.setProperty('--my', y + 'px');
        card.style.transform = 'perspective(900px) rotateX(' + rotateX.toFixed(2) + 'deg) rotateY(' + rotateY.toFixed(2) + 'deg) translateY(-4px)';
        card.style.boxShadow = '0 24px 44px rgba(15, 23, 42, 0.16)';
      });

      card.addEventListener('mouseleave', () => {
        card.style.transform = '';
        card.style.boxShadow = '';
      });
    });
  })();
</script>
