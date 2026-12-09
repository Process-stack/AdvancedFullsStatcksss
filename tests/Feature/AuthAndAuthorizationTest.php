<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Artisan;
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

    public function test_registration_rejects_duplicate_email(): void
    {
        User::factory()->create(['email' => 'taken@example.com']);

        $this->post('/register', [
            'name' => 'Duplicate User',
            'email' => 'taken@example.com',
            'password' => 'Password@123',
            'password_confirmation' => 'Password@123',
        ])->assertSessionHasErrors('email');
    }

    public function test_login_logout_and_protected_routes(): void
    {
        $user = User::factory()->create([
            'password' => Hash::make('Password@123'),
        ]);

        $this->get('/students')->assertRedirect('/login');
        $this->get('/courses')->assertRedirect('/login');

        $this->post('/login', [
            'email' => $user->email,
            'password' => 'Password@123',
        ])->assertRedirect('/courses');

        $this->post('/logout')->assertRedirect('/');
        $this->get('/courses')->assertRedirect('/login');
    }

    public function test_invalid_login_is_rejected_without_disclosing_account_existence(): void
    {
        User::factory()->create([
            'email' => 'known@example.com',
            'password' => Hash::make('Password@123'),
        ]);

        $response = $this->from('/login')->post('/login', [
            'email' => 'unknown@example.com',
            'password' => 'incorrect',
        ]);

        $response->assertRedirect('/login')->assertSessionHasErrors('email');
        $this->assertSame(
            'The provided credentials are invalid.',
            session('errors')->first('email')
        );

        $response = $this->from('/login')->post('/login', [
            'email' => 'known@example.com',
            'password' => 'incorrect',
        ]);

        $response->assertRedirect('/login')->assertSessionHasErrors('email');
        $this->assertSame(
            'The provided credentials are invalid.',
            session('errors')->first('email')
        );
    }

    public function test_successful_login_regenerates_the_session_id(): void
    {
        $user = User::factory()->create([
            'password' => Hash::make('Password@123'),
        ]);
        $this->get('/login');
        $sessionIdBeforeLogin = session()->getId();

        $response = $this->post('/login', [
            'email' => $user->email,
            'password' => 'Password@123',
        ]);

        $response->assertRedirect('/courses');
        $this->assertNotSame($sessionIdBeforeLogin, $response->getSession()->getId());
    }

    public function test_admin_seeder_creates_an_admin_user(): void
    {
        Artisan::call('db:seed', ['--class' => 'Database\\Seeders\\AdminSeeder']);

        $admin = User::where('email', 'admin@example.com')->firstOrFail();
        $this->assertSame('admin', $admin->role);
        $this->assertTrue(Hash::check('Admin@123', $admin->password));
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

        $this->get("/courses/{$course->id}/edit")->assertForbidden();
        $this->put("/courses/{$course->id}", $this->courseData(['name' => 'Stolen']))
            ->assertForbidden();
        $this->delete("/courses/{$course->id}")->assertForbidden();
        $this->assertDatabaseHas('courses', [
            'id' => $course->id,
            'name' => 'Week 4 Course',
        ]);
    }

    public function test_students_are_shared_between_regular_users(): void
    {
        $student = Student::create([
            'name' => 'Shared Student',
            'email' => 'shared@example.com',
            'phone' => '9800000000',
            'address' => 'Kathmandu',
            'date_of_birth' => '2002-04-15',
        ]);

        $this->actingAs(User::factory()->create())
            ->get('/students')
            ->assertOk()
            ->assertSee('student-table-body', false)
            ->assertDontSee($student->name);

        $this->getJson('/students/data?search=Shared')
            ->assertOk()
            ->assertJsonFragment(['name' => $student->name]);
    }

    public function test_admin_can_manage_shared_students(): void
    {
        $student = Student::create([
            'name' => 'Institute Student',
            'email' => 'institute@example.com',
            'phone' => '9800000000',
            'address' => 'Kathmandu',
            'date_of_birth' => '2002-04-15',
        ]);
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin);

        $this->get('/students')
            ->assertOk()
            ->assertSee('student-table-body', false)
            ->assertDontSee($student->name);
        $this->getJson('/students/data?search=Institute')
            ->assertOk()
            ->assertJsonFragment(['name' => $student->name]);
        $this->get("/students/{$student->id}")->assertOk();
        $this->put("/students/{$student->id}", [
            'name' => 'Institute Student Updated',
            'email' => $student->email,
            'phone' => $student->phone,
            'address' => $student->address,
            'date_of_birth' => $student->date_of_birth->format('Y-m-d'),
        ])->assertRedirect("/students/{$student->id}");

        $this->delete("/students/{$student->id}")->assertRedirect('/students');
        $this->assertDatabaseMissing('students', ['id' => $student->id]);
    }

    public function test_admin_can_manage_every_course(): void
    {
        $owner = User::factory()->create();
        $admin = User::factory()->create(['role' => 'admin']);
        $course = $owner->courses()->create($this->courseData());

        $this->actingAs($admin);

        $this->get('/courses')
            ->assertViewHas('courses', fn ($courses) => $courses->contains('id', $course->id));
        $this->get("/courses/{$course->id}")->assertOk();
        $this->get("/courses/{$course->id}/edit")->assertOk();
        $this->put("/courses/{$course->id}", $this->courseData(['name' => 'Updated']))
            ->assertRedirect("/courses/{$course->id}");
        $this->delete("/courses/{$course->id}")
            ->assertRedirect('/courses');
    }
}
