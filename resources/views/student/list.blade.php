<x-layouts.app title="Students">
    <div class="page-heading">
        <div>
            <h1>Students</h1>
            <p>Search and manage students in the training institute.</p>
        </div>
        <a href="{{ route('students.create') }}" class="btn">Create Student</a>
    </div>

    <div class="form-group search-group">
        <label for="student-search">Search Students</label>
        <input type="search" id="student-search" placeholder="Search by name, email, or phone...">
    </div>

    <table>
        <thead>
            <tr><th>ID</th><th>Name</th><th>Email</th><th>Phone</th><th>Actions</th></tr>
        </thead>
        <tbody id="student-table-body"></tbody>
    </table>

    <div id="student-pagination" class="pagination-controls">
        <button type="button" id="student-previous" class="btn btn-secondary" disabled>Previous</button>
        <span id="student-page">Page 1</span>
        <button type="button" id="student-next" class="btn btn-secondary" disabled>Next</button>
    </div>
</x-layouts.app>

@push('scripts')
    <script src="{{ asset('js/students.js') }}" defer></script>
@endpush
