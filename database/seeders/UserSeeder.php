<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use RuntimeException;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $accounts = [
            [
                'name' => 'Admin SIPADU',
                'email' => 'admin@sipadu.sch.id',
                'password' => $this->resolvePassword('sipadu.seed.admin_password', 'SIPADU_ADMIN_PASSWORD'),
                'role' => UserRole::Admin,
            ],
            [
                'name' => 'Panitia PPDB',
                'email' => 'panitia@sipadu.sch.id',
                'password' => $this->resolvePassword('sipadu.seed.panitia_password', 'SIPADU_PANITIA_PASSWORD'),
                'role' => UserRole::Panitia,
            ],
        ];

        $now = now();

        foreach ($accounts as $account) {
            $user = User::firstOrNew(['email' => $account['email']]);
            $user->name = $account['name'];

            if (! $user->exists) {
                $user->password = Hash::make($account['password']);
            }

            $user->role = $account['role'];
            $user->is_active = true;
            $user->email_verified_at ??= $now;
            $user->save();
        }
    }

    /**
     * Ambil password hanya dari konfigurasi aplikasi tanpa hardcode.
     */
    private function resolvePassword(string $configKey, string $envKey): string
    {
        $password = config($configKey);

        if (! is_string($password) || trim($password) === '') {
            throw new RuntimeException(
                "Password seeder untuk [{$configKey}] belum dikonfigurasi. "
                ."Atur [{$envKey}] di file .env sebelum menjalankan seeder."
            );
        }

        return $password;
    }
}
