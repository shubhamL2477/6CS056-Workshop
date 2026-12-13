<?php

namespace Tests\Feature;

use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class Workshop2ArchitectureTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->actingAs(User::factory()->create());
    }

    public function test_student_and_course_pages_use_the_shared_layout(): void
    {
        $this->get(route('students.index'))
            ->assertOk()
            ->assertSee('Training Institute')
            ->assertSee('Students')
            ->assertSee('Courses')
            ->assertSee('Training Institute Management System');

        $this->get(route('courses.index'))
            ->assertOk()
            ->assertSee('Training Institute')
            ->assertSee('Students')
            ->assertSee('Courses')
            ->assertSee('Training Institute Management System');
    }

    public function test_route_model_binding_returns_not_found_for_missing_records(): void
    {
        $this->get('/students/9999')->assertNotFound();
        $this->get('/courses/9999')->assertNotFound();
    }

    public function test_student_date_cast_and_age_accessor_are_used_by_the_detail_view(): void
    {
        $student = Student::create([
            'name' => 'Grace Hopper',
            'email' => 'grace@example.com',
            'phone' => '9800000000',
            'date_of_birth' => '1906-12-09',
        ]);

        $this->get(route('students.show', $student))
            ->assertOk()
            ->assertSee('09 Dec 1906')
            ->assertSee('Age:');
    }
}
