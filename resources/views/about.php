<?php
$title = $pageTitle;
ob_start();
?>
<section>
    <h1>О проекте</h1>
    <p>Это подготовленная структура для вашего проекта на PHP.</p>
    <p>Папки `app`, `public`, `routes`, `resources`, `config` и `storage` уже готовы к развитию.</p>
</section>
<?php
$slot = ob_get_clean();
include __DIR__ . '/layout.php';
