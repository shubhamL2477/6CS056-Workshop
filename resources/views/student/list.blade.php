<x-layouts.app title="Students">
    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <h1 class="text-3xl font-bold tracking-tight text-slate-900">Students</h1>
            <p class="mt-1 text-sm text-slate-500">Search and manage students in the training institute.</p>
        </div>
        <a href="{{ route('students.create') }}" class="rounded-md bg-blue-600 px-4 py-2.5 text-center text-sm font-semibold text-white transition hover:bg-blue-700">Create Student</a>
    </div>

    <div class="mb-6 max-w-xl space-y-1.5">
        <label for="student-search" class="block text-sm font-medium text-slate-700">Search Students</label>
        <input type="search" id="student-search" placeholder="Search by name, email, or phone..." class="block w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-200">
    </div>

    <div class="overflow-x-auto rounded-xl border border-slate-200 bg-white shadow-sm">
    <table class="w-full min-w-[650px] text-left text-sm">
        <thead>
            <tr class="bg-slate-100 text-xs uppercase tracking-wide text-slate-600"><th class="px-4 py-3 font-semibold">ID</th><th class="px-4 py-3 font-semibold">Name</th><th class="px-4 py-3 font-semibold">Email</th><th class="px-4 py-3 font-semibold">Phone</th><th class="px-4 py-3 font-semibold">Actions</th></tr>
        </thead>
        <tbody id="student-table-body"></tbody>
    </table>
    </div>

    <div id="student-pagination" class="mt-5 flex items-center justify-center gap-4 text-sm text-slate-600">
        <button type="button" id="student-previous" class="rounded-md border border-slate-300 bg-white px-3 py-2 font-medium transition hover:bg-slate-100 disabled:cursor-not-allowed disabled:opacity-50" disabled>Previous</button>
        <span id="student-page" class="font-medium">Page 1</span>
        <button type="button" id="student-next" class="rounded-md border border-slate-300 bg-white px-3 py-2 font-medium transition hover:bg-slate-100 disabled:cursor-not-allowed disabled:opacity-50" disabled>Next</button>
    </div>
</x-layouts.app>

@push('scripts')
    <script src="{{ asset('js/students.js') }}" defer></script>
@endpush
