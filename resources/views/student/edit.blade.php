<!DOCTYPE html>
<html lang="en">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Edit Student</title></head>
<body>
<nav><a href="{{ route('students.index') }}">Students</a> | <a href="{{ route('courses.index') }}">Courses</a></nav>
<h1>Edit Student</h1>
@if ($errors->any())
<div><h2>Please fix the following errors:</h2><ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
@endif
<form action="{{ route('students.update', $student->id) }}" method="POST">
@csrf @method('PUT')
<p><label for="name">Name</label><br><input id="name" name="name" value="{{ old('name', $student->name) }}" required></p>
<p><label for="email">Email</label><br><input id="email" type="email" name="email" value="{{ old('email', $student->email) }}" required></p>
<p><label for="phone">Phone</label><br><input id="phone" name="phone" value="{{ old('phone', $student->phone) }}" required></p>
<p><label for="address">Address</label><br><textarea id="address" name="address">{{ old('address', $student->address) }}</textarea></p>
<p><label for="date_of_birth">Date of Birth</label><br><input id="date_of_birth" type="date" name="date_of_birth" value="{{ old('date_of_birth', $student->date_of_birth) }}"></p>
<button type="submit">Update Student</button>
</form>
<p><a href="{{ route('students.index') }}">Back to Students</a></p>
</body>
</html>
