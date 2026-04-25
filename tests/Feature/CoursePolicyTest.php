<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CoursePolicyTest extends TestCase
{
    use RefreshDatabase;

    public function test_teacher_cannot_edit_other_teachers_course(): void
    {
        $this->seed(RolePermissionSeeder::class);

        $teacherA = User::factory()->create(['status' => 'active', 'email_verified_at' => now()]);
        $teacherB = User::factory()->create(['status' => 'active', 'email_verified_at' => now()]);

        $teacherA->assignRole('teacher');
        $teacherB->assignRole('teacher');

        $course = Course::create([
            'title' => 'PHP',
            'description' => 'demo',
            'teacher_id' => $teacherA->id,
            'is_active' => true,
        ]);

        $this->actingAs($teacherB)
            ->put(route('courses.update', $course), [
                'title' => 'Changed',
                'description' => 'Changed',
                'is_active' => true,
            ])
            ->assertForbidden();
    }
}
