<?php
$title = 'Страница не найдена';
ob_start();
?>
<section>
    <h1>404</h1>
    <p>Страница не найдена. Проверьте адрес или перейдите на <a href="/">главную</a>.</p>
</section>
<?php
$slot = ob_get_clean();
include __DIR__ . '/../layout.php';
