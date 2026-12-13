<x-layouts.app title="Student Details">
    <div class="mb-6">
        <h1 class="text-3xl font-bold tracking-tight text-slate-900">Student Details</h1>
        <p class="mt-1 text-sm text-slate-500">Review the student profile and contact information.</p>
    </div>
    <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm sm:p-8">
        <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
            <div><p class="text-xs font-semibold uppercase tracking-wide text-slate-500">ID</p><p class="mt-1 text-lg font-semibold text-slate-900">{{ $student->id }}</p></div>
            <div><p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Name</p><p class="mt-1 text-lg font-semibold text-slate-900">{{ $student->name }}</p></div>
            <div><p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Email</p><p class="mt-1 text-slate-900">{{ $student->email }}</p></div>
            <div><p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Phone</p><p class="mt-1 text-slate-900">{{ $student->phone }}</p></div>
            <div><p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Address</p><p class="mt-1 text-slate-900">{{ $student->address ?: 'Not provided' }}</p></div>
            <div><p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Date of Birth</p><p class="mt-1 text-slate-900">{{ $student->date_of_birth?->format('d M Y') ?: 'Not provided' }}</p></div>
            <div><p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Age:</p><p class="mt-1 text-slate-900">{{ $student->age ?? 'Not available' }}</p></div>
        </div>
    <div class="mt-8 flex flex-col gap-3 sm:flex-row">
        <a href="{{ route('students.edit', $student) }}" class="rounded-md bg-blue-600 px-4 py-2.5 text-center text-sm font-semibold text-white transition hover:bg-blue-700">Edit Student</a>
        <a href="{{ route('students.index') }}" class="rounded-md px-4 py-2.5 text-center text-sm font-semibold text-slate-600 transition hover:bg-slate-100">Back to Students</a>
    </div>
    </div>
</x-layouts.app>
