<?php
declare(strict_types=1);

namespace App\Controllers;

class PageController
{
    public function home(): string
    {
        return view('home', [
            'pageTitle' => 'Главная',
            'appName' => env('APP_NAME', 'GuruFix'),
        ]);
    }

    public function about(): string
    {
        return view('about', [
            'pageTitle' => 'О проекте',
            'appName' => env('APP_NAME', 'GuruFix'),
        ]);
    }

    public function contact(): string
    {
        return view('contact', [
            'pageTitle' => 'Связаться',
            'appName' => env('APP_NAME', 'GuruFix'),
        ]);
    }
}
