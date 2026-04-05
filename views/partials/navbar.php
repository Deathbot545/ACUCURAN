<!-- NAVBAR -->
<style>
  .nav-glass {
    background: rgba(255, 255, 255, 0.82);
    backdrop-filter: blur(10px);
    border-bottom: 1px solid rgba(148, 163, 184, 0.35);
  }

  .nav-link {
    position: relative;
  }

  .brand-logo {
    width: auto;
    height: 78px;
    object-fit: contain;
  }

  .brand-logo-mobile {
    width: auto;
    height: 56px;
    object-fit: contain;
  }

  .nav-link::after {
    content: '';
    position: absolute;
    left: 0;
    bottom: -6px;
    width: 100%;
    height: 2px;
    background: linear-gradient(90deg, #2563eb, #1e293b);
    transform: scaleX(0);
    transform-origin: left;
    transition: transform 180ms ease;
  }

  .nav-link:hover::after {
    transform: scaleX(1);
  }

  @media (prefers-reduced-motion: reduce) {
    .nav-link::after {
      transition: none;
    }
  }
</style>

<nav class="nav-glass sticky top-0 z-50 shadow-sm">
  <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="flex justify-between items-center py-2 md:py-2.5">
      <div class="flex-shrink-0">
        <a href="/" class="inline-flex items-center" aria-label="Accuran Home">
          <img src="/images/logo/accuran-logo-cropped-320.png" alt="Accuran" class="brand-logo hidden sm:block">
          <img src="/images/logo/accuran-logo-cropped-220.png" alt="Accuran" class="brand-logo-mobile sm:hidden">
        </a>
      </div>

      <div class="hidden md:flex items-center space-x-7">
        <a href="/" class="nav-link text-slate-700 hover:text-blue-700 font-medium transition">Home</a>
        <a href="/services" class="nav-link text-slate-700 hover:text-blue-700 font-medium transition">Services</a>
        <a href="/about" class="nav-link text-slate-700 hover:text-blue-700 font-medium transition">About</a>
        <a href="/blog" class="nav-link text-slate-700 hover:text-blue-700 font-medium transition">Blog</a>
        <a href="/contact" class="nav-link text-slate-700 hover:text-blue-700 font-medium transition">Contact</a>
      </div>

      <div class="hidden md:flex items-center space-x-3">
        <a href="tel:<?= e($phone ?? '') ?>" class="px-4 py-2.5 rounded-lg border border-slate-300 text-slate-800 hover:bg-slate-100 transition text-sm font-semibold">Call</a>
        <a href="mailto:<?= e($email ?? '') ?>" class="px-4 py-2.5 rounded-lg bg-blue-600 text-white hover:bg-blue-700 transition text-sm font-semibold shadow-md shadow-blue-600/25">Email</a>
      </div>

      <div class="md:hidden">
        <button id="mobileMenuBtn" class="inline-flex items-center justify-center w-10 h-10 rounded-lg border border-slate-300 text-slate-700 hover:text-blue-700 hover:border-blue-300 transition" aria-label="Toggle navigation menu">
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
          </svg>
        </button>
      </div>
    </div>

    <div id="mobileMenu" class="hidden md:hidden pb-4">
      <div class="rounded-xl border border-slate-200 bg-white p-3 space-y-1 shadow-sm">
        <a href="/" class="block rounded-lg px-3 py-2.5 text-slate-700 hover:bg-slate-100 hover:text-blue-700 transition">Home</a>
        <a href="/services" class="block rounded-lg px-3 py-2.5 text-slate-700 hover:bg-slate-100 hover:text-blue-700 transition">Services</a>
        <a href="/about" class="block rounded-lg px-3 py-2.5 text-slate-700 hover:bg-slate-100 hover:text-blue-700 transition">About</a>
        <a href="/blog" class="block rounded-lg px-3 py-2.5 text-slate-700 hover:bg-slate-100 hover:text-blue-700 transition">Blog</a>
        <a href="/contact" class="block rounded-lg px-3 py-2.5 text-slate-700 hover:bg-slate-100 hover:text-blue-700 transition">Contact</a>
        <div class="pt-2 grid grid-cols-2 gap-2">
          <a href="tel:<?= e($phone ?? '') ?>" class="text-center rounded-lg px-3 py-2.5 border border-slate-300 text-slate-800 font-semibold">Call</a>
          <a href="mailto:<?= e($email ?? '') ?>" class="text-center rounded-lg px-3 py-2.5 bg-blue-600 text-white font-semibold">Email</a>
        </div>
      </div>
    </div>
  </div>
</nav>
