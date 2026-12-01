<?php

namespace Tests\Feature;

use App\Models\Classroom;
use App\Models\User;
use Database\Seeders\DemoSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class DemoSeederTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config([
            'demo.admin_initial_email' => 'admin@example.test',
            'demo.admin_initial_password' => 'SecureAdmin-Password-9482',
            'demo.seed_account_password' => 'SecureDemo-Password-7391',
        ]);
    }

    public function test_it_seeds_one_admin_three_classes_three_teachers_and_nine_students(): void
    {
        $this->seed(DemoSeeder::class);

        $this->assertSame(1, User::role('admin')->count());
        $this->assertSame(3, User::role('guru')->count());
        $this->assertSame(9, User::role('siswa')->count());
        $this->assertSame(3, Classroom::count());

        foreach (Classroom::with(['teacher', 'users'])->get() as $classroom) {
            $this->assertNotNull($classroom->teacher);
            $this->assertTrue($classroom->teacher->hasRole('guru'));
            $this->assertCount(3, $classroom->users);
        }
    }

    public function test_rerunning_the_seeder_does_not_reset_an_existing_admin_password(): void
    {
        $this->seed(DemoSeeder::class);
        $admin = User::role('admin')->sole();
        $originalPasswordHash = $admin->password;

        config([
            'demo.admin_initial_password' => 'AnotherAdmin-Password-2846',
            'demo.seed_account_password' => 'AnotherDemo-Password-6183',
        ]);

        $this->seed(DemoSeeder::class);

        $this->assertSame($originalPasswordHash, $admin->fresh()->password);
        $this->assertTrue(Hash::check('SecureAdmin-Password-9482', $admin->fresh()->password));
        $this->assertSame(1, User::role('admin')->count());
        $this->assertSame(3, Classroom::count());
        $this->assertSame(9, User::role('siswa')->count());
    }
}
