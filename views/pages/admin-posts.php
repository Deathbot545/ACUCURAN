<!-- ADMIN DASHBOARD PAGE -->
<section class="bg-gradient-to-r from-blue-600 to-blue-800 text-white py-12">
  <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 flex justify-between items-center">
    <div>
      <h1 class="text-4xl font-bold">Admin Dashboard</h1>
      <p class="text-blue-100 mt-2">Manage your blog posts</p>
    </div>
    <div class="flex items-center gap-3">
      <a href="/admin/create" class="px-6 py-3 bg-white text-blue-600 rounded-lg font-semibold hover:bg-gray-100 transition">New Post</a>
      <form action="/logout" method="POST">
        <button type="submit" class="px-6 py-3 bg-slate-900 text-white rounded-lg font-semibold hover:bg-slate-700 transition">Logout</button>
      </form>
    </div>
  </div>
</section>

<section class="py-16 bg-gray-50">
  <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
    <?php if (!empty($posts)) : ?>
      <div class="bg-white rounded-lg shadow-md overflow-hidden">
        <table class="w-full">
          <thead class="bg-gray-100">
            <tr>
              <th class="px-6 py-3 text-left font-semibold text-gray-700">Title</th>
              <th class="px-6 py-3 text-left font-semibold text-gray-700">Created</th>
              <th class="px-6 py-3 text-left font-semibold text-gray-700">Actions</th>
            </tr>
          </thead>
          <tbody class="divide-y">
            <?php foreach ($posts as $post) : ?>
              <tr class="hover:bg-gray-50 transition">
                <td class="px-6 py-4">
                  <a href="/blog/<?= e($post['slug'] ?? '') ?>" class="text-blue-600 hover:text-blue-800 font-semibold"><?= e($post['title'] ?? '') ?></a>
                </td>
                <td class="px-6 py-4 text-gray-600 text-sm"><?= e(format_date($post['createdAt'] ?? '', 'M j, Y')) ?></td>
                <td class="px-6 py-4 space-x-3">
                  <a href="/admin/edit/<?= e($post['slug'] ?? '') ?>" class="text-blue-600 hover:text-blue-800 font-semibold">Edit</a>
                  <a href="/admin/delete/<?= e($post['slug'] ?? '') ?>" class="text-red-600 hover:text-red-800 font-semibold" onclick="return confirm('Delete this post?')">Delete</a>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php else : ?>
      <div class="bg-white p-12 rounded-lg shadow-md text-center">
        <p class="text-gray-600 text-xl mb-4">No blog posts yet.</p>
        <a href="/admin/create" class="inline-block px-6 py-3 bg-blue-600 text-white rounded-lg font-semibold hover:bg-blue-700 transition">➕ Create Your First Post</a>
      </div>
    <?php endif; ?>
  </div>
</section>

<section class="py-12 bg-white">
  <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
      <div class="bg-blue-50 p-6 rounded-lg text-center border-l-4 border-blue-600">
        <div class="text-3xl font-bold text-blue-600 mb-2"><?= e((string) (($stats['total'] ?? count($posts ?? [])))) ?></div>
        <p class="text-gray-600">Total Posts</p>
      </div>
      <div class="bg-green-50 p-6 rounded-lg text-center border-l-4 border-green-600">
        <div class="text-3xl font-bold text-green-600 mb-2"><?= e((string) ($stats['today'] ?? 0)) ?></div>
        <p class="text-gray-600">Posts Today</p>
      </div>
      <div class="bg-orange-50 p-6 rounded-lg text-center border-l-4 border-orange-600">
        <div class="text-3xl font-bold text-orange-600 mb-2"><?= e((string) ($stats['week'] ?? 0)) ?></div>
        <p class="text-gray-600">Posts This Week</p>
      </div>
    </div>
  </div>
</section>

<section class="py-12 bg-gray-50">
  <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
    <h2 class="text-2xl font-bold mb-6">Quick Actions</h2>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
      <a href="/admin/create" class="bg-white p-6 rounded-lg shadow-md hover:shadow-lg transition text-center">
        <div class="text-4xl mb-3">➕</div>
        <h3 class="font-bold text-lg mb-2">New Post</h3>
        <p class="text-gray-600 text-sm">Create a new blog post</p>
      </a>
      <a href="/blog" class="bg-white p-6 rounded-lg shadow-md hover:shadow-lg transition text-center">
        <div class="text-4xl mb-3">📚</div>
        <h3 class="font-bold text-lg mb-2">View Blog</h3>
        <p class="text-gray-600 text-sm">See how your blog looks</p>
      </a>
      <a href="/" class="bg-white p-6 rounded-lg shadow-md hover:shadow-lg transition text-center">
        <div class="text-4xl mb-3">🏠</div>
        <h3 class="font-bold text-lg mb-2">Home</h3>
        <p class="text-gray-600 text-sm">View website home page</p>
      </a>
    </div>
  </div>
</section>
