<!DOCTYPE html>
<html lang="en">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Create Student</title></head>
<body>
<nav><a href="{{ route('students.index') }}">Students</a> | <a href="{{ route('courses.index') }}">Courses</a></nav>
<h1>Create Student</h1>
@if ($errors->any())
<div><h2>Please fix the following errors:</h2><ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
@endif
<form action="{{ route('students.store') }}" method="POST">
@csrf
<p><label for="name">Name</label><br><input id="name" name="name" value="{{ old('name') }}" required></p>
<p><label for="email">Email</label><br><input id="email" type="email" name="email" value="{{ old('email') }}" required></p>
<p><label for="phone">Phone</label><br><input id="phone" name="phone" value="{{ old('phone') }}" required></p>
<p><label for="address">Address</label><br><textarea id="address" name="address">{{ old('address') }}</textarea></p>
<p><label for="date_of_birth">Date of Birth</label><br><input id="date_of_birth" type="date" name="date_of_birth" value="{{ old('date_of_birth') }}"></p>
<button type="submit">Create Student</button>
</form>
<p><a href="{{ route('students.index') }}">Back to Students</a></p>
</body>
</html>
