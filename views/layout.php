<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($title ?? 'Accuran') ?> - Professional Bookkeeping Services</title>
  <meta name="description" content="Professional bookkeeping and accounting services for your business">
  <link rel="icon" type="image/png" sizes="64x64" href="/images/logo/accuran-logo-64.png">
  <link rel="apple-touch-icon" href="/images/logo/accuran-logo-160.png">
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="/css/style.css">
</head>
<body class="bg-gray-50">
  <?php require __DIR__ . '/partials/navbar.php'; ?>
  <main class="min-h-screen">
    <?= $body ?? '' ?>
  </main>
  <?php require __DIR__ . '/partials/footer.php'; ?>
  <script src="/js/main.js"></script>
</body>
</html>
