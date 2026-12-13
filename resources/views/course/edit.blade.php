<!DOCTYPE html>
<html lang="en">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Edit Course</title></head>
<body>
<nav><a href="{{ route('students.index') }}">Students</a> | <a href="{{ route('courses.index') }}">Courses</a></nav>
<h1>Edit Course</h1>
@if ($errors->any())<div><h2>Please fix the following errors:</h2><ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
<form action="{{ route('courses.update', $course->id) }}" method="POST">
@csrf @method('PUT')
<p><label for="name">Name</label><br><input id="name" name="name" value="{{ old('name', $course->name) }}" required></p>
<p><label for="description">Description</label><br><textarea id="description" name="description" required>{{ old('description', $course->description) }}</textarea></p>
<p><label for="duration">Duration (weeks)</label><br><input id="duration" type="number" min="1" name="duration" value="{{ old('duration', $course->duration) }}" required></p>
<p><label for="fee">Fee</label><br><input id="fee" type="number" min="0" step="0.01" name="fee" value="{{ old('fee', $course->fee) }}" required></p>
<p><label for="difficulty">Difficulty</label><br><select id="difficulty" name="difficulty" required>@foreach (['Easy', 'Medium', 'Hard'] as $level)<option value="{{ $level }}" @selected(old('difficulty', $course->difficulty) === $level)>{{ $level }}</option>@endforeach</select></p>
<p><input type="hidden" name="is_active" value="0"><label><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $course->is_active))> Course is active</label></p>
<button type="submit">Update Course</button>
</form><p><a href="{{ route('courses.index') }}">Back to Courses</a></p>
</body>
</html>
