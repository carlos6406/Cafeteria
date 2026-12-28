<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Database;

final class PageController
{
    public function about(): void
    {
        Database::ensureSchema();
        $aboutBanner = Database::first("SELECT * FROM banners WHERE kind = 'about' AND active = 1 ORDER BY sort ASC, id ASC LIMIT 1");
        $hours = business_hours_all();

        view('pages/about', [
            'pageTitle' => 'Nosotros — ' . setting('brand_name'),
            'aboutBanner' => $aboutBanner,
            'hours' => $hours,
        ]);
    }

    public function contact(): void
    {
        Database::ensureSchema();
        $hours = business_hours_all();

        view('pages/contact', [
            'pageTitle' => 'Contacto — ' . setting('brand_name'),
            'hours' => $hours,
        ]);
    }
}
