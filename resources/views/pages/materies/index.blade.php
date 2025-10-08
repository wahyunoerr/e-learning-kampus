@extends('layouts.app')

@section('title', 'Materi Perkuliahan')

@section('breadcrumb')
    <li class="breadcrumb-item active" aria-current="page">Materi</li>
@endsection

@section('content')
    <div class="app-content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <div class="d-flex justify-content-end">
                                <button type="button" class="btn btn-primary" id="btnAddMaterial" style="display: none;">
                                    <i class="bi bi-plus"></i> Upload Materi
                                </button>
                            </div>
                        </div>
                        <div class="card-body">
                            <table id="materialsTable" class="table table-bordered table-hover">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Mata Kuliah</th>
                                        <th>Judul Materi</th>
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

    <div class="modal fade" id="materialModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Upload Materi</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form id="materialForm" enctype="multipart/form-data">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="materialCourse" class="form-label">Mata Kuliah</label>
                            <select class="form-select" id="materialCourse" required></select>
                        </div>
                        <div class="mb-3">
                            <label for="materialTitle" class="form-label">Judul Materi</label>
                            <input type="text" class="form-control" id="materialTitle" required>
                        </div>
                        <div class="mb-3">
                            <label for="materialFile" class="form-label">File</label>
                            <input type="file" class="form-control" id="materialFile" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Upload</button>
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
                let handlersInitialized = false; // Flag untuk prevent duplicate handlers

                document.addEventListener('DOMContentLoaded', () => {
                    const waitForAxios = () => {
                        if (typeof window.axios !== 'undefined') {
                            initMaterialsPage();
                        } else {
                            setTimeout(waitForAxios, 50);
                        }
                    };
                    waitForAxios();
                });

                function initMaterialsPage() {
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

                    loadMaterials();

                    if (isDosen) {
                        const btnAddMaterial = document.getElementById('btnAddMaterial');
                        if (btnAddMaterial) {
                            btnAddMaterial.style.display = 'inline-block';
                        }

                        loadCourses();

                        if (!handlersInitialized) {
                            initEventHandlers();
                            handlersInitialized = true;
                        }
                    }
                }

                function initEventHandlers() {
                    const btnAddMaterial = document.getElementById('btnAddMaterial');
                    if (btnAddMaterial) {
                        btnAddMaterial.onclick = function() {
                            document.getElementById('materialForm').reset();
                            new bootstrap.Modal(document.getElementById('materialModal')).show();
                        };
                    }

                    const materialForm = document.getElementById('materialForm');
                    if (materialForm) {
                        materialForm.onsubmit = async function(e) {
                            e.preventDefault();

                            const formData = new FormData();
                            formData.append('course_id', document.getElementById(
                                'materialCourse').value);
                            formData.append('title', document.getElementById(
                                'materialTitle').value);
                            formData.append('file', document.getElementById('materialFile')
                                .files[0]);

                            try {
                                await window.axios.post('/materials', formData, {
                                    headers: {
                                        'Content-Type': 'multipart/form-data'
                                    }
                                });

                                window.closeModal('materialModal');
                                Swal.fire('Berhasil', 'Materi berhasil diupload', 'success');
                                loadMaterials();
                            } catch (error) {
                                Swal.fire('Error', error.response?.data?.message ||
                                    'Gagal upload materi', 'error');
                            }
                        };
                    }
                }
                async function loadMaterials() {
                    try {
                        const response = await window.axios.get('/materials');
                        const tbody = document.querySelector('#materialsTable tbody');
                        tbody.innerHTML = '';

                        if (response.data.length === 0) {
                            tbody.innerHTML = `
                                <tr>
                                    <td colspan="4" class="text-center text-muted py-4">
                                        <i class="bi bi-inbox" style="font-size: 3rem;"></i>
                                        <p class="mt-2 mb-0">Belum ada data materi</p>
                                        ${isDosen ? '<small>Klik tombol "Upload Materi" untuk menambah data</small>' : ''}
                                    </td>
                                </tr>
                            `;
                            return;
                        }

                        response.data.forEach((material, index) => {
                            const deleteBtn = isDosen && material.course?.lecturer_id === user.id ? `
                                <button class="btn btn-sm btn-danger" onclick="deleteMaterial(${material.id})">
                                    <i class="bi bi-trash"></i> Hapus
                                </button>
                            ` : '';

                            const row = `
                                <tr>
                                    <td>${index + 1}</td>
                                    <td>${material.course?.name || '-'}</td>
                                    <td>${material.title}</td>
                                    <td>
                                        <button class="btn btn-sm btn-success" onclick="downloadMaterial(${material.id}, '${material.title}')">
                                            <i class="bi bi-download"></i> Download
                                        </button>
                                        ${deleteBtn}
                                    </td>
                                </tr>
                            `;
                            tbody.innerHTML += row;
                        });
                    } catch (error) {
                        const tbody = document.querySelector('#materialsTable tbody');
                        tbody.innerHTML = `
                            <tr>
                                <td colspan="4" class="text-center text-danger py-4">
                                    <i class="bi bi-exclamation-triangle" style="font-size: 3rem;"></i>
                                    <p class="mt-2 mb-0">Gagal memuat data materi</p>
                                    <small>${error.response?.data?.message || error.message}</small>
                                </td>
                            </tr>
                        `;
                    }
                }

                window.downloadMaterial = async function(id, title) {
                    try {
                        const response = await window.axios.get(`/materials/${id}/download`, {
                            responseType: 'blob'
                        });

                        const contentDisposition = response.headers['content-disposition'];
                        let filename = title || 'material';

                        if (contentDisposition) {
                            const filenameMatch = contentDisposition.match(/filename="?(.+)"?/);
                            if (filenameMatch && filenameMatch[1]) {
                                filename = filenameMatch[1];
                            }
                        }

                        const blob = new Blob([response.data]);
                        const url = window.URL.createObjectURL(blob);
                        const link = document.createElement('a');
                        link.href = url;
                        link.download = filename;
                        document.body.appendChild(link);
                        link.click();
                        document.body.removeChild(link);
                        window.URL.revokeObjectURL(url);

                        Swal.fire({
                            icon: 'success',
                            title: 'Berhasil',
                            text: 'File berhasil diunduh',
                            timer: 1500,
                            showConfirmButton: false
                        });
                    } catch (error) {
                        Swal.fire('Error', error.response?.data?.message || 'Gagal mengunduh file', 'error');
                    }
                }

                window.deleteMaterial = async function(id) {
                    const result = await Swal.fire({
                        title: 'Hapus Materi?',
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
                            await window.axios.delete(`/materials/${id}`);
                            Swal.fire('Berhasil', 'Materi berhasil dihapus', 'success');
                            loadMaterials();
                        } catch (error) {
                            Swal.fire('Error', error.response?.data?.message || 'Gagal menghapus materi', 'error');
                        }
                    }
                }

                async function loadCourses() {
                    try {
                        const response = await window.axios.get('/courses');
                        const select = document.getElementById('materialCourse');
                        select.innerHTML = '<option value="">Pilih Mata Kuliah</option>';
                        response.data.forEach(course => {
                            if (course.lecturer_id === user.id) {
                                select.innerHTML +=
                                    `<option value="${course.id}">${course.name}</option>`;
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
