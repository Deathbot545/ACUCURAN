<!-- BLOG LIST PAGE - DYNAMIC REDESIGN -->
<style>
  .blog-shell {
    background:
      radial-gradient(1200px 520px at 0% 0%, rgba(59, 130, 246, 0.16), transparent 62%),
      radial-gradient(900px 460px at 100% 16%, rgba(15, 23, 42, 0.16), transparent 58%),
      linear-gradient(180deg, #f8fbff 0%, #eef4fb 52%, #f8fafc 100%);
  }

  .blog-reveal {
    opacity: 0;
    transform: translateY(24px);
    transition: opacity 640ms ease, transform 640ms ease;
  }

  .blog-reveal.visible {
    opacity: 1;
    transform: translateY(0);
  }

  .blog-tilt {
    transform-style: preserve-3d;
    transition: transform 220ms ease, box-shadow 220ms ease;
  }

  .blog-tilt::after {
    content: '';
    position: absolute;
    inset: 0;
    border-radius: inherit;
    pointer-events: none;
    background: radial-gradient(220px circle at var(--mx, 50%) var(--my, 50%), rgba(37, 99, 235, 0.2), transparent 62%);
    opacity: 0;
    transition: opacity 200ms ease;
  }

  .blog-tilt:hover::after {
    opacity: 1;
  }

  @media (prefers-reduced-motion: reduce) {
    .blog-reveal,
    .blog-tilt {
      transition: none;
    }
  }
</style>

<div class="blog-shell">
  <section class="py-20 text-slate-900">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="blog-reveal grid grid-cols-1 md:grid-cols-2 gap-8 items-center">
        <div>
          <p class="inline-flex items-center px-4 py-1.5 rounded-full text-xs tracking-[0.16em] uppercase bg-blue-100 text-blue-800 font-semibold">Insights Hub</p>
          <h1 class="mt-6 text-4xl md:text-6xl font-bold">Finance Insights For Smarter Decisions</h1>
          <p class="mt-6 text-lg md:text-xl text-slate-700">Practical guidance on bookkeeping systems, tax preparation workflows, and reporting discipline for growing businesses.</p>
        </div>
        <div class="rounded-2xl overflow-hidden border border-slate-200 h-72 md:h-80">
          <img src="/images/blog/read_more.jpg" alt="Read more visual" class="w-full h-full object-cover">
        </div>
      </div>
    </div>
  </section>

  <section class="pb-16">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
      <?php if (!empty($posts)) : ?>
        <div class="space-y-7">
          <?php foreach ($posts as $index => $post) : ?>
            <article class="blog-reveal blog-tilt relative rounded-2xl border border-slate-200 bg-white p-8" style="transition-delay: <?= (int) $index * 80 ?>ms;">
              <div class="flex flex-col md:flex-row md:justify-between md:items-start gap-4 mb-4">
                <div>
                  <p class="text-xs uppercase tracking-[0.14em] text-slate-500">Article</p>
                  <h2 class="text-2xl md:text-3xl font-bold mt-1"><a href="/blog/<?= e($post['slug'] ?? '') ?>" class="text-slate-900 hover:text-blue-700 transition"><?= e($post['title'] ?? '') ?></a></h2>
                  <p class="text-slate-500 text-sm mt-2"><?= e(format_date($post['createdAt'] ?? '', 'F j, Y')) ?></p>
                </div>
                <?php if (!empty($isAdminAuthenticated)) : ?>
                  <a href="/admin/edit/<?= e($post['slug'] ?? '') ?>" class="text-sm text-slate-400 hover:text-slate-600">Edit</a>
                <?php endif; ?>
              </div>
              <p class="text-slate-600 mb-5"><?= e($post['excerpt'] ?? '') ?></p>
              <a href="/blog/<?= e($post['slug'] ?? '') ?>" class="inline-flex items-center text-blue-700 font-semibold hover:text-blue-900 transition">Read article <span class="ml-2">→</span></a>
            </article>
          <?php endforeach; ?>
        </div>
      <?php else : ?>
        <div class="blog-reveal rounded-2xl border border-slate-200 bg-white p-12 text-center">
          <p class="text-slate-700 text-2xl font-semibold">No articles published yet</p>
          <p class="text-slate-500 mt-2">Check back soon for practical bookkeeping and accounting insights.</p>
          <a href="/admin" class="mt-5 inline-block text-blue-700 hover:text-blue-900 font-semibold">Go to Admin</a>
        </div>
      <?php endif; ?>
    </div>
  </section>

  <section class="bg-slate-900 text-white py-16 relative overflow-hidden">
    <img src="/images/hero/book_coffe_laptop_writting.jpg" alt="Writing desk for blog inspiration" class="absolute inset-0 w-full h-full object-cover opacity-20">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 text-center blog-reveal">
      <h2 class="text-3xl font-bold mb-4">Want New Insights In Your Inbox?</h2>
      <p class="text-slate-300 text-lg mb-8">Subscribe for practical finance systems and reporting tips.</p>
      <form class="max-w-md mx-auto flex flex-col sm:flex-row gap-2">
        <input type="email" placeholder="Enter your email" class="flex-1 px-4 py-3 rounded-lg text-slate-900 focus:outline-none" required>
        <button type="submit" class="px-6 py-3 bg-blue-600 text-white rounded-lg font-semibold hover:bg-blue-700 transition">Subscribe</button>
      </form>
    </div>
  </section>
</div>

<script>
  (function () {
    const revealEls = document.querySelectorAll('.blog-reveal');
    const revealObserver = new IntersectionObserver((entries) => {
      entries.forEach((entry) => {
        if (entry.isIntersecting) {
          entry.target.classList.add('visible');
          revealObserver.unobserve(entry.target);
        }
      });
    }, { threshold: 0.15, rootMargin: '0px 0px -35px 0px' });

    revealEls.forEach((el) => revealObserver.observe(el));

    const tiltCards = document.querySelectorAll('.blog-tilt');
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
