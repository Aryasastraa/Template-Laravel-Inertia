<?php

declare(strict_types=1);

namespace App\Modules\Auth\Services;

use Illuminate\Support\Facades\Auth;

final class AuthService
{
    /** Command: true bila kredensial benar dan pengguna masuk. */
    public function attempt(string $email, string $password, bool $remember = false): bool
    {
        return Auth::attempt(['email' => $email, 'password' => $password], $remember);
    }

    /** Command: keluarkan pengguna dari guard web. */
    public function logout(): void
    {
        Auth::guard('web')->logout();
    }
}
