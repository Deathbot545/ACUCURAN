<!-- ABOUT PAGE - DYNAMIC REDESIGN -->
<style>
  .about-shell {
    background:
      radial-gradient(1200px 520px at 0% 0%, rgba(59, 130, 246, 0.17), transparent 62%),
      radial-gradient(900px 460px at 100% 18%, rgba(15, 23, 42, 0.16), transparent 60%),
      linear-gradient(180deg, #f8fbff 0%, #eef4fb 52%, #f8fafc 100%);
  }

  .about-reveal {
    opacity: 0;
    transform: translateY(24px);
    transition: opacity 640ms ease, transform 640ms ease;
  }

  .about-reveal.visible {
    opacity: 1;
    transform: translateY(0);
  }

  .about-tilt {
    transform-style: preserve-3d;
    transition: transform 220ms ease, box-shadow 220ms ease;
  }

  .about-tilt::after {
    content: '';
    position: absolute;
    inset: 0;
    border-radius: inherit;
    pointer-events: none;
    background: radial-gradient(220px circle at var(--mx, 50%) var(--my, 50%), rgba(37, 99, 235, 0.2), transparent 62%);
    opacity: 0;
    transition: opacity 200ms ease;
  }

  .about-tilt:hover::after {
    opacity: 1;
  }

  @media (prefers-reduced-motion: reduce) {
    .about-reveal,
    .about-tilt {
      transition: none;
    }
  }
</style>

<div class="about-shell">
  <section class="py-20 text-slate-900">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="about-reveal text-center max-w-4xl mx-auto">
        <p class="inline-flex items-center px-4 py-1.5 rounded-full text-xs tracking-[0.16em] uppercase bg-blue-100 text-blue-800 font-semibold">Inside Accuran</p>
        <h1 class="mt-6 text-4xl md:text-6xl font-bold">Built On Precision, Trust, And Long-Term Partnership</h1>
        <p class="mt-6 text-lg md:text-xl text-slate-700">Accuran helps businesses run cleaner books, stronger reporting systems, and better decision workflows every month.</p>
      </div>
    </div>
  </section>

  <section class="py-8">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div class="about-reveal rounded-xl border border-slate-200 bg-white/85 backdrop-blur px-5 py-5">
          <p class="text-xs uppercase tracking-[0.14em] text-slate-500">Year Founded</p>
          <p class="text-3xl font-bold mt-1 text-slate-900">2015</p>
        </div>
        <div class="about-reveal rounded-xl border border-slate-200 bg-white/85 backdrop-blur px-5 py-5" style="transition-delay: 80ms;">
          <p class="text-xs uppercase tracking-[0.14em] text-slate-500">Businesses Supported</p>
          <p class="text-3xl font-bold mt-1 text-slate-900">500+</p>
        </div>
        <div class="about-reveal rounded-xl border border-slate-200 bg-white/85 backdrop-blur px-5 py-5" style="transition-delay: 140ms;">
          <p class="text-xs uppercase tracking-[0.14em] text-slate-500">Client Retention</p>
          <p class="text-3xl font-bold mt-1 text-slate-900">98%</p>
        </div>
      </div>
    </div>
  </section>

  <section class="py-16 bg-white/65 backdrop-blur-sm">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="grid grid-cols-1 md:grid-cols-2 gap-12 items-center">
        <div class="about-reveal">
          <h2 class="text-3xl md:text-4xl font-bold mb-6 text-slate-900">Our Story</h2>
          <p class="text-slate-600 mb-4">Accuran was built around a simple commitment: give businesses access to reliable, professional bookkeeping and advisory support without unnecessary complexity.</p>
          <p class="text-slate-600 mb-4">What began as a focused practice led by two co-founders has grown into a trusted partner for startups, small teams, and established companies that need consistent financial control.</p>
          <p class="text-slate-600">Today, we maintain the same standards that built our reputation: accuracy, responsiveness, and systems that scale with your business.</p>
        </div>
        <div class="about-reveal about-tilt relative rounded-2xl border border-slate-200 overflow-hidden h-[22rem]">
          <img src="/images/team/team1.jpg" alt="Bookkeeping team collaborating at a desk" class="w-full h-full object-cover">
          <div class="absolute inset-0 bg-gradient-to-t from-slate-900/80 via-slate-900/35 to-transparent p-8 flex flex-col justify-end text-white">
            <p class="text-xs uppercase tracking-[0.16em] text-blue-200">Our Team</p>
            <h3 class="text-3xl font-bold mt-3">Clarity For Better Business Decisions</h3>
            <p class="mt-3 text-slate-200">Collaborative experts translating numbers into practical actions.</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <section class="py-16">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="about-reveal text-center mb-12">
        <h2 class="text-4xl font-bold text-slate-900">Our Values</h2>
        <p class="mt-3 text-slate-600">The standards behind every report and recommendation we deliver.</p>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-3 gap-7">
        <article class="about-reveal about-tilt relative rounded-2xl border border-slate-200 bg-white p-8">
          <p class="text-xs tracking-[0.14em] uppercase text-slate-500">01</p>
          <h3 class="text-2xl font-bold mt-3 text-slate-900">Integrity</h3>
          <p class="mt-3 text-slate-600">Your financial information is handled with strict confidentiality and consistent professional ethics.</p>
          <img src="/images/services/turns_idea_into_reallity.jpg" alt="Turns ideas into reality visual" class="mt-5 w-full h-32 object-cover rounded-lg">
        </article>
        <article class="about-reveal about-tilt relative rounded-2xl border border-slate-200 bg-white p-8" style="transition-delay: 80ms;">
          <p class="text-xs tracking-[0.14em] uppercase text-slate-500">02</p>
          <h3 class="text-2xl font-bold mt-3 text-slate-900">Excellence</h3>
          <p class="mt-3 text-slate-600">Every deliverable goes through structured QA checks so quality is predictable and repeatable.</p>
          <img src="/images/services/big_dreams.jpg" alt="Big dreams visual" class="mt-5 w-full h-32 object-cover rounded-lg">
        </article>
        <article class="about-reveal about-tilt relative rounded-2xl border border-slate-200 bg-white p-8 overflow-hidden" style="transition-delay: 140ms;">
          <p class="text-xs tracking-[0.14em] uppercase text-slate-500">03</p>
          <h3 class="text-2xl font-bold mt-3 text-slate-900">Partnership</h3>
          <p class="mt-3 text-slate-600">We align financial operations with your goals so bookkeeping supports strategy, not just compliance.</p>
          <img src="/images/services/bulb_notepad.jpg" alt="Light bulb drawing on notepad representing ideas" class="mt-5 w-full h-32 object-cover rounded-lg">
        </article>
      </div>
    </div>
  </section>

  <section class="py-16 bg-white">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="about-reveal text-center mb-12">
        <h2 class="text-4xl font-bold text-slate-900">Meet The Co-Founders</h2>
        <p class="mt-3 text-slate-600">The people behind the work, each bringing deep technical and advisory experience to the firm.</p>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-2 gap-7">
        <article class="about-reveal about-tilt relative rounded-2xl border border-slate-200 bg-slate-50 p-8 overflow-hidden">
          <div class="flex items-start justify-between gap-4">
            <div>
              <p class="text-xs tracking-[0.14em] uppercase text-slate-500">Co-Founder</p>
              <h3 class="text-3xl font-bold mt-2 text-slate-900">Gihani Rangika</h3>
              <p class="mt-2 text-slate-600">[ACMA, CGMA, MBA]</p>
            </div>
            <div class="w-16 h-16 rounded-full bg-gradient-to-br from-amber-300 to-slate-700 text-white flex items-center justify-center text-xl font-bold shadow-sm">GR</div>
          </div>

          <div class="mt-6 space-y-3 text-slate-700">
            <div class="flex items-center gap-3">
              <span class="inline-flex w-9 h-9 items-center justify-center rounded-full bg-slate-900 text-white text-sm font-semibold">📞</span>
              <a href="tel:+94777362518" class="hover:text-blue-700 transition">+94 777 362518</a>
            </div>
            <div class="flex items-center gap-3">
              <span class="inline-flex w-9 h-9 items-center justify-center rounded-full bg-slate-900 text-white text-sm font-semibold">✉</span>
              <a href="mailto:gihani@accuran.com.lk" class="hover:text-blue-700 transition">gihani@accuran.com.lk</a>
            </div>
            <div class="flex items-center gap-3">
              <span class="inline-flex w-9 h-9 items-center justify-center rounded-full bg-slate-900 text-white text-sm font-semibold">🌐</span>
              <a href="https://accuran.com.lk" target="_blank" rel="noreferrer" class="hover:text-blue-700 transition">www.accuran.com.lk</a>
            </div>
            <div class="flex items-center gap-3">
              <span class="inline-flex w-9 h-9 items-center justify-center rounded-full bg-slate-900 text-white text-sm font-semibold">📍</span>
              <span>Sri Lanka</span>
            </div>
          </div>

          <p class="mt-6 text-sm text-slate-500">Gihani leads the firm with a focus on financial discipline, clarity, and client-first execution.</p>
        </article>

        <article class="about-reveal about-tilt relative rounded-2xl border border-slate-200 bg-slate-50 p-8 overflow-hidden" style="transition-delay: 80ms;">
          <div class="flex items-start justify-between gap-4">
            <div>
              <p class="text-xs tracking-[0.14em] uppercase text-slate-500">Co-Founder</p>
              <h3 class="text-3xl font-bold mt-2 text-slate-900">Nirmani Iddamalgoda</h3>
              <p class="mt-2 text-slate-600">[CPA, ACMA, CGMA]</p>
            </div>
            <div class="w-16 h-16 rounded-full bg-gradient-to-br from-amber-300 to-slate-700 text-white flex items-center justify-center text-xl font-bold shadow-sm">NI</div>
          </div>

          <div class="mt-6 space-y-3 text-slate-700">
            <div class="flex items-center gap-3">
              <span class="inline-flex w-9 h-9 items-center justify-center rounded-full bg-slate-900 text-white text-sm font-semibold">📞</span>
              <a href="tel:+94767991917" class="hover:text-blue-700 transition">+94 76 799 1917</a>
            </div>
            <div class="flex items-center gap-3">
              <span class="inline-flex w-9 h-9 items-center justify-center rounded-full bg-slate-900 text-white text-sm font-semibold">✉</span>
              <a href="mailto:nirmani@accuran.com.lk" class="hover:text-blue-700 transition">nirmani@accuran.com.lk</a>
            </div>
            <div class="flex items-center gap-3">
              <span class="inline-flex w-9 h-9 items-center justify-center rounded-full bg-slate-900 text-white text-sm font-semibold">🌐</span>
              <a href="https://accuran.com.lk" target="_blank" rel="noreferrer" class="hover:text-blue-700 transition">www.accuran.com.lk</a>
            </div>
            <div class="flex items-center gap-3">
              <span class="inline-flex w-9 h-9 items-center justify-center rounded-full bg-slate-900 text-white text-sm font-semibold">📍</span>
              <span>Sri Lanka</span>
            </div>
          </div>

          <p class="mt-6 text-sm text-slate-500">Nirmani brings precision in controls, reporting, and process design across client engagements.</p>
        </article>
      </div>
    </div>
  </section>

  <section class="bg-slate-900 text-white py-20 mt-8">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 text-center about-reveal">
      <h2 class="text-4xl font-bold mb-4">Ready To Build Financial Operations You Can Trust?</h2>
      <p class="text-xl mb-9 text-slate-300">Schedule a consultation and we will map a bookkeeping process tailored to your business stage.</p>
      <div class="flex flex-col md:flex-row gap-4 justify-center">
        <a href="/contact" class="px-8 py-3.5 bg-blue-600 text-white rounded-lg font-semibold hover:bg-blue-700 transition inline-block">Get in Touch</a>
        <a href="tel:<?= e($phone ?? '') ?>" class="px-8 py-3.5 border-2 border-slate-400 text-white rounded-lg font-semibold hover:bg-white hover:text-slate-900 transition inline-block">Call Our Team</a>
      </div>
    </div>
  </section>
</div>

<script>
  (function () {
    const revealEls = document.querySelectorAll('.about-reveal');
    const revealObserver = new IntersectionObserver((entries) => {
      entries.forEach((entry) => {
        if (entry.isIntersecting) {
          entry.target.classList.add('visible');
          revealObserver.unobserve(entry.target);
        }
      });
    }, { threshold: 0.15, rootMargin: '0px 0px -35px 0px' });

    revealEls.forEach((el) => revealObserver.observe(el));

    const tiltCards = document.querySelectorAll('.about-tilt');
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
</script>
