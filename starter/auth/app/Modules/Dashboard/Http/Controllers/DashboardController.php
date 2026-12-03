<?php

declare(strict_types=1);

namespace App\Modules\Dashboard\Http\Controllers;

use Inertia\Inertia;
use Inertia\Response;

final class DashboardController
{
    public function __invoke(): Response
    {
        return Inertia::render('Dashboard/Index');
    }
}
