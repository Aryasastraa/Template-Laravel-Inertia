<?php

declare(strict_types=1);

namespace App\Modules\Setting\Http\Controllers;

use Inertia\Inertia;
use Inertia\Response;

final class SettingController
{
    public function __invoke(): Response
    {
        return Inertia::render('Setting/Index');
    }
}
