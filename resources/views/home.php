<?php
$title = $pageTitle;
ob_start();
?>
<section class="hero">
    <h1>Привет, это <?= htmlspecialchars($appName) ?>.</h1>
    <p>Место для безопасного рефакторинга, тестирования и запуска сайта.</p>
    <p class="hero-cta"><a href="/about">Узнать больше</a></p>
</section>

<section class="content-block">
    <h2>Минимальный сайт на PHP</h2>
    <p>В этой структуре уже есть маршруты, шаблоны и базовый серверный запуск.</p>
</section>
<?php
$slot = ob_get_clean();
include __DIR__ . '/layout.php';
