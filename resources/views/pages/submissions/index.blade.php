@extends('layouts.app')

@section('title', 'Pengumpulan Tugas')

@section('breadcrumb')
    <li class="breadcrumb-item active" aria-current="page">Pengumpulan</li>
@endsection

@section('content')
    <div class="app-content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Daftar Tugas</h3>
                        </div>
                        <div class="card-body">
                            <table id="assignmentsTable" class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Mata Kuliah</th>
                                        <th>Judul Tugas</th>
                                        <th>Deadline</th>
                                        <th>Status</th>
                                        <th>Nilai</th>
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

    <!-- Modal Detail Tugas -->
    <div class="modal fade" id="detailModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Detail Tugas</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Judul:</label>
                        <p id="detailTitle"></p>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Deskripsi:</label>
                        <p id="detailDescription"></p>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Deadline:</label>
                        <p id="detailDeadline"></p>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Status Pengumpulan:</label>
                        <p id="detailStatus"></p>
                    </div>
                    <div id="submittedFile" style="display:none;">
                        <hr>
                        <label class="form-label fw-bold">File yang Dikumpulkan:</label>
                        <p><button class="btn btn-sm btn-success" id="downloadBtn" onclick="downloadSubmittedFile()">
                                <i class="bi bi-download"></i> Download File
                            </button></p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Upload (untuk Mahasiswa) -->
    <div class="modal fade" id="uploadModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Upload Jawaban Tugas</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form id="uploadForm">
                        <input type="hidden" id="uploadAssignmentId">
                        <div class="mb-3">
                            <label for="submissionFile" class="form-label">Pilih File (Max 10MB)</label>
                            <input type="file" class="form-control" id="submissionFile" required>
                        </div>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-upload"></i> Upload
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Submissions (untuk Dosen) -->
    <div class="modal fade" id="submissionsModal" tabindex="-1">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Daftar Pengumpulan - <span id="assignmentTitle"></span></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama Mahasiswa</th>
                                <th>Waktu Upload</th>
                                <th>File</th>
                                <th>Nilai</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="submissionsTableBody"></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            if (window.submissionsPageInitialized) {
                return;
            } else {
                window.submissionsPageInitialized = true;

                (function() {
                    'use strict';

                    let user = null;
                    let isDosen = false;
                    let currentAssignmentId = null;
                    let uploadFormHandlerAttached = false;
                    let isInitialized = false;
                    let isLoadingData = false;
                    let loadSingleAssignmentCalled = false;

                    document.addEventListener('DOMContentLoaded', () => {
                        if (isInitialized) {
                            return;
                        }

                        if (typeof window.axios !== 'undefined') {
                            const urlParams = new URLSearchParams(window.location.search);
                            currentAssignmentId = urlParams.get('assignment_id');

                            initSubmissionsPage();
                            isInitialized = true;
                        } else {
                            setTimeout(() => {
                                if (!isInitialized) {
                                    document.dispatchEvent(new Event('DOMContentLoaded'));
                                }
                            }, 50);
                        }
                    });

                    function initSubmissionsPage() {
                        if (isLoadingData) {
                            return;
                        }

                        isLoadingData = true;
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

                        if (currentAssignmentId) {
                            loadSingleAssignment().finally(() => {
                                isLoadingData = false;
                            });
                        } else {
                            loadAssignments().finally(() => {
                                isLoadingData = false;
                            });
                        }

                        initEventHandlers();
                    }

                    window.cleanupModalBackdrop = function() {
                        const backdrops = document.querySelectorAll('.modal-backdrop');
                        backdrops.forEach(backdrop => backdrop.remove());
                        document.body.classList.remove('modal-open');
                        document.body.style.overflow = '';
                        document.body.style.paddingRight = '';
                    };

                    async function loadSingleAssignment() {
                        if (loadSingleAssignmentCalled) {
                            return;
                        }
                        loadSingleAssignmentCalled = true;

                        try {
                            const assignmentResponse = await window.axios.get(
                                `/assignments/${currentAssignmentId}`);
                            const assignment = assignmentResponse.data;

                            const tbody = document.querySelector('#assignmentsTable tbody');
                            tbody.innerHTML = '';

                            const deadline = new Date(assignment.deadline).toLocaleString('id-ID');

                            if (isDosen) {
                                const submissionsResponse = await window.axios.get(
                                    `/submissions/by-assignment-all/${assignment.id}`);
                                const submissions = submissionsResponse.data;

                                const totalSubmissions = submissions.length;
                                const gradedSubmissions = submissions.filter(s => s.score !== null && s.score !==
                                        undefined)
                                    .length;

                                const statusText = totalSubmissions > 0 ?
                                    `${totalSubmissions} Mahasiswa` :
                                    'Belum ada';
                                const scoreText = gradedSubmissions > 0 ?
                                    `${gradedSubmissions} Dinilai` :
                                    '-';

                                const row = tbody.insertRow();
                                row.innerHTML = `
                                <td>1</td>
                                <td>${assignment.course?.name || '-'}</td>
                                <td>${assignment.title}</td>
                                <td>${deadline}</td>
                                <td>
                                    <span class="badge ${totalSubmissions > 0 ? 'bg-primary' : 'bg-secondary'}">
                                        ${statusText}
                                    </span>
                                </td>
                                <td>
                                    <span class="badge ${gradedSubmissions > 0 ? 'bg-success' : 'bg-warning'}">
                                        ${scoreText}
                                    </span>
                                </td>
                            `;

                                const actionCell = row.insertCell();
                                const btn = document.createElement('button');
                                btn.className = 'btn btn-sm btn-info';
                                btn.setAttribute('data-aid', assignment.id);
                                btn.setAttribute('data-atitle', assignment.title);
                                btn.onclick = function() {
                                    window.viewSubmissionsList(this.dataset.aid, this.dataset.atitle);
                                };
                                btn.innerHTML = '<i class="bi bi-list-task"></i> Kelola Submissions';
                                actionCell.appendChild(btn);
                            } else {
                                const submissionResponse = await window.axios.get(
                                    `/submissions/by-assignment/${assignment.id}`);
                                const submission = submissionResponse.data;

                                let status = '';
                                let score = '';

                                if (submission && Object.keys(submission).length > 0) {
                                    status = '<span class="badge bg-success">Sudah Dikumpulkan</span>';
                                    score = submission.score || '-';
                                } else {
                                    status = '<span class="badge bg-warning">Belum Dikumpulkan</span>';
                                    score = '-';
                                }

                                const actionCell = document.createElement('td');

                                const detailBtn = document.createElement('button');
                                detailBtn.className = 'btn btn-sm btn-primary me-1';
                                detailBtn.onclick = function() {
                                    window.viewDetail(assignment.id);
                                };
                                detailBtn.innerHTML = '<i class="bi bi-eye"></i> Detail';
                                actionCell.appendChild(detailBtn);

                                if (!submission || Object.keys(submission).length === 0) {
                                    const uploadBtn = document.createElement('button');
                                    uploadBtn.className = 'btn btn-sm btn-success';
                                    uploadBtn.onclick = function() {
                                        window.showUploadForm(assignment.id);
                                    };
                                    uploadBtn.innerHTML = '<i class="bi bi-upload"></i> Upload';
                                    actionCell.appendChild(uploadBtn);
                                }

                                tbody.innerHTML = `
                                <tr>
                                    <td>1</td>
                                    <td>${assignment.course?.name || '-'}</td>
                                    <td>${assignment.title}</td>
                                    <td>${deadline}</td>
                                    <td>${status}</td>
                                    <td>${score}</td>
                                </tr>
                            `;
                                tbody.querySelector('tr').appendChild(actionCell);
                            }

                        } catch (error) {
                            Swal.fire('Error', 'Gagal memuat data tugas', 'error');
                        }
                    }

                    async function loadAssignments() {
                        try {
                            const response = await window.axios.get('/assignments');
                            const tbody = document.querySelector('#assignmentsTable tbody');
                            tbody.innerHTML = '';

                            if (response.data.length === 0) {
                                tbody.innerHTML =
                                    '<tr><td colspan="7" class="text-center">Tidak ada data</td></tr>';
                                return;
                            }

                            for (let i = 0; i < response.data.length; i++) {
                                const assignment = response.data[i];
                                const deadline = new Date(assignment.deadline).toLocaleString('id-ID');

                                const row = tbody.insertRow();

                                if (isDosen) {
                                    const submissionsResponse = await window.axios.get(
                                        `/submissions/by-assignment-all/${assignment.id}`);
                                    const submissions = submissionsResponse.data;

                                    const totalSubmissions = submissions.length;
                                    const gradedSubmissions = submissions.filter(s => s.score !== null && s.score !==
                                        undefined).length;

                                    const statusText = totalSubmissions > 0 ?
                                        `${totalSubmissions} Mahasiswa` :
                                        'Belum ada';
                                    const scoreText = gradedSubmissions > 0 ?
                                        `${gradedSubmissions} Dinilai` :
                                        '-';

                                    row.innerHTML = `
                                    <td>${i + 1}</td>
                                    <td>${assignment.course?.name || '-'}</td>
                                    <td>${assignment.title}</td>
                                    <td>${deadline}</td>
                                    <td>
                                        <span class="badge ${totalSubmissions > 0 ? 'bg-primary' : 'bg-secondary'}">
                                            ${statusText}
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge ${gradedSubmissions > 0 ? 'bg-success' : 'bg-warning'}">
                                            ${scoreText}
                                        </span>
                                    </td>
                                `;

                                    const actionCell = row.insertCell();
                                    const btn = document.createElement('button');
                                    btn.className = 'btn btn-sm btn-info';
                                    btn.setAttribute('data-aid', assignment.id);
                                    btn.setAttribute('data-atitle', assignment.title);
                                    btn.onclick = function() {
                                        window.viewSubmissionsList(this.dataset.aid, this.dataset.atitle);
                                    };
                                    btn.innerHTML = '<i class="bi bi-list-task"></i> Kelola Submissions';
                                    actionCell.appendChild(btn);
                                } else {
                                    const submissionResponse = await window.axios.get(
                                        `/submissions/by-assignment/${assignment.id}`);
                                    const submission = submissionResponse.data;

                                    let status = '';
                                    let score = '';

                                    if (submission && Object.keys(submission).length > 0) {
                                        status = '<span class="badge bg-success">Sudah Dikumpulkan</span>';
                                        score = submission.score || '-';
                                    } else {
                                        status = '<span class="badge bg-warning">Belum Dikumpulkan</span>';
                                        score = '-';
                                    }

                                    row.innerHTML = `
                                    <td>${i + 1}</td>
                                    <td>${assignment.course?.name || '-'}</td>
                                    <td>${assignment.title}</td>
                                    <td>${deadline}</td>
                                    <td>${status}</td>
                                    <td>${score}</td>
                                `;

                                    const actionCell = row.insertCell();

                                    const detailBtn = document.createElement('button');
                                    detailBtn.className = 'btn btn-sm btn-primary me-1';
                                    detailBtn.onclick = function() {
                                        window.viewDetail(assignment.id);
                                    };
                                    detailBtn.innerHTML = '<i class="bi bi-eye"></i> Detail';
                                    actionCell.appendChild(detailBtn);

                                    if (!submission || Object.keys(submission).length === 0) {
                                        const uploadBtn = document.createElement('button');
                                        uploadBtn.className = 'btn btn-sm btn-success';
                                        uploadBtn.onclick = function() {
                                            window.showUploadForm(assignment.id);
                                        };
                                        uploadBtn.innerHTML = '<i class="bi bi-upload"></i> Upload';
                                        actionCell.appendChild(uploadBtn);
                                    }
                                }
                            }
                        } catch (error) {
                            Swal.fire('Error', 'Gagal memuat data tugas', 'error');
                        }
                    }

                    window.viewDetail = async function(assignmentId) {
                        try {
                            const assignmentResponse = await window.axios.get(
                                `/assignments/${assignmentId}`);
                            const assignment = assignmentResponse.data;

                            document.getElementById('detailTitle').textContent = assignment
                                .title;
                            document.getElementById('detailDescription').textContent =
                                assignment.description;
                            document.getElementById('detailDeadline').textContent = new Date(
                                    assignment.deadline)
                                .toLocaleString('id-ID');

                            const submissionResponse = await window.axios.get(
                                `/submissions/by-assignment/${assignmentId}`);
                            const submission = submissionResponse.data;

                            if (submission && Object.keys(submission).length > 0) {
                                document.getElementById('detailStatus').innerHTML =
                                    '<span class="badge bg-success">Sudah Dikumpulkan</span>';
                                document.getElementById('submittedFile').style.display = 'block';
                                document.getElementById('downloadBtn').setAttribute(
                                    'data-submission-id', submission.id);
                            } else {
                                document.getElementById('detailStatus').innerHTML =
                                    '<span class="badge bg-warning">Belum Dikumpulkan</span>';
                                document.getElementById('submittedFile').style.display = 'none';
                            }

                            const modalElement = document.getElementById('detailModal');
                            let modalInstance = bootstrap.Modal.getInstance(modalElement);
                            if (!modalInstance) {
                                modalInstance = new bootstrap.Modal(modalElement);
                            }
                            modalInstance.show();
                        } catch (error) {
                            Swal.fire('Error', 'Gagal memuat detail tugas', 'error');
                        }
                    };

                    window.showUploadForm = function(assignmentId) {
                        document.getElementById('uploadAssignmentId').value = assignmentId;

                        const modalElement = document.getElementById('uploadModal');
                        let modalInstance = bootstrap.Modal.getInstance(modalElement);
                        if (!modalInstance) {
                            modalInstance = new bootstrap.Modal(modalElement);
                        }
                        modalInstance.show();
                    };

                    window.viewSubmissionsList = async function(assignmentId, title) {
                        try {
                            document.getElementById('assignmentTitle').textContent = title;

                            const response = await window.axios.get(
                                `/submissions/by-assignment-all/${assignmentId}`);
                            const tbody = document.getElementById('submissionsTableBody');
                            tbody.innerHTML = '';

                            if (response.data.length === 0) {
                                tbody.innerHTML =
                                    '<tr><td colspan="6" class="text-center">Belum ada yang mengumpulkan</td></tr>';
                            } else {
                                response.data.forEach((submission, index) => {
                                    const uploadTime = new Date(submission.created_at).toLocaleString(
                                        'id-ID');
                                    const studentName = submission.student?.name || 'submission';

                                    const row = tbody.insertRow();
                                    row.innerHTML = `
                                            <td>${index + 1}</td>
                                            <td>${submission.student?.name || '-'}</td>
                                            <td>${uploadTime}</td>
                                        `;

                                    const downloadCell = row.insertCell();
                                    const downloadBtn = document.createElement('button');
                                    downloadBtn.className = 'btn btn-sm btn-success';
                                    downloadBtn.setAttribute('data-sid', submission.id);
                                    downloadBtn.setAttribute('data-sname', studentName);
                                    downloadBtn.onclick = function() {
                                        downloadSubmission(this.dataset.sid, this.dataset.sname);
                                    };
                                    downloadBtn.innerHTML = '<i class="bi bi-download"></i> Download';
                                    downloadCell.appendChild(downloadBtn);

                                    const scoreCell = row.insertCell();
                                    const scoreWrapper = document.createElement('div');
                                    scoreWrapper.className = 'd-flex align-items-center gap-2';

                                    const scoreInput = document.createElement('input');
                                    scoreInput.type = 'number';
                                    scoreInput.className = 'form-control form-control-sm';
                                    scoreInput.id = 'score_' + submission.id;
                                    scoreInput.value = submission.score || '';
                                    scoreInput.min = '0';
                                    scoreInput.max = '100';
                                    scoreInput.placeholder = '0-100';
                                    scoreInput.style.width = '80px';

                                    scoreWrapper.appendChild(scoreInput);

                                    if (submission.score) {
                                        const badge = document.createElement('span');
                                        badge.className = 'badge bg-success';
                                        badge.textContent = '✓';
                                        scoreWrapper.appendChild(badge);
                                    }

                                    scoreCell.appendChild(scoreWrapper);

                                    const gradeCell = row.insertCell();
                                    const gradeBtn = document.createElement('button');
                                    gradeBtn.className = submission.score ? 'btn btn-sm btn-warning' :
                                        'btn btn-sm btn-primary';
                                    gradeBtn.id = 'btn_' + submission.id;
                                    gradeBtn.onclick = function() {
                                        window.gradeSubmission(submission.id);
                                    };
                                    gradeBtn.innerHTML = submission.score ?
                                        '<i class="bi bi-pencil"></i> Update' :
                                        '<i class="bi bi-check"></i> Beri Nilai';
                                    gradeCell.appendChild(gradeBtn);
                                });
                            }

                            const modalElement = document.getElementById('submissionsModal');
                            let modalInstance = bootstrap.Modal.getInstance(modalElement);
                            if (!modalInstance) {
                                modalInstance = new bootstrap.Modal(modalElement);
                            }
                            modalInstance.show();
                        } catch (error) {
                            Swal.fire('Error', 'Gagal memuat data pengumpulan', 'error');
                        }
                    };

                    window.gradeSubmission = async function(submissionId) {
                        const scoreInput = document.getElementById(`score_${submissionId}`);
                        const gradeBtn = document.getElementById(`btn_${submissionId}`);
                        const score = scoreInput.value;

                        if (!score || score === '') {
                            Swal.fire({
                                icon: 'warning',
                                title: 'Nilai Kosong',
                                text: 'Silakan masukkan nilai terlebih dahulu'
                            });
                            scoreInput.focus();
                            return;
                        }

                        if (score < 0 || score > 100) {
                            Swal.fire({
                                icon: 'error',
                                title: 'Nilai Tidak Valid',
                                text: 'Nilai harus antara 0-100'
                            });
                            scoreInput.focus();
                            return;
                        }

                        const originalText = gradeBtn.innerHTML;
                        gradeBtn.disabled = true;
                        gradeBtn.innerHTML = '<i class="bi bi-hourglass-split"></i> Menyimpan...';

                        try {
                            await window.axios.post(`/submissions/${submissionId}/grade`, {
                                score: parseInt(score)
                            });

                            gradeBtn.className = 'btn btn-sm btn-success';
                            gradeBtn.innerHTML = '<i class="bi bi-check-circle"></i> Tersimpan';

                            const scoreWrapper = scoreInput.parentElement;
                            let badge = scoreWrapper.querySelector('.badge');
                            if (!badge) {
                                badge = document.createElement('span');
                                badge.className = 'badge bg-success';
                                badge.textContent = '✓';
                                scoreWrapper.appendChild(badge);
                            }

                            setTimeout(() => {
                                gradeBtn.className = 'btn btn-sm btn-warning';
                                gradeBtn.innerHTML = '<i class="bi bi-pencil"></i> Update';
                                gradeBtn.disabled = false;
                            }, 1500);

                            Swal.fire({
                                icon: 'success',
                                title: 'Berhasil',
                                text: 'Nilai berhasil diberikan',
                                timer: 1500,
                                showConfirmButton: false
                            });
                        } catch (error) {
                            gradeBtn.innerHTML = originalText;
                            gradeBtn.disabled = false;

                            Swal.fire({
                                icon: 'error',
                                title: 'Gagal',
                                text: error.response?.data?.message || 'Gagal memberi nilai'
                            });
                        }
                    };

                    window.downloadSubmittedFile = async function() {
                        const submissionId = document.getElementById('downloadBtn')
                            .getAttribute('data-submission-id');
                        if (!submissionId) {
                            Swal.fire('Error', 'Submission ID tidak ditemukan', 'error');
                            return;
                        }
                        await downloadSubmission(submissionId, 'submission');
                    };

                    window.downloadSubmission = async function(id, studentName) {
                        try {
                            const response = await window.axios.get(
                                `/submissions/${id}/download`, {
                                    responseType: 'blob'
                                });

                            const contentDisposition = response.headers['content-disposition'];
                            let filename = `${studentName}_submission` || 'submission';

                            if (contentDisposition) {
                                const filenameMatch = contentDisposition.match(
                                    /filename="?(.+)"?/);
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
                            Swal.fire('Error', error.response?.data?.message ||
                                'Gagal mengunduh file', 'error');
                        }
                    };

                    window.closeModal = function(modalId) {
                        const modalElement = document.getElementById(modalId);
                        if (modalElement) {
                            const modalInstance = bootstrap.Modal.getInstance(modalElement);
                            if (modalInstance) {
                                modalInstance.hide();
                            }

                            const backdrop = document.querySelector('.modal-backdrop');
                            if (backdrop) {
                                backdrop.remove();
                            }

                            document.body.classList.remove('modal-open');
                            document.body.style.overflow = '';
                            document.body.style.paddingRight = '';
                        }
                    };

                    function initEventHandlers() {
                        const detailModal = document.getElementById('detailModal');
                        const submissionsModal = document.getElementById('submissionsModal');
                        const uploadModal = document.getElementById('uploadModal');

                        if (detailModal) {
                            detailModal.addEventListener('hidden.bs.modal', function() {
                                window.cleanupModalBackdrop();
                            });
                        }

                        if (submissionsModal) {
                            submissionsModal.addEventListener('hidden.bs.modal', function() {
                                window.cleanupModalBackdrop();
                            });
                        }

                        if (uploadModal) {
                            uploadModal.addEventListener('hidden.bs.modal', function() {
                                window.cleanupModalBackdrop();
                            });
                        }

                        if (!uploadFormHandlerAttached) {
                            const uploadForm = document.getElementById('uploadForm');

                            const handleSubmit = async function(e) {
                                e.preventDefault();

                                const submitButton = uploadForm.querySelector('button[type="submit"]');
                                if (submitButton.disabled) {
                                    return;
                                }
                                submitButton.disabled = true;
                                submitButton.innerHTML = '<i class="bi bi-hourglass-split"></i> Uploading...';

                                const formData = new FormData();
                                formData.append('assignment_id', document.getElementById(
                                    'uploadAssignmentId').value);
                                formData.append('file', document.getElementById(
                                    'submissionFile').files[0]);

                                try {
                                    await window.axios.post('/submissions', formData, {
                                        headers: {
                                            'Content-Type': 'multipart/form-data'
                                        }
                                    });

                                    window.closeModal('uploadModal');
                                    Swal.fire('Berhasil', 'Jawaban berhasil diupload',
                                        'success');

                                    document.getElementById('uploadForm').reset();

                                    if (currentAssignmentId) {
                                        loadSingleAssignment();
                                    } else {
                                        loadAssignments();
                                    }
                                } catch (error) {
                                    Swal.fire('Error', error.response?.data?.message ||
                                        'Gagal upload jawaban',
                                        'error');
                                } finally {
                                    submitButton.disabled = false;
                                    submitButton.innerHTML = '<i class="bi bi-upload"></i> Upload';
                                }
                            };

                            uploadForm.addEventListener('submit', handleSubmit);
                            uploadFormHandlerAttached = true;
                        }
                    }
                })();

            } // End of guard
        </script>
    @endpush
@endsection
