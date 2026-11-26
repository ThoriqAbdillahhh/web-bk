<?php

namespace Tests\Feature;

use App\Models\Classroom;
use App\Models\User;
use Database\Seeders\InitialAdminSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class InitialAdminSeederTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config([
            'admin.initial_email' => 'admin@example.test',
            'admin.initial_password' => 'SecureAdmin-Password-9482',
        ]);
    }

    public function test_it_seeds_only_one_admin_and_application_roles(): void
    {
        $this->seed(InitialAdminSeeder::class);

        $this->assertSame(1, User::role('admin')->count());
        $this->assertSame(0, User::role('guru')->count());
        $this->assertSame(0, User::role('siswa')->count());
        $this->assertSame(0, Classroom::count());
    }

    public function test_it_updates_the_single_existing_admin_from_environment(): void
    {
        $this->seed(InitialAdminSeeder::class);
        $admin = User::role('admin')->sole();

        config([
            'admin.initial_email' => 'new-admin@example.test',
            'admin.initial_password' => 'AnotherAdmin-Password-2846',
        ]);

        $this->seed(InitialAdminSeeder::class);

        $admin = $admin->fresh();
        $this->assertSame('new-admin@example.test', $admin->email);
        $this->assertTrue(Hash::check('AnotherAdmin-Password-2846', $admin->password));
        $this->assertSame(1, User::role('admin')->count());
    }
}
