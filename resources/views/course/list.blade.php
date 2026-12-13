<!DOCTYPE html>
<html lang="en">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Courses</title></head>
<body>
<nav><a href="{{ route('students.index') }}">Students</a> | <a href="{{ route('courses.index') }}">Courses</a></nav>
<h1>Courses</h1>
@if (session('success'))<p>{{ session('success') }}</p>@endif
<p><a href="{{ route('courses.create') }}">Create Course</a></p>
<table border="1" cellpadding="8"><thead><tr><th>ID</th><th>Name</th><th>Description</th><th>Duration</th><th>Fee</th><th>Difficulty</th><th>Active</th><th>Actions</th></tr></thead><tbody>
@forelse ($courses as $course)
<tr><td>{{ $course->id }}</td><td>{{ $course->name }}</td><td>{{ $course->description }}</td><td>{{ $course->duration }} weeks</td><td>{{ number_format((float) $course->fee, 2) }}</td><td>{{ $course->difficulty }}</td><td>{{ $course->is_active ? 'Yes' : 'No' }}</td><td>
<a href="{{ route('courses.show', $course->id) }}">View</a>
<a href="{{ route('courses.edit', $course->id) }}">Edit</a>
<form action="{{ route('courses.destroy', $course->id) }}" method="POST" style="display:inline">@csrf @method('DELETE')<button type="submit">Delete</button></form>
</td></tr>
@empty
<tr><td colspan="8">No courses found.</td></tr>
@endforelse
</tbody></table>
</body>
</html>
