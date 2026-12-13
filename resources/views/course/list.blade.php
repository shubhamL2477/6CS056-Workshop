<x-layouts.app title="Courses">
    <div class="page-heading">
        <div>
            <h1>Courses</h1>
            <p>Find and manage the training institute courses available to you.</p>
        </div>
        <a href="{{ route('courses.create') }}" class="btn">Create Course</a>
    </div>

    <div class="form-group search-group">
        <label for="course-search">Search Courses</label>
        <input type="search" id="course-search" placeholder="Search by course name...">
    </div>

    <table>
        <thead>
            <tr><th>ID</th><th>Name</th><th>Duration</th><th>Fee</th><th>Difficulty</th><th>Active</th><th>Actions</th></tr>
        </thead>
        <tbody id="course-results"></tbody>
    </table>
</x-layouts.app>

@push('scripts')
    <script src="{{ asset('js/courses.js') }}" defer></script>
@endpush
