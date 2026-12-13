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
        <tr>
            <td>${student.id}</td>
            <td>${escapeStudentHtml(student.name)}</td>
            <td>${escapeStudentHtml(student.email)}</td>
            <td>${escapeStudentHtml(student.phone)}</td>
            <td class="actions">
                <a href="/students/${student.id}">View</a>
                <a href="/students/${student.id}/edit">Edit</a>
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
