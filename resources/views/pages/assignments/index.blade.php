@extends('layouts.app')

@section('title', 'Tugas')

@section('breadcrumb')
    <li class="breadcrumb-item active" aria-current="page">Tugas</li>
@endsection

@section('content')
    <div class="app-content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <div class="d-flex justify-content-end">
                                <button type="button" class="btn btn-primary" id="btnAddAssignment" style="display: none;">
                                    <i class="bi bi-plus"></i> Tambah Tugas
                                </button>
                            </div>
                        </div>
                        <div class="card-body">
                            <table id="assignmentsTable" class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Mata Kuliah</th>
                                        <th>Judul</th>
                                        <th>Deadline</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody></tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Buat Tugas (Dosen) -->
    <div class="modal fade" id="assignmentModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Buat Tugas</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form id="assignmentForm">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="assignmentCourse" class="form-label">Mata Kuliah</label>
                            <select class="form-select" id="assignmentCourse" required></select>
                        </div>
                        <div class="mb-3">
                            <label for="assignmentTitle" class="form-label">Judul Tugas</label>
                            <input type="text" class="form-control" id="assignmentTitle" required>
                        </div>
                        <div class="mb-3">
                            <label for="assignmentDescription" class="form-label">Deskripsi</label>
                            <textarea class="form-control" id="assignmentDescription" rows="3" required></textarea>
                        </div>
                        <div class="mb-3">
                            <label for="assignmentDeadline" class="form-label">Deadline</label>
                            <input type="datetime-local" class="form-control" id="assignmentDeadline" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            (function() {
                'use strict';

                let user = null;
                let isDosen = false;
                let handlersInitialized = false;

                window.closeModal = function(modalId) {
                    const modalElement = document.getElementById(modalId);
                    const modalInstance = bootstrap.Modal.getInstance(modalElement);
                    if (modalInstance) {
                        modalInstance.hide();
                    }

                    setTimeout(() => {
                        document.querySelectorAll('.modal-backdrop').forEach(backdrop => backdrop.remove());
                        document.body.classList.remove('modal-open');
                        document.body.style.removeProperty('overflow');
                        document.body.style.removeProperty('padding-right');
                    }, 200);
                };

                document.addEventListener('DOMContentLoaded', () => {
                    const waitForAxios = () => {
                        if (typeof window.axios !== 'undefined') {
                            initAssignmentsPage();
                        } else {
                            setTimeout(waitForAxios, 50);
                        }
                    };
                    waitForAxios();
                });

                function initAssignmentsPage() {
                    user = JSON.parse(localStorage.getItem('user'));

                    if (!user) {
                        Swal.fire({
                            icon: 'warning',
                            title: 'Belum Login',
                            text: 'Silakan login terlebih dahulu'
                        }).then(() => {
                            window.location.href = '/login';
                        });
                        return;
                    }

                    isDosen = user?.roles?.some(role => role.name === 'dosen');

                    loadAssignments();

                    if (isDosen) {
                        const btnAddAssignment = document.getElementById('btnAddAssignment');
                        if (btnAddAssignment) {
                            btnAddAssignment.style.display = 'inline-block';
                        }

                        loadCoursesForAssignment();

                        if (!handlersInitialized) {
                            initEventHandlers();
                            handlersInitialized = true;
                        }
                    }
                }

                async function loadAssignments() {
                    try {
                        const response = await window.axios.get('/assignments');
                        const tbody = document.querySelector('#assignmentsTable tbody');
                        tbody.innerHTML = '';

                        if (response.data.length === 0) {
                            tbody.innerHTML = `
                                <tr>
                                    <td colspan="5" class="text-center text-muted py-4">
                                        <i class="bi bi-inbox" style="font-size: 3rem;"></i>
                                        <p class="mt-2 mb-0">Belum ada data tugas</p>
                                        ${isDosen ? '<small>Klik tombol "Tambah Tugas" untuk menambah data</small>' : ''}
                                    </td>
                                </tr>
                            `;
                            return;
                        }

                        response.data.forEach((assignment, index) => {
                            const deadline = new Date(assignment.deadline).toLocaleString('id-ID');

                            const deleteBtn = isDosen && assignment.course?.lecturer_id === user.id ? `
                                <button class="btn btn-sm btn-danger" onclick="deleteAssignment(${assignment.id})">
                                    <i class="bi bi-trash"></i> Hapus
                                </button>
                            ` : '';

                            tbody.innerHTML += `
                                <tr>
                                    <td>${index + 1}</td>
                                    <td>${assignment.course?.name || '-'}</td>
                                    <td>${assignment.title}</td>
                                    <td>${deadline}</td>
                                    <td>
                                        <a href="/submissions?assignment_id=${assignment.id}" class="btn btn-sm btn-info">
                                            <i class="bi bi-${isDosen ? 'list' : 'eye'}"></i> ${isDosen ? 'Lihat Submissions' : 'Submissions'}
                                        </a>
                                        <a href="/discussions?course_id=${assignment.course_id}" class="btn btn-sm btn-primary">
                                            <i class="bi bi-chat"></i> Diskusi
                                        </a>
                                        ${deleteBtn}
                                    </td>
                                </tr>
                            `;
                        });
                    } catch (error) {
                        const tbody = document.querySelector('#assignmentsTable tbody');
                        tbody.innerHTML = `
                            <tr>
                                <td colspan="5" class="text-center text-danger py-4">
                                    <i class="bi bi-exclamation-triangle" style="font-size: 3rem;"></i>
                                    <p class="mt-2 mb-0">Gagal memuat data tugas</p>
                                    <small>${error.response?.data?.message || error.message}</small>
                                </td>
                            </tr>
                        `;
                    }
                }

                window.deleteAssignment = async function(id) {
                    const result = await Swal.fire({
                        title: 'Hapus Tugas?',
                        text: 'Data yang dihapus tidak dapat dikembalikan',
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#d33',
                        cancelButtonColor: '#3085d6',
                        confirmButtonText: 'Ya, Hapus!',
                        cancelButtonText: 'Batal'
                    });

                    if (result.isConfirmed) {
                        try {
                            await window.axios.delete(`/assignments/${id}`);
                            Swal.fire('Berhasil', 'Tugas berhasil dihapus', 'success');
                            loadAssignments();
                        } catch (error) {
                            Swal.fire('Error', error.response?.data?.message || 'Gagal menghapus tugas', 'error');
                        }
                    }
                }

                function initEventHandlers() {
                    const btnAddAssignment = document.getElementById('btnAddAssignment');
                    if (btnAddAssignment) {
                        btnAddAssignment.onclick = function() {
                            document.getElementById('assignmentForm').reset();
                            new bootstrap.Modal(document.getElementById('assignmentModal')).show();
                        };
                    }

                    const assignmentForm = document.getElementById('assignmentForm');
                    if (assignmentForm) {
                        assignmentForm.onsubmit = async function(e) {
                            e.preventDefault();

                            const formData = {
                                course_id: document.getElementById('assignmentCourse').value,
                                title: document.getElementById('assignmentTitle').value,
                                description: document.getElementById('assignmentDescription').value,
                                deadline: document.getElementById('assignmentDeadline').value
                            };

                            try {
                                await window.axios.post('/assignments', formData);
                                window.closeModal('assignmentModal');
                                Swal.fire('Berhasil', 'Tugas berhasil dibuat', 'success');
                                loadAssignments();
                            } catch (error) {
                                Swal.fire('Error', error.response?.data?.message || 'Gagal membuat tugas',
                                    'error');
                            }
                        };
                    }
                }

                async function loadCoursesForAssignment() {
                    try {
                        const response = await window.axios.get('/courses');
                        const select = document.getElementById('assignmentCourse');
                        select.innerHTML = '<option value="">Pilih Mata Kuliah</option>';
                        response.data.forEach(course => {
                            if (course.lecturer_id === user.id) {
                                select.innerHTML += `<option value="${course.id}">${course.name}</option>`;
                            }
                        });
                    } catch (error) {
                        Swal.fire('Error', 'Gagal memuat mata kuliah', 'error');
                    }
                }
            })();
        </script>
    @endpush
@endsection
