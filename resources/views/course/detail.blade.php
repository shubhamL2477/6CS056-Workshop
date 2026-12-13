<x-layouts.app title="Course Details">
    <div class="mb-6">
        <h1 class="text-3xl font-bold tracking-tight text-slate-900">Course Details</h1>
        <p class="mt-1 text-sm text-slate-500">Review the course information and availability.</p>
    </div>
    <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm sm:p-8">
        <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
            <div><p class="text-xs font-semibold uppercase tracking-wide text-slate-500">ID</p><p class="mt-1 text-lg font-semibold text-slate-900">{{ $course->id }}</p></div>
            <div><p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Name</p><p class="mt-1 text-lg font-semibold text-slate-900">{{ $course->name }}</p></div>
            <div class="md:col-span-2"><p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Description</p><p class="mt-1 text-slate-900">{{ $course->description ?: 'Not provided' }}</p></div>
            <div><p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Duration</p><p class="mt-1 text-slate-900">{{ $course->duration }} weeks</p></div>
            <div><p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Fee</p><p class="mt-1 text-slate-900">Rs. {{ number_format((float) $course->fee, 2) }}</p></div>
            <div><p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Difficulty</p><p class="mt-1 text-slate-900">{{ $course->difficulty }}</p></div>
            <div><p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Active</p><p class="mt-1 text-slate-900">{{ $course->is_active ? 'Yes' : 'No' }}</p></div>
        </div>
    <div class="mt-8 flex flex-col gap-3 sm:flex-row">
        <a href="{{ route('courses.edit', $course) }}" class="rounded-md bg-blue-600 px-4 py-2.5 text-center text-sm font-semibold text-white transition hover:bg-blue-700">Edit Course</a>
        <a href="{{ route('courses.index') }}" class="rounded-md px-4 py-2.5 text-center text-sm font-semibold text-slate-600 transition hover:bg-slate-100">Back to Courses</a>
    </div>
    </div>
</x-layouts.app>
