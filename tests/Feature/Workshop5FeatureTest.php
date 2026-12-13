<?php

namespace Tests\Feature;

use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class Workshop5FeatureTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_search_only_their_own_courses(): void
    {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();
        $user->courses()->create($this->courseData('Laravel Basics'));
        $otherUser->courses()->create($this->courseData('Vue Basics'));

        $response = $this->actingAs($user)->getJson(route('courses.search', ['search' => 'Basics']));

        $response->assertOk()->assertJsonCount(1)->assertJsonFragment(['name' => 'Laravel Basics']);
        $response->assertJsonMissing(['name' => 'Vue Basics']);
    }

    public function test_admin_can_search_all_courses(): void
    {
        $admin = User::factory()->create();
        $admin->role = 'admin';
        $admin->save();
        $user = User::factory()->create();
        $admin->courses()->create($this->courseData('Laravel Basics'));
        $user->courses()->create($this->courseData('Vue Basics'));

        $this->actingAs($admin)
            ->getJson(route('courses.search', ['search' => 'Basics']))
            ->assertOk()
            ->assertJsonCount(2);
    }

    public function test_student_data_returns_paginated_search_results(): void
    {
        $this->actingAs(User::factory()->create());
        foreach (range(1, 11) as $number) {
            Student::create([
                'name' => "Student {$number}",
                'email' => "student{$number}@search.test",
                'phone' => "98000000{$number}",
            ]);
        }
        Student::create(['name' => 'Ada Lovelace', 'email' => 'ada@search.test', 'phone' => '9800000000']);

        $this->getJson(route('students.data', ['search' => 'Ada', 'page' => 1]))
            ->assertOk()
            ->assertJsonPath('current_page', 1)
            ->assertJsonPath('last_page', 1)
            ->assertJsonCount(1, 'students')
            ->assertJsonPath('students.0.name', 'Ada Lovelace');
    }

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get(route('students.index'))->assertRedirect(route('login'));
        $this->get(route('courses.index'))->assertRedirect(route('login'));
    }

    private function courseData(string $name): array
    {
        return [
            'name' => $name,
            'description' => 'Course description',
            'duration' => 6,
            'fee' => 150,
            'difficulty' => 'Easy',
            'is_active' => true,
        ];
    }
}
