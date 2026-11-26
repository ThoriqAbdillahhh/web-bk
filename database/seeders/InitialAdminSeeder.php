<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class InitialAdminSeeder extends Seeder
{
    public function run(): void
    {
        $adminEmail = $this->requiredEnvironmentValue('ADMIN_INITIAL_EMAIL');
        if (!filter_var($adminEmail, FILTER_VALIDATE_EMAIL)) {
            throw new RuntimeException('ADMIN_INITIAL_EMAIL harus berupa alamat email yang valid.');
        }

        $this->requiredStrongPassword('ADMIN_INITIAL_PASSWORD');

        DB::transaction(function () use ($adminEmail): void {
            $this->call(RoleSeeder::class);
            $this->seedAdmin($adminEmail);
        });
    }

    private function seedAdmin(string $email): void
    {
        $admins = User::role('admin')->get();
        if ($admins->count() > 1) {
            throw new RuntimeException('Lebih dari satu akun admin sudah ada; rapikan akun admin sebelum menjalankan seeder.');
        }

        $admin = $admins->first();
        $emailOwner = User::where('email', $email)->first();

        if ($emailOwner && (!$admin || $emailOwner->isNot($admin))) {
            throw new RuntimeException('ADMIN_INITIAL_EMAIL sudah dipakai akun non-admin.');
        }

        $admin ??= new User;
        $admin->name = 'Admin Pribadi ID';
        $admin->email = $email;
        $admin->password = $this->requiredStrongPassword('ADMIN_INITIAL_PASSWORD');
        $admin->save();
        $admin->syncRoles(['admin']);
    }

    private function requiredEnvironmentValue(string $key): string
    {
        $configKey = strtolower(substr($key, strlen('ADMIN_')));
        $value = config("admin.$configKey");

        if (!is_string($value) || trim($value) === '') {
            throw new RuntimeException("$key wajib diatur sebelum menjalankan seeder.");
        }

        return trim($value);
    }

    private function requiredStrongPassword(string $key): string
    {
        $password = $this->requiredEnvironmentValue($key);
        $isStrong = strlen($password) >= 16
            && preg_match('/[a-z]/', $password)
            && preg_match('/[A-Z]/', $password)
            && preg_match('/[0-9]/', $password)
            && preg_match('/[^A-Za-z0-9]/', $password);

        if (!$isStrong) {
            throw new RuntimeException("$key minimal 16 karakter dan harus memuat huruf besar, huruf kecil, angka, serta simbol.");
        }

        return $password;
    }
}
