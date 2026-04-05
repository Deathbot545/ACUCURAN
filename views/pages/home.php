<!-- HOME PAGE - PREMIUM DYNAMIC REDESIGN -->
<style>
  .home-shell {
    background:
      radial-gradient(1200px 540px at 0% 0%, rgba(59, 130, 246, 0.16), transparent 62%),
      radial-gradient(900px 520px at 100% 18%, rgba(15, 23, 42, 0.16), transparent 60%),
      linear-gradient(180deg, #f8fbff 0%, #eef4fb 54%, #f8fafc 100%);
  }

  .home-reveal {
    opacity: 0;
    transform: translateY(24px);
    transition: opacity 640ms ease, transform 640ms ease;
  }

  .home-reveal.visible {
    opacity: 1;
    transform: translateY(0);
  }

  .home-tilt {
    transform-style: preserve-3d;
    transition: transform 220ms ease, box-shadow 220ms ease;
  }

  .home-tilt::after {
    content: '';
    position: absolute;
    inset: 0;
    border-radius: inherit;
    pointer-events: none;
    background: radial-gradient(210px circle at var(--mx, 50%) var(--my, 50%), rgba(37, 99, 235, 0.2), transparent 62%);
    opacity: 0;
    transition: opacity 200ms ease;
  }

  .home-tilt:hover::after {
    opacity: 1;
  }

  .stat-pulse {
    position: relative;
    overflow: hidden;
  }

  .stat-pulse::before {
    content: '';
    position: absolute;
    inset: 0;
    background: linear-gradient(120deg, transparent 0%, rgba(255, 255, 255, 0.25) 40%, transparent 80%);
    transform: translateX(-120%);
    transition: transform 900ms ease;
  }

  .stat-pulse.visible::before {
    transform: translateX(130%);
  }

  @media (prefers-reduced-motion: reduce) {
    .home-reveal,
    .home-tilt,
    .stat-pulse::before {
      transition: none;
    }
  }
</style>

<div class="home-shell">
  <section class="relative bg-slate-900 text-white py-28 overflow-hidden">
    <div class="absolute inset-0 opacity-75">
      <img id="hero-img-1" src="/images/hero/desk-setup.jpg" alt="Professional workspace" class="absolute inset-0 w-full h-full object-cover opacity-100 transition-opacity duration-1000">
      <img id="hero-img-2" src="/images/hero/documents-calculator.jpg" alt="Financial documents" class="absolute inset-0 w-full h-full object-cover opacity-0 transition-opacity duration-1000">
      <img id="hero-img-3" src="/images/hero/laptop_pen_phone_coffe.jpg" alt="Workspace with laptop, phone, and coffee" class="absolute inset-0 w-full h-full object-cover opacity-0 transition-opacity duration-1000">
      <div class="absolute inset-0 bg-gradient-to-r from-slate-950/80 via-slate-900/50 to-blue-950/70"></div>
    </div>

    <div class="relative max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="home-reveal text-center max-w-4xl mx-auto">
        <p class="inline-flex items-center px-4 py-1.5 rounded-full text-xs tracking-[0.16em] uppercase bg-blue-500/20 text-blue-100 border border-blue-300/40 font-semibold">Precision Finance Operations</p>
        <h1 class="text-5xl md:text-6xl font-bold mt-6 mb-6 leading-tight drop-shadow-lg">Financial Clarity That Moves Your Business Forward</h1>
        <p class="text-xl md:text-2xl mb-9 text-slate-100 max-w-3xl mx-auto drop-shadow-md">We run your bookkeeping engine with discipline, visibility, and strategic reporting so you can focus on growth with confidence.</p>
        <div class="flex flex-col md:flex-row gap-4 justify-center">
          <a href="/contact" class="px-8 py-4 bg-blue-600 text-white rounded-lg font-semibold hover:bg-blue-700 transition shadow-lg shadow-blue-700/30 inline-block">Book a Strategy Session</a>
          <a href="tel:<?= e($phone ?? '') ?>" class="px-8 py-4 border-2 border-blue-300 text-white rounded-lg font-semibold hover:bg-blue-600 hover:border-blue-600 transition inline-block">Call Our Team</a>
        </div>
      </div>
    </div>

    <div class="absolute bottom-8 left-0 right-0 flex justify-center gap-3 z-10">
      <button onclick="showHeroImage(1)" class="w-3 h-3 rounded-full bg-blue-400 opacity-95 hover:opacity-100 transition" id="indicator-1"></button>
      <button onclick="showHeroImage(2)" class="w-3 h-3 rounded-full bg-white opacity-55 hover:opacity-85 transition" id="indicator-2"></button>
      <button onclick="showHeroImage(3)" class="w-3 h-3 rounded-full bg-white opacity-55 hover:opacity-85 transition" id="indicator-3"></button>
    </div>
  </section>

  <section class="py-14">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div class="home-reveal stat-pulse rounded-xl border border-slate-200 bg-white/85 backdrop-blur px-5 py-5">
          <p class="text-xs uppercase tracking-[0.14em] text-slate-500">Clients Served</p>
          <p class="text-3xl font-bold mt-1 text-slate-900" data-count="500">0</p>
        </div>
        <div class="home-reveal stat-pulse rounded-xl border border-slate-200 bg-white/85 backdrop-blur px-5 py-5" style="transition-delay: 80ms;">
          <p class="text-xs uppercase tracking-[0.14em] text-slate-500">Reporting Accuracy</p>
          <p class="text-3xl font-bold mt-1 text-slate-900" data-count="99.7" data-suffix="%">0</p>
        </div>
        <div class="home-reveal stat-pulse rounded-xl border border-slate-200 bg-white/85 backdrop-blur px-5 py-5" style="transition-delay: 150ms;">
          <p class="text-xs uppercase tracking-[0.14em] text-slate-500">Avg Month-End Close</p>
          <p class="text-3xl font-bold mt-1 text-slate-900" data-count="3" data-suffix=" days">0</p>
        </div>
      </div>
    </div>
  </section>

  <section class="py-16 bg-white/65 backdrop-blur-sm">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="home-reveal text-center mb-12">
        <h2 class="text-4xl font-bold text-slate-900">Why Teams Choose BookKeep</h2>
        <p class="text-slate-600 mt-3 text-lg">Built for founders and operators who want control, not guesswork.</p>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-3 gap-7">
        <article class="home-reveal home-tilt relative rounded-2xl border border-slate-200 bg-white p-7">
          <p class="text-xs uppercase tracking-[0.14em] text-slate-500">01</p>
          <h3 class="text-2xl font-bold text-slate-900 mt-3">Compliance Discipline</h3>
          <p class="text-slate-600 mt-3">Every record and report follows a consistent close process so you stay prepared for lenders, investors, and tax deadlines.</p>
        </article>

        <article class="home-reveal home-tilt relative rounded-2xl border border-slate-200 bg-white p-7" style="transition-delay: 80ms;">
          <p class="text-xs uppercase tracking-[0.14em] text-slate-500">02</p>
          <h3 class="text-2xl font-bold text-slate-900 mt-3">Operational Efficiency</h3>
          <p class="text-slate-600 mt-3">We systemize repetitive accounting work so your leadership team can spend more time on delivery, sales, and growth.</p>
        </article>

        <article class="home-reveal home-tilt relative rounded-2xl border border-slate-200 bg-white p-7" style="transition-delay: 150ms;">
          <p class="text-xs uppercase tracking-[0.14em] text-slate-500">03</p>
          <h3 class="text-2xl font-bold text-slate-900 mt-3">Decision-Grade Insights</h3>
          <p class="text-slate-600 mt-3">Clear monthly reporting translates data into action so you can make confident financial and operational decisions.</p>
        </article>
      </div>
    </div>
  </section>

  <section class="py-20">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="home-reveal flex flex-col md:flex-row md:items-end justify-between mb-10 gap-5">
        <div>
          <h2 class="text-4xl font-bold text-slate-900">Core Services Snapshot</h2>
          <p class="text-slate-600 mt-3">Hover each card to explore with depth interaction.</p>
        </div>
        <a href="/services" class="inline-flex px-5 py-2.5 rounded-lg bg-blue-600 text-white font-semibold hover:bg-blue-700 transition shadow-md shadow-blue-600/25">View Full Services</a>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-2 gap-7">
        <article class="home-reveal home-tilt relative rounded-2xl border border-slate-200 bg-white p-8">
          <h3 class="text-2xl font-bold mb-3 text-slate-900">Bookkeeping Operations</h3>
          <p class="text-slate-600 mb-5">Bank reconciliation, ledger control, clean categorization, and reliable close cycles for stable monthly reporting.</p>
          <a href="/services" class="text-blue-700 font-semibold hover:text-blue-900 transition">Learn more →</a>
        </article>

        <article class="home-reveal home-tilt relative rounded-2xl border border-slate-200 bg-white p-8" style="transition-delay: 80ms;">
          <h3 class="text-2xl font-bold mb-3 text-slate-900">Tax Planning & Readiness</h3>
          <p class="text-slate-600 mb-5">Forecast tax impact ahead of time and structure records to reduce surprises and keep filings efficient.</p>
          <a href="/services" class="text-blue-700 font-semibold hover:text-blue-900 transition">Learn more →</a>
        </article>

        <article class="home-reveal home-tilt relative rounded-2xl border border-slate-200 bg-white p-8" style="transition-delay: 140ms;">
          <h3 class="text-2xl font-bold mb-3 text-slate-900">Financial Reporting</h3>
          <p class="text-slate-600 mb-5">Timely, lender-ready statements and management views that highlight trends, margins, and cash movement.</p>
          <a href="/services" class="text-blue-700 font-semibold hover:text-blue-900 transition">Learn more →</a>
        </article>

        <article class="home-reveal home-tilt relative rounded-2xl border border-slate-200 bg-white p-8" style="transition-delay: 200ms;">
          <h3 class="text-2xl font-bold mb-3 text-slate-900">Advisory & Planning</h3>
          <p class="text-slate-600 mb-5">Translate numbers into strategy with guidance on pricing, cost control, and capital allocation decisions.</p>
          <a href="/services" class="text-blue-700 font-semibold hover:text-blue-900 transition">Learn more →</a>
        </article>
      </div>

    </div>
  </section>

  <section class="py-16 bg-white">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="home-reveal text-center mb-10">
        <h2 class="text-3xl font-bold text-slate-900">Insights & Resources</h2>
        <p class="text-slate-600 mt-3">Practical finance content for owners and operators.</p>
      </div>

      <div class="home-reveal rounded-2xl border border-slate-200 bg-slate-50 p-6 md:p-8">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-7 items-center">
          <div>
            <p class="text-slate-600">We publish tips on bookkeeping systems, reporting best practices, and tax planning workflows to help you make stronger decisions each month.</p>
            <a href="/blog" class="inline-block mt-7 px-8 py-3 bg-blue-600 text-white rounded-lg font-semibold hover:bg-blue-700 transition">Read Our Blog</a>
          </div>
          <div class="rounded-xl overflow-hidden h-60 md:h-64">
            <img src="/images/hero/book_coffe_laptop_writting.jpg" alt="Writing financial notes beside coffee and laptop" class="w-full h-full object-cover">
          </div>
        </div>
      </div>
    </div>
  </section>

  <section class="bg-slate-900 text-white py-20">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 text-center home-reveal">
      <h2 class="text-4xl font-bold mb-4">Need A Finance Partner You Can Rely On?</h2>
      <p class="text-xl mb-9 text-slate-300">Let us design a bookkeeping structure tailored to your current stage and growth goals.</p>
      <div class="flex flex-col md:flex-row gap-4 justify-center">
        <a href="/contact" class="px-8 py-4 bg-blue-600 text-white rounded-lg font-semibold hover:bg-blue-700 transition inline-block">Get in Touch</a>
        <a href="tel:<?= e($phone ?? '') ?>" class="px-8 py-4 border-2 border-slate-400 text-white rounded-lg font-semibold hover:bg-white hover:text-slate-900 transition inline-block">Call Us Today</a>
      </div>
    </div>
  </section>
</div>

<script>
  let currentHeroImage = 1;

  function showHeroImage(imageNum) {
    document.getElementById('hero-img-1').style.opacity = '0';
    document.getElementById('hero-img-2').style.opacity = '0';
    document.getElementById('hero-img-3').style.opacity = '0';

    document.getElementById('indicator-1').style.opacity = '0.55';
    document.getElementById('indicator-2').style.opacity = '0.55';
    document.getElementById('indicator-3').style.opacity = '0.55';

    document.getElementById('hero-img-' + imageNum).style.opacity = '1';
    document.getElementById('indicator-' + imageNum).style.opacity = '1';

    currentHeroImage = imageNum;
  }

  setInterval(() => {
    currentHeroImage = currentHeroImage === 3 ? 1 : currentHeroImage + 1;
    showHeroImage(currentHeroImage);
  }, 5000);

  (function () {
    const revealEls = document.querySelectorAll('.home-reveal');
    const revealObserver = new IntersectionObserver((entries) => {
      entries.forEach((entry) => {
        if (!entry.isIntersecting) {
          return;
        }

        entry.target.classList.add('visible');
        entry.target.querySelectorAll('.stat-pulse').forEach((el) => el.classList.add('visible'));
        revealObserver.unobserve(entry.target);
      });
    }, { threshold: 0.14, rootMargin: '0px 0px -35px 0px' });

    revealEls.forEach((el) => revealObserver.observe(el));

    const tiltCards = document.querySelectorAll('.home-tilt');
    tiltCards.forEach((card) => {
      card.addEventListener('mousemove', (event) => {
        const rect = card.getBoundingClientRect();
        const x = event.clientX - rect.left;
        const y = event.clientY - rect.top;
        const rotateY = ((x / rect.width) - 0.5) * 9;
        const rotateX = ((y / rect.height) - 0.5) * -9;

        card.style.setProperty('--mx', x + 'px');
        card.style.setProperty('--my', y + 'px');
        card.style.transform = 'perspective(900px) rotateX(' + rotateX.toFixed(2) + 'deg) rotateY(' + rotateY.toFixed(2) + 'deg) translateY(-4px)';
        card.style.boxShadow = '0 22px 42px rgba(15, 23, 42, 0.15)';
      });

      card.addEventListener('mouseleave', () => {
        card.style.transform = '';
        card.style.boxShadow = '';
      });
    });

    const countEls = document.querySelectorAll('[data-count]');
    const countObserver = new IntersectionObserver((entries) => {
      entries.forEach((entry) => {
        if (!entry.isIntersecting) {
          return;
        }

        const el = entry.target;
        const target = Number(el.getAttribute('data-count'));
        const suffix = el.getAttribute('data-suffix') || '';
        const isDecimal = String(target).includes('.');
        const duration = 1100;
        const start = performance.now();

        function tick(now) {
          const progress = Math.min((now - start) / duration, 1);
          const value = target * progress;
          el.textContent = (isDecimal ? value.toFixed(1) : Math.round(value)) + suffix;
          if (progress < 1) {
            requestAnimationFrame(tick);
          }
        }

        requestAnimationFrame(tick);
        countObserver.unobserve(el);
      });
    }, { threshold: 0.4 });

    countEls.forEach((el) => countObserver.observe(el));
  })();
</script>
