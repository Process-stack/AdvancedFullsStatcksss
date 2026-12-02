<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ApiAuthorizationTest extends TestCase
{
    use RefreshDatabase;

    private function courseData(array $overrides = []): array
    {
        return array_merge([
            'name' => 'API Course',
            'description' => 'Owned through the API.',
            'duration' => 6,
            'fee' => 1200,
            'difficulty' => 'medium',
            'is_active' => true,
        ], $overrides);
    }

    public function test_api_resources_require_authentication(): void
    {
        $this->getJson('/api/courses')->assertUnauthorized();
        $this->getJson('/api/students')->assertUnauthorized();
    }

    public function test_api_course_creation_uses_authenticated_owner_and_list_is_private(): void
    {
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();

        $response = $this->actingAs($owner)->postJson('/api/courses', $this->courseData([
            'user_id' => $otherUser->id,
        ]));

        $response->assertCreated()->assertJsonPath('data.name', 'API Course');
        $course = Course::firstOrFail();
        $this->assertSame($owner->id, $course->user_id);

        $this->actingAs($otherUser)
            ->getJson('/api/courses')
            ->assertOk()
            ->assertJsonCount(0, 'data');
    }

    public function test_api_course_gate_blocks_other_users_and_allows_admin(): void
    {
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();
        $admin = User::factory()->create(['role' => 'admin']);
        $course = $owner->courses()->create($this->courseData());

        $this->actingAs($otherUser);
        $this->getJson("/api/courses/{$course->id}")->assertForbidden();
        $this->putJson("/api/courses/{$course->id}", $this->courseData())
            ->assertForbidden();
        $this->deleteJson("/api/courses/{$course->id}")->assertForbidden();
        $this->assertDatabaseHas('courses', ['id' => $course->id]);

        $this->actingAs($admin);
        $this->getJson('/api/courses')
            ->assertOk()
            ->assertJsonFragment(['name' => 'API Course']);
        $this->getJson("/api/courses/{$course->id}")->assertOk();
        $this->putJson("/api/courses/{$course->id}", $this->courseData([
            'name' => 'Admin Updated Course',
        ]))->assertOk()->assertJsonPath('data.name', 'Admin Updated Course');
        $this->deleteJson("/api/courses/{$course->id}")->assertNoContent();
    }

    public function test_students_remain_shared_across_api_users(): void
    {
        $student = Student::create([
            'name' => 'Shared API Student',
            'email' => 'api-shared@example.com',
            'phone' => '9800000000',
            'address' => 'Kathmandu',
            'date_of_birth' => '2002-04-15',
        ]);

        $this->actingAs(User::factory()->create())
            ->getJson('/api/students')
            ->assertOk()
            ->assertJsonFragment(['name' => $student->name]);
    }
}
