<x-layouts.app title="Courses">
    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <h1 class="text-3xl font-bold tracking-tight text-slate-900">Courses</h1>
            <p class="mt-1 text-sm text-slate-500">Find and manage the training institute courses available to you.</p>
        </div>
        <a href="{{ route('courses.create') }}" class="rounded-md bg-blue-600 px-4 py-2.5 text-center text-sm font-semibold text-white transition hover:bg-blue-700">Create Course</a>
    </div>

    <div class="mb-6 max-w-xl space-y-1.5">
        <label for="course-search" class="block text-sm font-medium text-slate-700">Search Courses</label>
        <input type="search" id="course-search" placeholder="Search by course name..." class="block w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-200">
    </div>

    <div class="overflow-x-auto rounded-xl border border-slate-200 bg-white shadow-sm">
    <table class="w-full min-w-[850px] text-left text-sm">
        <thead>
            <tr class="bg-slate-100 text-xs uppercase tracking-wide text-slate-600"><th class="px-4 py-3 font-semibold">ID</th><th class="px-4 py-3 font-semibold">Name</th><th class="px-4 py-3 font-semibold">Duration</th><th class="px-4 py-3 font-semibold">Fee</th><th class="px-4 py-3 font-semibold">Difficulty</th><th class="px-4 py-3 font-semibold">Active</th><th class="px-4 py-3 font-semibold">Actions</th></tr>
        </thead>
        <tbody id="course-results"></tbody>
    </table>
    </div>
</x-layouts.app>

@push('scripts')
    <script src="{{ asset('js/courses.js') }}" defer></script>
@endpush
