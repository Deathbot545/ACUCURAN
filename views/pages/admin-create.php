<!-- ADMIN CREATE POST PAGE -->
<section class="bg-gradient-to-r from-blue-600 to-blue-800 text-white py-12">
  <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
    <h1 class="text-4xl font-bold"><?= !empty($post) ? 'Edit Post' : 'Create New Post' ?></h1>
    <p class="text-blue-100 mt-2">Write and publish a new blog post</p>
  </div>
</section>

<section class="py-16 bg-gray-50">
  <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
    <?php if (!empty($error)) : ?>
      <div class="mb-6 p-4 bg-red-100 border border-red-400 text-red-700 rounded-lg">✗ <?= e($error) ?></div>
    <?php endif; ?>

    <form method="POST" action="/admin/posts" class="bg-white p-8 rounded-lg shadow-md">
      <div class="mb-6">
        <label for="title" class="block text-gray-700 font-bold mb-3">Post Title *</label>
        <input type="text" id="title" name="title" value="<?= e($post['title'] ?? '') ?>" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-600" placeholder="Enter post title...">
        <p class="text-gray-500 text-sm mt-1">Minimum 3 characters required</p>
      </div>

      <div class="mb-6">
        <label for="excerpt" class="block text-gray-700 font-bold mb-3">Excerpt (Optional)</label>
        <input type="text" id="excerpt" name="excerpt" value="<?= e($post['excerpt'] ?? '') ?>" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-600" placeholder="Short summary of the post (leave empty to auto-generate)">
        <p class="text-gray-500 text-sm mt-1">A brief summary that appears on the blog listing</p>
      </div>

      <div class="mb-6">
        <label for="content" class="block text-gray-700 font-bold mb-3">Post Content *</label>
        <textarea id="content" name="content" required rows="12" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-600 font-mono text-sm" placeholder="Write your post content here..."><?= e($post['content'] ?? '') ?></textarea>
        <p class="text-gray-500 text-sm mt-1">Minimum 10 characters required. Use line breaks to separate paragraphs.</p>
      </div>

      <div class="flex gap-4 pt-6 border-t">
        <button type="submit" class="px-8 py-3 bg-blue-600 text-white rounded-lg font-semibold hover:bg-blue-700 transition"><?= !empty($post) ? '✏️ Update Post' : '📝 Publish Post' ?></button>
        <a href="/admin" class="px-8 py-3 bg-gray-200 text-gray-800 rounded-lg font-semibold hover:bg-gray-300 transition">Cancel</a>
      </div>
    </form>

    <div class="mt-12 bg-blue-50 p-8 rounded-lg border border-blue-200">
      <h2 class="text-2xl font-bold mb-4 text-blue-900">📝 Writing Tips</h2>
      <ul class="space-y-3 text-gray-700">
        <li><strong>Keep it concise:</strong> Use clear, professional language that your audience can understand.</li>
        <li><strong>Structure matters:</strong> Break content into logical paragraphs for better readability.</li>
        <li><strong>Add value:</strong> Provide actionable tips and insights related to bookkeeping and accounting.</li>
        <li><strong>Be consistent:</strong> Use consistent formatting and style throughout your posts.</li>
        <li><strong>Call to action:</strong> End with a suggestion to contact you or visit a specific page.</li>
      </ul>
    </div>
  </div>
</section>
