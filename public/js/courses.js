let courseSearchTimeout;
let courseController = null;

const courseSearchInput = document.querySelector('#course-search');
const courseResults = document.querySelector('#course-results');
const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;

function escapeHtml(value) {
    const element = document.createElement('div');
    element.textContent = value ?? '';
    return element.innerHTML;
}

function buildCourseRow(course) {
    return `
        <tr>
            <td>${course.id}</td>
            <td>${escapeHtml(course.name)}</td>
            <td>${course.duration} weeks</td>
            <td>Rs. ${Number(course.fee).toFixed(2)}</td>
            <td>${escapeHtml(course.difficulty)}</td>
            <td>${course.is_active ? 'Yes' : 'No'}</td>
            <td class="actions">
                <a href="/courses/${course.id}">View</a>
                <a href="/courses/${course.id}/edit">Edit</a>
                <form action="/courses/${course.id}" method="POST" class="inline-form" onsubmit="return confirm('Are you sure you want to delete this record?')">
                    <input type="hidden" name="_token" value="${csrfToken}" autocomplete="off">
                    <input type="hidden" name="_method" value="DELETE">
                    <button type="submit" class="btn btn-danger">Delete</button>
                </form>
            </td>
        </tr>`;
}

async function searchCourses(search = '') {
    if (courseController) courseController.abort();
    courseController = new AbortController();
    const params = new URLSearchParams({ search });

    try {
        const response = await fetch(`/courses/search?${params}`, {
            headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
            signal: courseController.signal,
        });
        if (!response.ok) throw new Error('Course search failed');
        const courses = await response.json();
        courseResults.innerHTML = courses.length
            ? courses.map(buildCourseRow).join('')
            : '<tr><td colspan="7">No courses found.</td></tr>';
    } catch (error) {
        if (error.name === 'AbortError') return;
        courseResults.innerHTML = '<tr><td colspan="7">Unable to load courses. Please try again.</td></tr>';
    }
}

document.addEventListener('DOMContentLoaded', () => {
    searchCourses();
    courseSearchInput?.addEventListener('input', (event) => {
        clearTimeout(courseSearchTimeout);
        courseSearchTimeout = setTimeout(() => searchCourses(event.target.value), 300);
    });
});
