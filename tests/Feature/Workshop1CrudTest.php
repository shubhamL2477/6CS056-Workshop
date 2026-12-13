<?php

namespace Tests\Feature;

use App\Models\Student;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class Workshop1CrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_student_can_be_created_and_listed(): void
    {
        $response = $this->post(route('students.store'), [
            'name' => 'Ada Lovelace',
            'email' => 'ada@example.com',
            'phone' => '9800000000',
            'address' => 'London',
            'date_of_birth' => '1815-12-10',
        ]);

        $response->assertRedirect(route('students.index'));
        $this->assertDatabaseHas('students', ['email' => 'ada@example.com']);
        $this->get(route('students.index'))->assertOk()->assertSee('Ada Lovelace');
    }

    public function test_student_email_must_be_unique(): void
    {
        Student::create([
            'name' => 'First Student',
            'email' => 'same@example.com',
            'phone' => '9800000000',
        ]);

        $response = $this->from(route('students.create'))->post(route('students.store'), [
            'name' => 'Second Student',
            'email' => 'same@example.com',
            'phone' => '9811111111',
        ]);

        $response->assertRedirect(route('students.create'));
        $response->assertSessionHasErrors('email');
        $this->assertDatabaseCount('students', 1);
    }

    public function test_student_can_be_updated_and_deleted(): void
    {
        $student = Student::create([
            'name' => 'Old Name',
            'email' => 'old@example.com',
            'phone' => '9800000000',
        ]);

        $this->put(route('students.update', $student->id), [
            'name' => 'New Name',
            'email' => 'old@example.com',
            'phone' => '9811111111',
        ])->assertRedirect(route('students.show', $student->id));

        $this->assertDatabaseHas('students', ['name' => 'New Name']);

        $this->delete(route('students.destroy', $student->id))
            ->assertRedirect(route('students.index'));

        $this->assertDatabaseMissing('students', ['id' => $student->id]);
    }

    public function test_course_can_be_created(): void
    {
        $this->post(route('courses.store'), [
            'name' => 'Laravel Fundamentals',
            'duration' => 10,
            'fee' => 250.00,
            'difficulty' => 'Easy',
        ])->assertRedirect(route('courses.index'));

        $this->assertDatabaseHas('courses', [
            'name' => 'Laravel Fundamentals',
            'difficulty' => 'Easy',
        ]);

        $this->get(route('courses.index'))->assertOk()->assertSee('Laravel Fundamentals');
    }
}
