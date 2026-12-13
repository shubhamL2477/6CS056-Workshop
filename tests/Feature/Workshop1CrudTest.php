<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class Workshop1CrudTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->actingAs(User::factory()->create());
    }

    public function test_student_can_be_created_and_listed(): void
    {
        $response = $this->post(route('students.store'), [
            'name' => 'Ada Lovelace', 'email' => 'ada@example.com', 'phone' => '9800000000',
            'address' => 'London', 'date_of_birth' => '1815-12-10',
        ]);
        $response->assertRedirect(route('students.index'));
        $this->assertDatabaseHas('students', ['email' => 'ada@example.com']);
        $this->get(route('students.index'))->assertOk()->assertSee('Ada Lovelace');
    }

    public function test_student_email_must_be_unique(): void
    {
        Student::create(['name' => 'First Student', 'email' => 'same@example.com', 'phone' => '9800000000']);
        $response = $this->from(route('students.create'))->post(route('students.store'), [
            'name' => 'Second Student', 'email' => 'same@example.com', 'phone' => '9811111111',
        ]);
        $response->assertRedirect(route('students.create'))->assertSessionHasErrors('email');
        $this->assertDatabaseCount('students', 1);
    }

    public function test_student_can_be_updated_and_deleted(): void
    {
        $student = Student::create(['name' => 'Old Name', 'email' => 'old@example.com', 'phone' => '9800000000']);
        $this->put(route('students.update', $student->id), [
            'name' => 'New Name', 'email' => 'old@example.com', 'phone' => '9811111111',
        ])->assertRedirect(route('students.show', $student->id));
        $this->assertDatabaseHas('students', ['name' => 'New Name']);
        $this->delete(route('students.destroy', $student->id))->assertRedirect(route('students.index'));
        $this->assertDatabaseMissing('students', ['id' => $student->id]);
    }

    public function test_course_can_be_created(): void
    {
        $this->post(route('courses.store'), [
            'name' => 'Laravel Fundamentals', 'description' => 'Laravel basics', 'duration' => 10,
            'fee' => 250.00, 'difficulty' => 'Easy', 'is_active' => 1,
        ])->assertRedirect(route('courses.index'));
        $this->assertDatabaseHas('courses', ['name' => 'Laravel Fundamentals', 'difficulty' => 'Easy']);
        $this->get(route('courses.index'))->assertOk()->assertSee('Laravel Fundamentals');
    }

    public function test_course_can_be_updated_and_deleted(): void
    {
        $course = Course::create([
            'name' => 'Old Course',
            'description' => 'Old description',
            'duration' => 4,
            'fee' => 100.00,
            'difficulty' => 'Easy',
            'is_active' => true,
        ]);
        $course->user()->associate(auth()->user());
        $course->save();

        $this->put(route('courses.update', $course->id), [
            'name' => 'Updated Course',
            'description' => 'Updated description',
            'duration' => 6,
            'fee' => 150.00,
            'difficulty' => 'Medium',
            'is_active' => 1,
        ])->assertRedirect(route('courses.show', $course->id));

        $this->assertDatabaseHas('courses', [
            'name' => 'Updated Course',
            'difficulty' => 'Medium',
        ]);

        $this->delete(route('courses.destroy', $course->id))
            ->assertRedirect(route('courses.index'));

        $this->assertDatabaseMissing('courses', ['id' => $course->id]);
    }
}
