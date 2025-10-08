@extends('layouts.app')

@section('title', 'Mata Kuliah')

@section('breadcrumb')
    <li class="breadcrumb-item active" aria-current="page">Mata Kuliah</li>
@endsection

@section('content')
    <div class="app-content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <div class="d-flex justify-content-end">
                                @role('dosen')
                                    <button type="button" class="btn btn-primary" id="btnAddCourse">
                                        <i class="bi bi-plus"></i> Tambah Mata Kuliah
                                    </button>
                                @endrole
                            </div>
                        </div>
                        <div class="card-body">
                            <table id="coursesTable" class="table table-bordered table-hover">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Nama Mata Kuliah</th>
                                        <th>Deskripsi</th>
                                        <th>Dosen</th>
                                        @role('dosen|mahasiswa')
                                            <th>Aksi</th>
                                        @endrole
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

    <div class="modal fade" id="courseModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="courseModalTitle">Tambah Mata Kuliah</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form id="courseForm">
                    <input type="hidden" id="courseId">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="courseName" class="form-label">Nama Mata Kuliah</label>
                            <input type="text" class="form-control" id="courseName" required>
                        </div>
                        <div class="mb-3">
                            <label for="courseDescription" class="form-label">Deskripsi</label>
                            <textarea class="form-control" id="courseDescription" rows="3"></textarea>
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

                document.addEventListener('DOMContentLoaded', () => {
                    const waitForAxios = () => {
                        if (typeof window.axios !== 'undefined') {
                            initCoursesPage();
                        } else {
                            setTimeout(waitForAxios, 50);
                        }
                    };
                    waitForAxios();
                });

                function initCoursesPage() {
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

                    loadCourses();

                    if (isDosen) {
                        const btnAddCourse = document.getElementById('btnAddCourse');
                        if (btnAddCourse) {
                            btnAddCourse.style.display = 'inline-block';
                        }

                        if (!handlersInitialized) {
                            initEventHandlers();
                            handlersInitialized = true;
                        }
                    }
                }

                function initEventHandlers() {
                    const btnAddCourse = document.getElementById('btnAddCourse');
                    if (btnAddCourse) {
                        btnAddCourse.onclick = function() {
                            document.getElementById('courseModalTitle').textContent = 'Tambah Mata Kuliah';
                            document.getElementById('courseForm').reset();
                            document.getElementById('courseId').value = '';
                            new bootstrap.Modal(document.getElementById('courseModal')).show();
                        };
                    }

                    const courseForm = document.getElementById('courseForm');
                    if (courseForm) {
                        courseForm.onsubmit = async function(e) {
                            e.preventDefault();

                            const courseId = document.getElementById('courseId').value;
                            const formData = {
                                name: document.getElementById('courseName').value,
                                description: document.getElementById('courseDescription').value
                            };

                            try {
                                if (courseId) {
                                    await window.axios.put(`/courses/${courseId}`, formData);
                                } else {
                                    await window.axios.post('/courses', formData);
                                }

                                window.closeModal('courseModal');
                                Swal.fire('Berhasil', 'Data berhasil disimpan', 'success');
                                loadCourses();
                            } catch (error) {
                                Swal.fire('Error', error.response?.data?.message || 'Gagal menyimpan data',
                                    'error');
                            }
                        };
                    }
                }

                async function loadCourses() {
                    try {
                        const response = await window.axios.get('/courses');
                        const tbody = document.querySelector('#coursesTable tbody');
                        tbody.innerHTML = '';

                        response.data.forEach((course, index) => {
                            const row = `
                    <tr>
                        <td>${index + 1}</td>
                        <td>${course.name}</td>
                        <td>${course.description || '-'}</td>
                        <td>${course.lecturer?.name || '-'}</td>
                        <td>
                            ${isDosen && course.lecturer_id === user.id ? `
                                                                                                                                        <button class="btn btn-sm btn-warning" onclick="editCourse(${course.id})">
                                                                                                                                            <i class="bi bi-pencil"></i>
                                                                                                                                        </button>
                                                                                                                                        <button class="btn btn-sm btn-danger" onclick="deleteCourse(${course.id})">
                                                                                                                                            <i class="bi bi-trash"></i>
                                                                                                                                        </button>
                                                                                                                                    ` : `
                                                                                                                                        <button class="btn btn-sm btn-success" onclick="enrollCourse(${course.id})">
                                                                                                                                            <i class="bi bi-check"></i> Daftar
                                                                                                                                        </button>
                                                                                                                                    `}
                        </td>
                    </tr>
                `;
                            tbody.innerHTML += row;
                        });
                    } catch (error) {
                        if (error.response?.status === 401) {
                            Swal.fire({
                                icon: 'warning',
                                title: 'Sesi Berakhir',
                                text: 'Silakan login kembali'
                            }).then(() => {
                                localStorage.removeItem('token');
                                localStorage.removeItem('user');
                                window.location.href = '/login';
                            });
                        } else {
                            Swal.fire('Error', error.response?.data?.message || 'Gagal memuat data', 'error');
                        }
                    }
                }

                async function editCourse(id) {
                    try {
                        const response = await window.axios.get(`/courses`);
                        const course = response.data.find(c => c.id === id);

                        document.getElementById('courseId').value = course.id;
                        document.getElementById('courseName').value = course.name;
                        document.getElementById('courseDescription').value = course.description;
                        document.getElementById('courseModalTitle').textContent = 'Edit Mata Kuliah';

                        new bootstrap.Modal(document.getElementById('courseModal')).show();
                    } catch (error) {
                        Swal.fire('Error', 'Gagal memuat data', 'error');
                    }
                }

                async function deleteCourse(id) {
                    const result = await Swal.fire({
                        title: 'Hapus Mata Kuliah?',
                        text: 'Data tidak dapat dikembalikan!',
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonText: 'Ya, Hapus!',
                        cancelButtonText: 'Batal'
                    });

                    if (result.isConfirmed) {
                        try {
                            await window.axios.delete(`/courses/${id}`);
                            Swal.fire('Berhasil', 'Data berhasil dihapus', 'success');
                            loadCourses();
                        } catch (error) {
                            Swal.fire('Error', error.response?.data?.message || 'Gagal menghapus data', 'error');
                        }
                    }
                }

                async function enrollCourse(id) {
                    const result = await Swal.fire({
                        title: 'Daftar Mata Kuliah?',
                        text: 'Anda akan mendaftar mata kuliah ini',
                        icon: 'question',
                        showCancelButton: true,
                        confirmButtonText: 'Ya, Daftar!',
                        cancelButtonText: 'Batal'
                    });

                    if (result.isConfirmed) {
                        try {
                            await window.axios.post(`/courses/${id}/enroll`);
                            Swal.fire('Berhasil', 'Anda berhasil mendaftar', 'success');
                            loadCourses();
                        } catch (error) {
                            Swal.fire('Error', error.response?.data?.message || 'Gagal mendaftar', 'error');
                        }
                    }
                }

                window.editCourse = editCourse;
                window.deleteCourse = deleteCourse;
                window.enrollCourse = enrollCourse;
            })();
        </script>
    @endpush
@endsection
