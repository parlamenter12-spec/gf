<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($title ?? 'GuruFix') ?></title>
    <link rel="stylesheet" href="/css/style.css">
</head>
<body>
    <div class="page-shell">
        <header class="site-header">
            <div class="brand"><?= htmlspecialchars($appName ?? 'GuruFix') ?></div>
            <nav class="site-nav">
                <a href="/">Главная</a>
                <a href="/about">О проекте</a>
                <a href="/contact">Контакты</a>
            </nav>
        </header>

        <main class="page-content">
            <?= $slot ?? '' ?>
        </main>

        <footer class="site-footer">
            <p>© <?= date('Y') ?> <?= htmlspecialchars($appName ?? 'GuruFix') ?>. Все права защищены.</p>
        </footer>
    </div>
    <script src="/js/app.js"></script>
</body>
</html>
