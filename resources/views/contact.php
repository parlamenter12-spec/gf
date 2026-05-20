<?php
$title = $pageTitle;
ob_start();
?>
<section>
    <h1>Контакты</h1>
    <p>Пока что это статическая страница, но её легко расширить под форму обратной связи.</p>
</section>
<?php
$slot = ob_get_clean();
include __DIR__ . '/layout.php';
