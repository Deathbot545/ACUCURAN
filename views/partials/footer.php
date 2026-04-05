<!-- FOOTER -->
<footer class="bg-gray-900 text-gray-300 mt-16">
  <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="grid grid-cols-1 md:grid-cols-4 gap-8 mb-8">
      <div>
        <a href="/" class="inline-flex items-center bg-white/95 rounded-lg px-3 py-2 mb-4" aria-label="Accuran Home">
          <img src="/images/logo/accuran-logo-220.png" alt="Accuran" class="h-12 w-auto object-contain">
        </a>
        <p class="text-sm mb-4 text-gray-400">Professional bookkeeping and accounting services for your business success.</p>
      </div>

      <div>
        <h4 class="text-white font-bold mb-4">Quick Links</h4>
        <ul class="space-y-2 text-sm">
          <li><a href="/" class="hover:text-white transition">Home</a></li>
          <li><a href="/services" class="hover:text-white transition">Services</a></li>
          <li><a href="/about" class="hover:text-white transition">About</a></li>
          <li><a href="/blog" class="hover:text-white transition">Blog</a></li>
        </ul>
      </div>

      <div>
        <h4 class="text-white font-bold mb-4">Services</h4>
        <ul class="space-y-2 text-sm">
          <li><a href="/services" class="hover:text-white transition">Bookkeeping</a></li>
          <li><a href="/services" class="hover:text-white transition">Tax Planning</a></li>
          <li><a href="/services" class="hover:text-white transition">Payroll</a></li>
          <li><a href="/services" class="hover:text-white transition">Consulting</a></li>
        </ul>
      </div>

      <div>
        <h4 class="text-white font-bold mb-4">Contact</h4>
        <ul class="space-y-2 text-sm">
          <li><a href="tel:<?= e($phone ?? '') ?>" class="hover:text-white transition"><?= e($phone ?? '') ?></a></li>
          <li><a href="mailto:<?= e($email ?? '') ?>" class="hover:text-white transition"><?= e($email ?? '') ?></a></li>
          <li><a href="/contact" class="hover:text-white transition">Contact Form</a></li>
          <li><a href="https://wa.me/<?= e($whatsappPhone ?? '') ?>" target="_blank" class="hover:text-white transition">WhatsApp</a></li>
        </ul>
      </div>
    </div>

    <div class="border-t border-gray-700 pt-8">
      <div class="flex flex-col md:flex-row justify-between items-center">
        <p class="text-sm">&copy; <?= date('Y') ?> Professional Bookkeeping Services. All rights reserved.</p>
        <div class="mt-4 md:mt-0 space-x-6 text-sm">
          <a href="#" class="hover:text-white transition">Privacy Policy</a>
          <a href="#" class="hover:text-white transition">Terms of Service</a>
          <a href="#" class="hover:text-white transition">Sitemap</a>
        </div>
      </div>
    </div>
  </div>
</footer>
