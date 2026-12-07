<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class Workshop5Test extends TestCase
{
    use RefreshDatabase;

    public function test_course_search_is_private_for_normal_users(): void
    {
        $owner = User::factory()->create(['role' => 'user']);
        $other = User::factory()->create(['role' => 'user']);

        $owner->courses()->create([
            'name' => 'Laravel Basics',
            'description' => 'Laravel course',
            'duration' => 4,
            'fee' => 199.99,
            'difficulty' => 'medium',
            'is_active' => true,
        ]);
        $other->courses()->create([
            'name' => 'Laravel Advanced',
            'description' => 'Advanced Laravel',
            'duration' => 6,
            'fee' => 299.99,
            'difficulty' => 'hard',
            'is_active' => true,
        ]);

        $this->actingAs($owner)
            ->getJson('/courses/search?search=Laravel')
            ->assertOk()
            ->assertJsonCount(1)
            ->assertJsonFragment(['name' => 'Laravel Basics'])
            ->assertJsonMissing(['name' => 'Laravel Advanced']);

        $this->actingAs(User::factory()->create(['role' => 'admin']))
            ->getJson('/courses/search?search=Laravel')
            ->assertOk()
            ->assertJsonCount(2);
    }

    public function test_student_index_does_not_load_students_and_data_endpoint_paginates(): void
    {
        $user = User::factory()->create();

        for ($index = 1; $index <= 12; $index++) {
            Student::create([
                'name' => 'Student ' . $index,
                'email' => 'student' . $index . '@example.com',
                'phone' => '9800000' . $index,
            ]);
        }

        $this->actingAs($user)
            ->get('/students')
            ->assertOk()
            ->assertSee('student-table-body', false)
            ->assertDontSee('Student 12');

        $this->actingAs($user)
            ->getJson('/students/data?page=1')
            ->assertOk()
            ->assertJsonPath('current_page', 1)
            ->assertJsonPath('last_page', 2)
            ->assertJsonCount(10, 'students');

        $this->actingAs($user)
            ->getJson('/students/data?search=Student 12&page=1')
            ->assertOk()
            ->assertJsonPath('current_page', 1)
            ->assertJsonPath('last_page', 1)
            ->assertJsonCount(1, 'students')
            ->assertJsonFragment(['name' => 'Student 12']);
    }
}
