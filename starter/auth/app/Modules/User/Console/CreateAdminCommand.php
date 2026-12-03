<?php

declare(strict_types=1);

namespace App\Modules\User\Console;

use App\Modules\User\Services\UserService;
use Illuminate\Console\Command;
use Illuminate\Validation\Rules\Password;
use Illuminate\Support\Facades\Validator;

final class CreateAdminCommand extends Command
{
    protected $signature = 'user:create-admin {email : Email akun} {--name=Super Admin : Nama akun}';

    protected $description = 'Membuat akun Super Admin pertama (kata sandi diminta lewat prompt, tidak disimpan di riwayat shell)';

    public function handle(UserService $users): int
    {
        $password = (string) $this->secret('Kata sandi (min. 8 karakter)');

        $validator = Validator::make(
            ['email' => $this->argument('email'), 'password' => $password],
            ['email' => ['required', 'email', 'unique:users,email'], 'password' => ['required', Password::min(8)]],
        );

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $error) {
                $this->components->error($error);
            }

            return self::FAILURE;
        }

        $users->createSuperAdmin((string) $this->option('name'), (string) $this->argument('email'), $password);

        $this->components->info('Super Admin dibuat. Silakan login di /login.');

        return self::SUCCESS;
    }
}
