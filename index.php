<?php
declare(strict_types=1);

require __DIR__ . '/app/bootstrap.php';

$path = request_path();
$method = request_method();

try {
    if ($method === 'GET' && $path === '/') {
        render_view('pages/home', [
            'title' => 'Home',
        ]);
    }

    if ($method === 'GET' && $path === '/services') {
        $services = [
            ['id' => 1, 'icon' => '📊', 'title' => 'Bookkeeping Services', 'description' => 'Complete bookkeeping and accounting solutions for your business'],
            ['id' => 2, 'icon' => '📈', 'title' => 'Financial Reporting', 'description' => 'Accurate financial statements and performance analysis'],
            ['id' => 3, 'icon' => '💰', 'title' => 'Tax Planning', 'description' => 'Strategic tax planning to minimize your tax liability'],
            ['id' => 4, 'icon' => '🔍', 'title' => 'Audit Support', 'description' => 'Professional audit support and compliance services'],
            ['id' => 5, 'icon' => '📋', 'title' => 'Payroll Processing', 'description' => 'Efficient payroll management and employee benefit administration'],
            ['id' => 6, 'icon' => '💼', 'title' => 'Business Consulting', 'description' => 'Expert consulting for business growth and efficiency'],
        ];

        render_view('pages/services', [
            'title' => 'Services',
            'services' => $services,
        ]);
    }

    if ($method === 'GET' && $path === '/about') {
        render_view('pages/about', [
            'title' => 'About Us',
        ]);
    }

    if ($method === 'GET' && $path === '/contact') {
        render_view('pages/contact', [
            'title' => 'Contact',
        ]);
    }

    if ($method === 'POST' && $path === '/contact/submit') {
        $rawInput = file_get_contents('php://input');
        $data = [];

        if (is_string($rawInput) && $rawInput !== '') {
            $decoded = json_decode($rawInput, true);
            if (is_array($decoded)) {
                $data = $decoded;
            } else {
                parse_str($rawInput, $data);
            }
        }

        if ($data === []) {
            $data = $_POST;
        }

        $name = trim((string) ($data['name'] ?? ''));
        $email = trim((string) ($data['email'] ?? ''));
        $phone = trim((string) ($data['phone'] ?? ''));
        $subject = trim((string) ($data['subject'] ?? ''));
        $message = trim((string) ($data['message'] ?? ''));

        $errors = [];

        if (mb_strlen($name) < 2) {
            $errors[] = 'Name is required and must be at least 2 characters';
        }

        if (!validate_email($email)) {
            $errors[] = 'Valid email is required';
        }

        if (mb_strlen($subject) < 3) {
            $errors[] = 'Subject is required';
        }

        if (mb_strlen($message) < 10) {
            $errors[] = 'Message must be at least 10 characters';
        }

        if ($errors !== []) {
            json_response([
                'success' => false,
                'errors' => $errors,
            ], 400);
        }

        $cleanedData = [
            'name' => sanitize_input($name),
            'email' => sanitize_input($email),
            'phone' => $phone !== '' ? sanitize_input($phone) : '',
            'subject' => sanitize_input($subject),
            'message' => sanitize_input($message),
            'submittedAt' => date('c'),
        ];

        error_log('Contact form submission: ' . json_encode($cleanedData, JSON_UNESCAPED_SLASHES));

        json_response([
            'success' => true,
            'message' => 'Thank you! We will get back to you soon.',
        ]);
    }

    if ($method === 'GET' && $path === '/blog') {
        render_view('pages/blog-list', [
            'title' => 'Blog & News',
            'posts' => load_blog_posts(),
        ]);
    }

    if ($method === 'GET' && preg_match('#^/blog/([^/]+)$#', $path, $matches)) {
        $post = get_post_by_slug($matches[1]);
        if (!$post) {
            render_view('404', ['title' => 'Post Not Found'], 404);
        }

        render_view('pages/blog-single', [
            'title' => $post['title'],
            'post' => $post,
        ]);
    }

    if ($method === 'GET' && $path === '/login') {
        if (is_admin_authenticated()) {
            redirect('/admin');
        }

        render_view('pages/login', [
            'title' => 'Admin Login',
            'error' => null,
        ]);
    }

    if ($method === 'POST' && $path === '/login') {
        $username = trim((string) ($_POST['username'] ?? ''));
        $password = (string) ($_POST['password'] ?? '');

        $adminUsername = env_value('ADMIN_USERNAME', 'admin');
        $adminPassword = env_value('ADMIN_PASSWORD', 'BookKeep123!');

        if ($username === $adminUsername && $password === $adminPassword) {
            $_SESSION['isAdminAuthenticated'] = true;
            redirect('/admin');
        }

        render_view('pages/login', [
            'title' => 'Admin Login',
            'error' => 'Invalid username or password',
        ], 401);
    }

    if ($method === 'POST' && $path === '/logout') {
        $_SESSION = [];
        if (session_id() !== '') {
            session_destroy();
        }
        redirect('/');
    }

    if (str_starts_with($path, '/admin')) {
        require_admin_auth();

        if ($method === 'GET' && $path === '/admin') {
            $posts = load_blog_posts();
            render_view('pages/admin-posts', [
                'title' => 'Manage Posts',
                'posts' => $posts,
                'stats' => blog_stats($posts),
            ]);
        }

        if ($method === 'GET' && $path === '/admin/create') {
            render_view('pages/admin-create', [
                'title' => 'Create Blog Post',
                'post' => null,
                'error' => null,
            ]);
        }

        if ($method === 'POST' && $path === '/admin/posts') {
            $title = trim((string) ($_POST['title'] ?? ''));
            $content = trim((string) ($_POST['content'] ?? ''));
            $excerpt = trim((string) ($_POST['excerpt'] ?? ''));

            if (mb_strlen($title) < 3) {
                render_view('pages/admin-create', [
                    'title' => 'Create Blog Post',
                    'post' => null,
                    'error' => 'Title must be at least 3 characters long',
                ], 400);
            }

            if (mb_strlen($content) < 10) {
                render_view('pages/admin-create', [
                    'title' => 'Create Blog Post',
                    'post' => null,
                    'error' => 'Content must be at least 10 characters long',
                ], 400);
            }

            $newPost = create_post([
                'title' => sanitize_input($title),
                'content' => sanitize_input($content),
                'excerpt' => $excerpt !== '' ? sanitize_input($excerpt) : '',
            ]);

            redirect('/blog/' . $newPost['slug']);
        }

        if ($method === 'GET' && preg_match('#^/admin/edit/([^/]+)$#', $path, $matches)) {
            $post = get_post_by_slug($matches[1]);
            if (!$post) {
                render_view('404', ['title' => 'Post Not Found'], 404);
            }

            render_view('pages/admin-edit', [
                'title' => 'Edit Blog Post',
                'post' => $post,
                'error' => null,
            ]);
        }

        if ($method === 'POST' && preg_match('#^/admin/posts/([^/]+)$#', $path, $matches)) {
            $slug = $matches[1];
            $title = trim((string) ($_POST['title'] ?? ''));
            $content = trim((string) ($_POST['content'] ?? ''));
            $excerpt = trim((string) ($_POST['excerpt'] ?? ''));
            $existingPost = get_post_by_slug($slug);

            if (!$existingPost) {
                render_view('404', ['title' => 'Post Not Found'], 404);
            }

            if (mb_strlen($title) < 3) {
                render_view('pages/admin-edit', [
                    'title' => 'Edit Blog Post',
                    'post' => $existingPost,
                    'error' => 'Title must be at least 3 characters long',
                ], 400);
            }

            if (mb_strlen($content) < 10) {
                render_view('pages/admin-edit', [
                    'title' => 'Edit Blog Post',
                    'post' => $existingPost,
                    'error' => 'Content must be at least 10 characters long',
                ], 400);
            }

            $updatedPost = update_post($slug, [
                'title' => sanitize_input($title),
                'content' => sanitize_input($content),
                'excerpt' => $excerpt !== '' ? sanitize_input($excerpt) : '',
            ]);

            redirect('/blog/' . $updatedPost['slug']);
        }

        if ($method === 'GET' && preg_match('#^/admin/delete/([^/]+)$#', $path, $matches)) {
            delete_post($matches[1]);
            redirect('/blog');
        }
    }

    render_view('404', ['title' => 'Page Not Found'], 404);
} catch (Throwable $throwable) {
    $status = (int) $throwable->getCode();
    if ($status < 400 || $status > 599) {
        $status = 500;
    }

    render_view('error', [
        'title' => 'Error',
        'message' => $throwable->getMessage() ?: 'An unexpected error occurred',
        'error' => (env_value('APP_ENV', 'production') === 'development') ? $throwable : null,
    ], $status);
}
