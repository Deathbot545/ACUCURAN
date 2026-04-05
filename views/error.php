<!-- ERROR PAGE -->
<section class="py-32 bg-gray-50">
  <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
    <h1 class="text-6xl font-bold text-red-600 mb-4"><?= isset($error) && is_object($error) && method_exists($error, 'getCode') ? e($error->getCode()) : '' ?></h1>
    <h2 class="text-3xl font-bold text-gray-700 mb-4">Something went wrong</h2>
    <p class="text-gray-600 mb-8 text-lg"><?= e($message ?? 'An unexpected error occurred. Please try again later.') ?></p>

    <?php if (!empty($error) && env_value('APP_ENV', 'production') === 'development') : ?>
      <div class="mt-8 p-6 bg-gray-800 text-white rounded-lg text-left max-w-2xl mx-auto overflow-auto">
        <h3 class="text-lg font-bold mb-2">Error Details:</h3>
        <pre class="text-sm"><?= e(is_object($error) && method_exists($error, 'getMessage') ? $error->getMessage() : '') ?></pre>
      </div>
    <?php endif; ?>

    <div class="mt-8 space-y-4">
      <a href="/" class="block md:inline-block px-8 py-3 bg-blue-600 text-white rounded-lg font-semibold hover:bg-blue-700 transition mr-4">🏠 Go Home</a>
      <a href="/contact" class="block md:inline-block px-8 py-3 bg-gray-600 text-white rounded-lg font-semibold hover:bg-gray-700 transition">📝 Contact Support</a>
    </div>
  </div>
</section>
