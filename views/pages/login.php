<!-- ADMIN LOGIN PAGE -->
<section class="min-h-[70vh] py-16 bg-slate-50">
  <div class="max-w-md mx-auto px-4 sm:px-6 lg:px-8">
    <div class="bg-white border border-slate-200 rounded-2xl shadow-sm p-8">
      <p class="text-xs uppercase tracking-[0.14em] text-slate-500">Private Access</p>
      <h1 class="text-3xl font-bold text-slate-900 mt-2">Admin Login</h1>
      <p class="text-slate-600 mt-2">Enter credentials to access blog management.</p>

      <?php if (!empty($error)) : ?>
        <div class="mt-6 p-4 rounded-lg bg-red-50 border border-red-300 text-red-700">
          <?= e($error) ?>
        </div>
      <?php endif; ?>

      <form action="/login" method="POST" class="mt-6 space-y-5">
        <div>
          <label for="username" class="block text-sm font-semibold text-slate-700 mb-2">Username</label>
          <input id="username" name="username" type="text" required class="w-full px-4 py-2.5 border border-slate-300 rounded-lg focus:outline-none focus:border-blue-600" placeholder="Enter username">
        </div>

        <div>
          <label for="password" class="block text-sm font-semibold text-slate-700 mb-2">Password</label>
          <input id="password" name="password" type="password" required class="w-full px-4 py-2.5 border border-slate-300 rounded-lg focus:outline-none focus:border-blue-600" placeholder="Enter password">
        </div>

        <button type="submit" class="w-full px-5 py-3 rounded-lg bg-blue-600 text-white font-semibold hover:bg-blue-700 transition">
          Sign In
        </button>
      </form>
    </div>
  </div>
</section>
