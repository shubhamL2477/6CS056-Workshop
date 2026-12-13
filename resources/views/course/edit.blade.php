<x-layouts.app title="Edit Course">
    <div class="mx-auto w-full max-w-2xl">
    <h1 class="mb-6 text-3xl font-bold tracking-tight text-slate-900">Edit Course</h1>
    <form action="{{ route('courses.update', $course) }}" method="POST" class="space-y-5 rounded-xl border border-slate-200 bg-white p-5 shadow-sm sm:p-8">
        @csrf
        @method('PUT')
        @include('course._form')
        <div class="flex flex-col gap-3 pt-2 sm:flex-row sm:items-center">
            <button type="submit" class="rounded-md bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-blue-700">Update Course</button>
            <a href="{{ route('courses.show', $course) }}" class="rounded-md px-4 py-2.5 text-center text-sm font-semibold text-slate-600 transition hover:bg-slate-100">Cancel</a>
        </div>
    </form>
    </div>
</x-layouts.app>
