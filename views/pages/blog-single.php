<!-- BLOG SINGLE PAGE - DYNAMIC REDESIGN -->
<style>
  .single-shell {
    background:
      radial-gradient(1100px 500px at 0% 0%, rgba(59, 130, 246, 0.16), transparent 60%),
      radial-gradient(900px 460px at 100% 16%, rgba(15, 23, 42, 0.16), transparent 58%),
      linear-gradient(180deg, #f8fbff 0%, #eef4fb 52%, #f8fafc 100%);
  }

  .single-reveal {
    opacity: 0;
    transform: translateY(24px);
    transition: opacity 640ms ease, transform 640ms ease;
  }

  .single-reveal.visible {
    opacity: 1;
    transform: translateY(0);
  }

  .single-tilt {
    transform-style: preserve-3d;
    transition: transform 220ms ease, box-shadow 220ms ease;
  }

  .single-tilt::after {
    content: '';
    position: absolute;
    inset: 0;
    border-radius: inherit;
    pointer-events: none;
    background: radial-gradient(220px circle at var(--mx, 50%) var(--my, 50%), rgba(37, 99, 235, 0.2), transparent 62%);
    opacity: 0;
    transition: opacity 200ms ease;
  }

  .single-tilt:hover::after {
    opacity: 1;
  }

  .article-content p {
    margin-top: 0.9rem;
    line-height: 1.8;
    color: #334155;
  }

  @media (prefers-reduced-motion: reduce) {
    .single-reveal,
    .single-tilt {
      transition: none;
    }
  }
</style>

<div class="single-shell py-16">
  <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
    <article class="single-reveal bg-white rounded-2xl border border-slate-200 p-8 md:p-10 shadow-sm">
      <header class="mb-8 border-b border-slate-200 pb-6">
        <p class="inline-flex items-center px-3 py-1 rounded-full text-xs uppercase tracking-[0.14em] bg-blue-100 text-blue-800 font-semibold">Article</p>
        <h1 class="text-4xl md:text-5xl font-bold mt-4 text-slate-900"><?= e($post['title'] ?? '') ?></h1>
        <div class="mt-5 flex flex-col md:flex-row md:items-center md:justify-between gap-4 text-slate-600">
          <div>
            <p>Published on <?= e(format_date($post['createdAt'] ?? '', 'F j, Y')) ?></p>
            <?php if (!empty($post['updatedAt']) && ($post['updatedAt'] ?? '') !== ($post['createdAt'] ?? '')) : ?>
              <p class="text-sm">Updated on <?= e(format_date($post['updatedAt'] ?? '', 'F j, Y')) ?></p>
            <?php endif; ?>
          </div>
          <?php if (!empty($isAdminAuthenticated)) : ?>
            <div class="space-x-4 text-sm font-semibold">
              <a href="/admin/edit/<?= e($post['slug'] ?? '') ?>" class="text-blue-700 hover:text-blue-900">Edit</a>
              <a href="/admin/delete/<?= e($post['slug'] ?? '') ?>" class="text-red-600 hover:text-red-800" onclick="return confirm('Delete this post?')">Delete</a>
            </div>
          <?php endif; ?>
        </div>
      </header>

      <div class="article-content text-base md:text-lg">
        <?php foreach (preg_split('/\r\n|\r|\n/', (string) ($post['content'] ?? '')) ?: [] as $paragraph) : ?>
          <?php $paragraph = trim((string) $paragraph); ?>
          <?php if ($paragraph !== '') : ?>
            <p><?= e($paragraph) ?></p>
          <?php endif; ?>
        <?php endforeach; ?>
      </div>

      <div class="border-t border-slate-200 pt-6 mt-10">
        <a href="/blog" class="text-blue-700 hover:text-blue-900 font-semibold">Back to all articles</a>
      </div>
    </article>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-5 mt-7">
      <a href="/contact" class="single-reveal single-tilt relative rounded-2xl border border-slate-200 bg-slate-900 text-white p-7" style="transition-delay: 80ms;">
        <p class="text-xs uppercase tracking-[0.14em] text-slate-300">Consultation</p>
        <h3 class="text-2xl font-bold mt-2">Need Help Applying This?</h3>
        <p class="text-slate-300 mt-2">Talk with our team about implementing these ideas in your business.</p>
      </a>
      <a href="/blog" class="single-reveal single-tilt relative rounded-2xl border border-slate-200 bg-white p-7 overflow-hidden" style="transition-delay: 140ms;">
        <img src="/images/blog/read_more.jpg" alt="Read more concept" class="absolute inset-0 w-full h-full object-cover opacity-20">
        <p class="text-xs uppercase tracking-[0.14em] text-slate-500">Explore</p>
        <h3 class="text-2xl font-bold mt-2 text-slate-900">Read More Insights</h3>
        <p class="text-slate-600 mt-2">Browse additional articles on reporting, bookkeeping, and tax planning.</p>
      </a>
    </div>
  </div>
</div>

<script>
  (function () {
    const revealEls = document.querySelectorAll('.single-reveal');
    const revealObserver = new IntersectionObserver((entries) => {
      entries.forEach((entry) => {
        if (entry.isIntersecting) {
          entry.target.classList.add('visible');
          revealObserver.unobserve(entry.target);
        }
      });
    }, { threshold: 0.15, rootMargin: '0px 0px -35px 0px' });

    revealEls.forEach((el) => revealObserver.observe(el));

    const tiltCards = document.querySelectorAll('.single-tilt');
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
