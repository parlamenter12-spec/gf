<?php
declare(strict_types=1);

return [
    '/' => [App\Controllers\PageController::class, 'home'],
    '/about' => [App\Controllers\PageController::class, 'about'],
    '/contact' => [App\Controllers\PageController::class, 'contact'],
];
