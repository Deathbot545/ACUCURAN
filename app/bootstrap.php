<?php
declare(strict_types=1);

session_start();

define('APP_ROOT', dirname(__DIR__));
define('APP_DATA_PATH', APP_ROOT . DIRECTORY_SEPARATOR . 'data' . DIRECTORY_SEPARATOR . 'blog.json');
define('APP_VIEWS_PATH', APP_ROOT . DIRECTORY_SEPARATOR . 'views');
define('APP_ENV_PATH', APP_ROOT . DIRECTORY_SEPARATOR . '.env');

load_env_file(APP_ENV_PATH);

function load_env_file(string $path): void
{
    if (!is_file($path)) {
        return;
    }

    $lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    if ($lines === false) {
        return;
    }

    foreach ($lines as $line) {
        $line = trim($line);

        if ($line === '' || str_starts_with($line, '#') || !str_contains($line, '=')) {
            continue;
        }

        [$key, $value] = explode('=', $line, 2);
        $key = trim($key);
        $value = trim($value);
        $value = trim($value, " \t\n\r\0\x0B\"'");

        if ($key === '') {
            continue;
        }

        putenv($key . '=' . $value);
        $_ENV[$key] = $value;
        $_SERVER[$key] = $value;
    }
}

function env_value(string $key, string $default = ''): string
{
    $value = getenv($key);

    if ($value === false || $value === '') {
        $value = $_ENV[$key] ?? $_SERVER[$key] ?? $default;
    }

    return (string) $value;
}

function e(mixed $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function request_method(): string
{
    return strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');
}

function app_base_path(): string
{
    static $basePath = null;

    if ($basePath !== null) {
        return $basePath;
    }

    $scriptName = str_replace('\\', '/', (string) ($_SERVER['SCRIPT_NAME'] ?? ''));
    $scriptDir = str_replace('\\', '/', dirname($scriptName));

    if ($scriptDir === '.' || $scriptDir === '/' || $scriptDir === '\\') {
        $basePath = '';
        return $basePath;
    }

    $scriptDir = rtrim($scriptDir, '/');

    if ($scriptDir === '/public') {
        $scriptDir = '';
    } elseif (str_ends_with($scriptDir, '/public')) {
        $scriptDir = substr($scriptDir, 0, -7);
    }

    $basePath = $scriptDir;
    return $basePath;
}

function app_url(string $path = '/'): string
{
    $normalized = '/' . ltrim($path, '/');
    $basePath = app_base_path();

    return ($basePath === '' ? '' : $basePath) . $normalized;
}

function app_asset_url(string $path = ''): string
{
    $cleanPath = ltrim($path, '/');
    $normalized = $cleanPath === '' ? '/public' : '/public/' . $cleanPath;

    return app_url($normalized);
}

function request_path(): string
{
    $path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
    $path = is_string($path) ? $path : '/';

    if ($path === '') {
        return '/';
    }

    $basePath = app_base_path();
    if ($basePath !== '' && str_starts_with($path, $basePath . '/')) {
        $path = substr($path, strlen($basePath));
    } elseif ($basePath !== '' && $path === $basePath) {
        $path = '/';
    }

    if (str_starts_with($path, '/public/')) {
        $path = substr($path, 7);
    } elseif ($path === '/public') {
        $path = '/';
    }

    return '/' . ltrim($path, '/');
}

function redirect(string $path): never
{
    header('Location: ' . app_url($path));
    exit;
}

function rewrite_html_paths(string $html): string
{
    $basePath = app_base_path();
    $basePrefix = $basePath === '' ? '' : $basePath;

    $html = preg_replace_callback(
        '/\b(href|action)=(["\'])\/(?!\/)([^"\']*)\2/i',
        static function (array $matches) use ($basePrefix): string {
            return sprintf('%s=%s%s/%s%s', $matches[1], $matches[2], $basePrefix, $matches[3], $matches[2]);
        },
        $html
    ) ?? $html;

    $html = preg_replace_callback(
        '/\bsrc=(["\'])\/(?!\/)([^"\']*)\1/i',
        static function (array $matches) use ($basePrefix): string {
            return sprintf('src=%s%s/public/%s%s', $matches[1], $basePrefix, $matches[2], $matches[1]);
        },
        $html
    ) ?? $html;

    return $html;
}

function json_response(array $payload, int $status = 200): never
{
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($payload, JSON_UNESCAPED_SLASHES);
    exit;
}

function is_admin_authenticated(): bool
{
    return !empty($_SESSION['isAdminAuthenticated']);
}

function require_admin_auth(): void
{
    if (!is_admin_authenticated()) {
        redirect('/login');
    }
}

function format_date(?string $date, string $format = 'F j, Y'): string
{
    if (!$date) {
        return '';
    }

    $timestamp = strtotime($date);

    if ($timestamp === false) {
        return '';
    }

    return date($format, $timestamp);
}

function format_datetime(?string $date): string
{
    if (!$date) {
        return '';
    }

    $timestamp = strtotime($date);

    if ($timestamp === false) {
        return '';
    }

    return date('F j, Y g:i A', $timestamp);
}

function sanitize_input(?string $input): string
{
    if ($input === null) {
        return '';
    }

    return htmlspecialchars(trim($input), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function validate_email(string $email): bool
{
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

function generate_slug(string $title): string
{
    $slug = strtolower(trim($title));
    $slug = preg_replace('/[^\pL\pN\s-]+/u', '', $slug) ?? $slug;
    $slug = preg_replace('/[\s-]+/u', '-', $slug) ?? $slug;
    return trim($slug, '-');
}

function load_blog_posts(): array
{
    if (!is_file(APP_DATA_PATH)) {
        return [];
    }

    $json = file_get_contents(APP_DATA_PATH);
    if ($json === false || trim($json) === '') {
        return [];
    }

    $posts = json_decode($json, true);
    if (!is_array($posts)) {
        return [];
    }

    usort($posts, static function (array $left, array $right): int {
        return strtotime((string) ($right['createdAt'] ?? '')) <=> strtotime((string) ($left['createdAt'] ?? ''));
    });

    return array_values($posts);
}

function save_blog_posts(array $posts): void
{
    $json = json_encode(array_values($posts), JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
    if ($json === false) {
        throw new RuntimeException('Failed to encode blog posts.');
    }

    $result = file_put_contents(APP_DATA_PATH, $json . PHP_EOL, LOCK_EX);
    if ($result === false) {
        throw new RuntimeException('Failed to save blog posts.');
    }
}

function get_post_by_slug(string $slug): ?array
{
    foreach (load_blog_posts() as $post) {
        if (($post['slug'] ?? '') === $slug) {
            return $post;
        }
    }

    return null;
}

function create_post(array $postData): array
{
    $posts = load_blog_posts();
    $title = (string) ($postData['title'] ?? '');
    $content = (string) ($postData['content'] ?? '');
    $excerpt = trim((string) ($postData['excerpt'] ?? ''));

    $newPost = [
        'id' => (string) round(microtime(true) * 1000),
        'title' => $title,
        'slug' => generate_slug($title),
        'content' => $content,
        'excerpt' => $excerpt !== '' ? $excerpt : mb_substr($content, 0, 150),
        'createdAt' => date('c'),
        'updatedAt' => date('c'),
    ];

    $posts[] = $newPost;
    save_blog_posts($posts);

    return $newPost;
}

function update_post(string $slug, array $postData): array
{
    $posts = load_blog_posts();
    $index = null;

    foreach ($posts as $i => $post) {
        if (($post['slug'] ?? '') === $slug) {
            $index = $i;
            break;
        }
    }

    if ($index === null) {
        throw new RuntimeException('Post not found');
    }

    $title = (string) ($postData['title'] ?? '');
    $content = (string) ($postData['content'] ?? '');
    $excerpt = trim((string) ($postData['excerpt'] ?? ''));

    $posts[$index] = array_merge($posts[$index], [
        'title' => $title,
        'slug' => generate_slug($title),
        'content' => $content,
        'excerpt' => $excerpt !== '' ? $excerpt : mb_substr($content, 0, 150),
        'updatedAt' => date('c'),
    ]);

    save_blog_posts($posts);

    return $posts[$index];
}

function delete_post(string $slug): void
{
    $posts = load_blog_posts();
    $filtered = array_values(array_filter($posts, static fn (array $post): bool => ($post['slug'] ?? '') !== $slug));

    if (count($filtered) === count($posts)) {
        throw new RuntimeException('Post not found');
    }

    save_blog_posts($filtered);
}

function blog_stats(array $posts): array
{
    $today = new DateTimeImmutable('today');
    $sevenDaysAgo = (new DateTimeImmutable('now'))->modify('-7 days');

    $todayCount = 0;
    $weekCount = 0;

    foreach ($posts as $post) {
        $createdAt = new DateTimeImmutable((string) ($post['createdAt'] ?? 'now'));

        if ($createdAt->format('Y-m-d') === $today->format('Y-m-d')) {
            $todayCount++;
        }

        if ($createdAt > $sevenDaysAgo) {
            $weekCount++;
        }
    }

    return [
        'total' => count($posts),
        'today' => $todayCount,
        'week' => $weekCount,
    ];
}

function render_view(string $view, array $data = [], int $status = 200): never
{
    http_response_code($status);

    $shared = [
        'title' => 'BookKeep',
        'phone' => env_value('PHONE'),
        'email' => env_value('EMAIL'),
        'whatsappPhone' => env_value('WHATSAPP_PHONE'),
        'isAdminAuthenticated' => is_admin_authenticated(),
    ];

    $vars = array_merge($shared, $data);
    extract($vars, EXTR_SKIP);

    $viewFile = APP_VIEWS_PATH . DIRECTORY_SEPARATOR . $view . '.php';
    if (!is_file($viewFile)) {
        throw new RuntimeException('View not found: ' . $view);
    }

    ob_start();
    include $viewFile;
    $body = ob_get_clean();

    ob_start();
    include APP_VIEWS_PATH . DIRECTORY_SEPARATOR . 'layout.php';
    $html = ob_get_clean();

    echo rewrite_html_paths((string) $html);
    exit;
}
