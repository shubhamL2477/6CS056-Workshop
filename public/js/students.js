let currentStudentPage = 1;
let lastStudentPage = 1;
let studentSearchTimeout;
let studentController = null;

const studentSearchInput = document.querySelector('#student-search');
const studentTableBody = document.querySelector('#student-table-body');

function escapeStudentHtml(value) {
    const element = document.createElement('div');
    element.textContent = value ?? '';
    return element.innerHTML;
}

function renderStudents(students) {
    if (!students.length) {
        return '<tr><td colspan="5">No students found.</td></tr>';
    }

    return students.map((student) => `
        <tr class="border-t border-slate-200 transition hover:bg-slate-50">
            <td class="whitespace-nowrap px-4 py-3">${student.id}</td>
            <td class="whitespace-nowrap px-4 py-3 font-medium text-slate-900">${escapeStudentHtml(student.name)}</td>
            <td class="whitespace-nowrap px-4 py-3">${escapeStudentHtml(student.email)}</td>
            <td class="whitespace-nowrap px-4 py-3">${escapeStudentHtml(student.phone)}</td>
            <td class="whitespace-nowrap px-4 py-3">
                <a class="mr-3 font-medium text-blue-600 hover:text-blue-800" href="/students/${student.id}">View</a>
                <a class="font-medium text-blue-600 hover:text-blue-800" href="/students/${student.id}/edit">Edit</a>
            </td>
        </tr>`).join('');
}

function updateStudentPagination(currentPage, lastPage) {
    document.querySelector('#student-previous').disabled = currentPage <= 1;
    document.querySelector('#student-next').disabled = currentPage >= lastPage;
    document.querySelector('#student-page').textContent = `Page ${currentPage} of ${lastPage}`;
}

async function loadStudents(page = 1) {
    if (studentController) studentController.abort();
    studentController = new AbortController();
    const params = new URLSearchParams({ search: studentSearchInput?.value ?? '', page });

    try {
        const response = await fetch(`/students/data?${params}`, {
            headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
            signal: studentController.signal,
        });
        if (!response.ok) throw new Error('Student request failed');
        const data = await response.json();
        studentTableBody.innerHTML = renderStudents(data.students);
        currentStudentPage = data.current_page;
        lastStudentPage = data.last_page;
        updateStudentPagination(currentStudentPage, lastStudentPage);
    } catch (error) {
        if (error.name === 'AbortError') return;
        studentTableBody.innerHTML = '<tr><td colspan="5">Unable to load students. Please try again.</td></tr>';
    }
}

document.addEventListener('DOMContentLoaded', () => {
    loadStudents(1);
    document.querySelector('#student-next')?.addEventListener('click', () => {
        if (currentStudentPage < lastStudentPage) loadStudents(currentStudentPage + 1);
    });
    document.querySelector('#student-previous')?.addEventListener('click', () => {
        if (currentStudentPage > 1) loadStudents(currentStudentPage - 1);
    });
    studentSearchInput?.addEventListener('input', () => {
        clearTimeout(studentSearchTimeout);
        studentSearchTimeout = setTimeout(() => loadStudents(1), 300);
    });
});
