<!DOCTYPE html>
<html lang="en">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Create Course</title></head>
<body>
<nav><a href="{{ route('students.index') }}">Students</a> | <a href="{{ route('courses.index') }}">Courses</a></nav>
<h1>Create Course</h1>
@if ($errors->any())<div><h2>Please fix the following errors:</h2><ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
<form action="{{ route('courses.store') }}" method="POST">
@csrf
<p><label for="name">Name</label><br><input id="name" name="name" value="{{ old('name') }}" required></p>
<p><label for="description">Description</label><br><textarea id="description" name="description" required>{{ old('description') }}</textarea></p>
<p><label for="duration">Duration (weeks)</label><br><input id="duration" type="number" min="1" name="duration" value="{{ old('duration') }}" required></p>
<p><label for="fee">Fee</label><br><input id="fee" type="number" min="0" step="0.01" name="fee" value="{{ old('fee') }}" required></p>
<p><label for="difficulty">Difficulty</label><br><select id="difficulty" name="difficulty" required><option value="">Choose difficulty</option>@foreach (['Easy', 'Medium', 'Hard'] as $level)<option value="{{ $level }}" @selected(old('difficulty') === $level)>{{ $level }}</option>@endforeach</select></p>
<p><input type="hidden" name="is_active" value="0"><label><input type="checkbox" name="is_active" value="1" @checked(old('is_active', true))> Course is active</label></p>
<button type="submit">Create Course</button>
</form><p><a href="{{ route('courses.index') }}">Back to Courses</a></p>
</body>
</html>
