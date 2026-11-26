<?php

namespace Tests\Feature;

use App\Models\Strength;
use App\Models\User;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StudentPersonalDataTest extends TestCase
{
    use RefreshDatabase;

    public function test_student_can_submit_and_view_a_consultation_request(): void
    {
        $this->seed(RoleSeeder::class);
        $student = User::factory()->create();
        $student->assignRole('siswa');

        $response = $this->actingAs($student)->post(route('siswa.consultations.store'), [
            'topic' => 'Help me plan my study schedule',
        ]);

        $response->assertRedirect(route('siswa.consultations.index'));
        $this->assertDatabaseHas('consultations', [
            'user_id' => $student->id,
            'topic' => 'Help me plan my study schedule',
        ]);

        $this->get(route('siswa.consultations.index'))
            ->assertOk()
            ->assertSee('Help me plan my study schedule');
    }

    public function test_student_strengths_page_only_displays_their_own_records(): void
    {
        $this->seed(RoleSeeder::class);
        $student = User::factory()->create();
        $student->assignRole('siswa');
        $otherStudent = User::factory()->create();

        $strength = new Strength(['kind' => 'kekuatan', 'title' => 'My teamwork strength']);
        $strength->user_id = $student->id;
        $strength->save();

        $otherStrength = new Strength(['kind' => 'minat', 'title' => 'Another student private interest']);
        $otherStrength->user_id = $otherStudent->id;
        $otherStrength->save();

        $this->actingAs($student)->get(route('siswa.strengths.index'))
            ->assertOk()
            ->assertSee('My teamwork strength')
            ->assertDontSee('Another student private interest');
    }
}
