<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthAndAuthorizationTest extends TestCase
{
    use RefreshDatabase;

    private function courseData(array $overrides = []): array
    {
        return array_merge([
            'name' => 'Week 4 Course',
            'description' => 'Authorization',
            'duration' => 4,
            'fee' => 1000,
            'difficulty' => 'easy',
            'is_active' => '1',
        ], $overrides);
    }

    public function test_registration_creates_user_with_user_role_and_hashes_password(): void
    {
        $response = $this->post('/register', [
            'name' => 'Regular User',
            'email' => 'regular@example.com',
            'password' => 'Password@123',
            'password_confirmation' => 'Password@123',
            'role' => 'admin',
        ]);

        $response->assertRedirect('/courses');

        $user = User::where('email', 'regular@example.com')->firstOrFail();
        $this->assertSame('user', $user->role);
        $this->assertTrue(Hash::check('Password@123', $user->password));
        $this->assertNotSame('Password@123', $user->password);
    }

    public function test_registration_validation_rejects_bad_data(): void
    {
        $this->post('/register', [
            'name' => '',
            'email' => 'not-an-email',
            'password' => 'secret',
            'password_confirmation' => 'different',
        ])->assertSessionHasErrors(['name', 'email', 'password']);
    }

    public function test_login_logout_and_protected_routes(): void
    {
        $user = User::factory()->create([
            'password' => Hash::make('Password@123'),
        ]);

        $this->get('/courses')->assertRedirect('/login');

        $this->post('/login', [
            'email' => $user->email,
            'password' => 'Password@123',
        ])->assertRedirect('/courses');

        $this->post('/logout')->assertRedirect('/');
        $this->get('/courses')->assertRedirect('/login');
    }

    public function test_course_owner_is_set_and_users_only_see_their_courses(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();

        $this->actingAs($owner);
        $this->post('/courses', $this->courseData())->assertRedirect('/courses');

        $course = Course::firstOrFail();
        $this->assertSame($owner->id, $course->user_id);

        $this->actingAs($other);
        $this->get('/courses')
            ->assertViewHas('courses', fn ($courses) => $courses->isEmpty());

        $this->get("/courses/{$course->id}")
            ->assertForbidden();
    }

    public function test_admin_can_manage_every_course(): void
    {
        $owner = User::factory()->create();
        $admin = User::factory()->create(['role' => 'admin']);
        $course = $owner->courses()->create($this->courseData());

        $this->actingAs($admin);

        $this->get("/courses/{$course->id}")->assertOk();
        $this->get("/courses/{$course->id}/edit")->assertOk();
        $this->put("/courses/{$course->id}", $this->courseData(['name' => 'Updated']))
            ->assertRedirect("/courses/{$course->id}");
        $this->delete("/courses/{$course->id}")
            ->assertRedirect('/courses');
    }
}
