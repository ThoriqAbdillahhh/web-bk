<?php

namespace Tests\Feature;

use App\Models\Classroom;
use App\Models\User;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TeacherClassroomScopeTest extends TestCase
{
    use RefreshDatabase;

    public function test_teacher_only_sees_shared_journals_from_the_assigned_class(): void
    {
        $this->seed(RoleSeeder::class);
        [$teacher, $student, $otherStudent] = $this->createClassroomUsers();

        $student->journals()->create([
            'week_no' => 1,
            'q1' => 'ASSIGNED CLASS JOURNAL MARKER',
            'q2' => 'Reflection',
            'q3' => 'Next step',
            'is_shared' => true,
        ]);
        $otherStudent->journals()->create([
            'week_no' => 1,
            'q1' => 'UNASSIGNED CLASS JOURNAL MARKER',
            'q2' => 'Reflection',
            'q3' => 'Next step',
            'is_shared' => true,
        ]);

        $response = $this->actingAs($teacher)->get(route('guru.journals.index'));

        $response->assertOk()
            ->assertSee('ASSIGNED CLASS STUDENT MARKER')
            ->assertDontSee('UNASSIGNED CLASS STUDENT MARKER');
    }

    public function test_teacher_cannot_update_a_consultation_from_another_class(): void
    {
        $this->seed(RoleSeeder::class);
        [$teacher, , $otherStudent] = $this->createClassroomUsers();
        $consultation = $otherStudent->consultations()->create(['topic' => 'Private consultation']);

        $response = $this->actingAs($teacher)->patch(
            route('guru.consultations.update', $consultation),
            ['status' => 'selesai']
        );

        $response->assertForbidden();
        $this->assertSame('menunggu', $consultation->fresh()->status);
    }

    private function createClassroomUsers(): array
    {
        $teacher = User::factory()->create();
        $teacher->assignRole('guru');
        $otherTeacher = User::factory()->create();
        $otherTeacher->assignRole('guru');

        $classroom = Classroom::create(['name' => 'Assigned class', 'teacher_id' => $teacher->id]);
        $otherClassroom = Classroom::create(['name' => 'Other class', 'teacher_id' => $otherTeacher->id]);

        $student = User::factory()->create(['classroom_id' => $classroom->id]);
        $student->nickname = 'ASSIGNED CLASS STUDENT MARKER';
        $student->save();
        $student->assignRole('siswa');
        $otherStudent = User::factory()->create(['classroom_id' => $otherClassroom->id]);
        $otherStudent->nickname = 'UNASSIGNED CLASS STUDENT MARKER';
        $otherStudent->save();
        $otherStudent->assignRole('siswa');

        return [$teacher, $student, $otherStudent];
    }
}
