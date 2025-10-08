@extends('layouts.app')

@section('title', 'Forum Diskusi')

@section('breadcrumb')
    <li class="breadcrumb-item active" aria-current="page">Diskusi</li>
@endsection

@section('content')
    <div class="app-content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <div class="d-flex justify-content-between align-items-center">
                                <h5 class="card-title mb-0">
                                    <span id="courseTitle">Forum Diskusi</span>
                                </h5>
                                <button type="button" class="btn btn-primary" id="btnAddDiscussion" style="display: none;">
                                    <i class="bi bi-plus"></i> Buat Diskusi
                                </button>
                            </div>
                        </div>
                        <div class="card-body">
                            <div id="discussionsContainer"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Buat Diskusi -->
    <div class="modal fade" id="discussionModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Buat Diskusi</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form id="discussionForm">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="discussionCourse" class="form-label">Mata Kuliah</label>
                            <select class="form-select" id="discussionCourse" required></select>
                        </div>
                        <div class="mb-3">
                            <label for="discussionContent" class="form-label">Isi Diskusi</label>
                            <textarea class="form-control" id="discussionContent" rows="4" required></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Kirim</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal Detail Diskusi -->
    <div class="modal fade" id="detailDiscussionModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Detail Diskusi</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <strong>Mata Kuliah:</strong> <span id="detailCourseName"></span>
                    </div>
                    <div class="mb-3">
                        <strong>Oleh:</strong> <span id="detailUserName"></span>
                    </div>
                    <div class="mb-3">
                        <strong>Waktu:</strong> <span id="detailTime"></span>
                    </div>
                    <div class="mb-3">
                        <strong>Isi:</strong>
                        <p id="detailContent" class="mt-2"></p>
                    </div>
                    <hr>
                    <h6>Balasan (<span id="replyCount">0</span>)</h6>
                    <div id="repliesContainer" class="mb-3"></div>

                    <form id="replyForm">
                        <input type="hidden" id="discussionId">
                        <div class="mb-3">
                            <label for="replyContent" class="form-label">Balas Diskusi</label>
                            <textarea class="form-control" id="replyContent" rows="3" required></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary btn-sm">Kirim Balasan</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            (function() {
                'use strict';

                let isDosen = false;
                let user = null;
                let currentCourseId = null;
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

                            const urlParams = new URLSearchParams(window.location.search);
                            currentCourseId = urlParams.get('course_id');

                            loadDiscussions();
                            loadCourseName();

                            if (!handlersInitialized) {
                                initDiscussionHandlers();
                                handlersInitialized = true;
                            }
                        } else {
                            setTimeout(waitForAxios, 50);
                        }
                    };
                    waitForAxios();
                });

                async function loadCourseName() {
                    if (!currentCourseId) {
                        document.getElementById('courseTitle').textContent = 'Forum Diskusi - Semua Mata Kuliah';
                        return;
                    }

                    try {
                        const response = await window.axios.get(`/courses/${currentCourseId}`);
                        document.getElementById('courseTitle').textContent = `Forum Diskusi - ${response.data.name}`;
                    } catch (error) {
                        document.getElementById('courseTitle').textContent = 'Forum Diskusi';
                    }
                }

                async function loadDiscussions() {
                    try {
                        let url = '/discussions';
                        if (currentCourseId) {
                            url += `?course_id=${currentCourseId}`;
                        }

                        const response = await window.axios.get(url);
                        const container = document.getElementById('discussionsContainer');
                        container.innerHTML = '';

                        if (response.data.length === 0) {
                            container.innerHTML = '<p class="text-center text-muted">Belum ada diskusi</p>';
                            return;
                        }

                        response.data.forEach(discussion => {
                            const createdAt = new Date(discussion.created_at).toLocaleString('id-ID');
                            const replyCount = discussion.replies_count || 0;

                            container.innerHTML += `
                                <div class="card mb-3">
                                    <div class="card-body">
                                        <div class="d-flex justify-content-between align-items-start">
                                            <div class="flex-grow-1">
                                                <h6 class="mb-1">${discussion.course?.name || '-'}</h6>
                                                <p class="mb-2 text-muted small">
                                                    oleh ${discussion.user?.name || '-'} • ${createdAt}
                                                </p>
                                                <p class="mb-2">${discussion.content}</p>
                                                <button class="btn btn-sm btn-outline-primary" onclick="window.viewDiscussion(${discussion.id})">
                                                    <i class="bi bi-chat"></i> Lihat Detail (${replyCount} balasan)
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            `;
                        });
                    } catch (error) {
                        Swal.fire('Error', 'Gagal memuat diskusi', 'error');
                    }
                }

                window.viewDiscussion = async function(discussionId) {
                    try {
                        const response = await window.axios.get(`/discussions/${discussionId}`);
                        const discussion = response.data;

                        document.getElementById('detailCourseName').textContent = discussion.course?.name || '-';
                        document.getElementById('detailUserName').textContent = discussion.user?.name || '-';
                        document.getElementById('detailTime').textContent = new Date(discussion.created_at)
                            .toLocaleString('id-ID');
                        document.getElementById('detailContent').textContent = discussion.content;
                        document.getElementById('discussionId').value = discussionId;

                        const repliesContainer = document.getElementById('repliesContainer');
                        repliesContainer.innerHTML = '';

                        if (discussion.replies && discussion.replies.length > 0) {
                            document.getElementById('replyCount').textContent = discussion.replies.length;

                            discussion.replies.forEach(reply => {
                                const replyTime = new Date(reply.created_at).toLocaleString('id-ID');
                                repliesContainer.innerHTML += `
                                    <div class="border-start border-3 border-primary ps-3 mb-3">
                                        <p class="mb-1 small text-muted">
                                            <strong>${reply.user?.name || '-'}</strong> • ${replyTime}
                                        </p>
                                        <p class="mb-0">${reply.content}</p>
                                    </div>
                                `;
                            });
                        } else {
                            document.getElementById('replyCount').textContent = '0';
                            repliesContainer.innerHTML = '<p class="text-muted small">Belum ada balasan</p>';
                        }

                        new bootstrap.Modal(document.getElementById('detailDiscussionModal')).show();
                    } catch (error) {
                        Swal.fire('Error', 'Gagal memuat detail diskusi', 'error');
                    }
                };

                async function loadCoursesForDiscussion() {
                    try {
                        const response = await window.axios.get('/courses');
                        const select = document.getElementById('discussionCourse');
                        select.innerHTML = '<option value="">Pilih Mata Kuliah</option>';
                        response.data.forEach(course => {
                            const selected = currentCourseId && course.id == currentCourseId ? 'selected' : '';
                            select.innerHTML +=
                                `<option value="${course.id}" ${selected}>${course.name}</option>`;
                        });

                        if (currentCourseId) {
                            select.disabled = true;
                        }
                    } catch (error) {
                        Swal.fire('Error', 'Gagal memuat mata kuliah', 'error');
                    }
                }

                function initDiscussionHandlers() {
                    const btnAddDiscussion = document.getElementById('btnAddDiscussion');

                    if (isDosen && btnAddDiscussion) {
                        btnAddDiscussion.style.display = 'inline-block';

                        btnAddDiscussion.onclick = async function() {
                            document.getElementById('discussionForm').reset();
                            await loadCoursesForDiscussion();
                            new bootstrap.Modal(document.getElementById('discussionModal')).show();
                        };

                        const discussionForm = document.getElementById('discussionForm');
                        if (discussionForm) {
                            discussionForm.onsubmit = async function(e) {
                                e.preventDefault();

                                const formData = {
                                    course_id: document.getElementById('discussionCourse').value,
                                    content: document.getElementById('discussionContent').value
                                };

                                try {
                                    await window.axios.post('/discussions', formData);
                                    window.closeModal('discussionModal');
                                    Swal.fire('Berhasil', 'Diskusi berhasil dibuat', 'success');
                                    loadDiscussions();
                                } catch (error) {
                                    Swal.fire('Error', error.response?.data?.message || 'Gagal membuat diskusi',
                                        'error');
                                }
                            };
                        }
                    } else if (btnAddDiscussion) {
                        btnAddDiscussion.style.display = 'none';
                    }

                    const replyForm = document.getElementById('replyForm');
                    if (replyForm) {
                        replyForm.onsubmit = async function(e) {
                            e.preventDefault();

                            const discussionId = document.getElementById('discussionId').value;
                            const formData = {
                                content: document.getElementById('replyContent').value
                            };

                            try {
                                await window.axios.post(`/discussions/${discussionId}/replies`, formData);

                                const modalElement = document.getElementById('detailDiscussionModal');
                                const modalInstance = bootstrap.Modal.getInstance(modalElement);
                                if (modalInstance) {
                                    modalInstance.hide();
                                }

                                document.querySelectorAll('.modal-backdrop').forEach(backdrop => backdrop.remove());
                                document.body.classList.remove('modal-open');
                                document.body.style.removeProperty('overflow');
                                document.body.style.removeProperty('padding-right');

                                Swal.fire('Berhasil', 'Balasan berhasil dikirim', 'success');
                                document.getElementById('replyContent').value = '';

                                loadDiscussions();
                                setTimeout(() => {
                                    viewDiscussion(discussionId);
                                }, 300);
                            } catch (error) {
                                Swal.fire('Error', error.response?.data?.message || 'Gagal mengirim balasan',
                                    'error');
                            }
                        };
                    }
                }
            })();
        </script>
    @endpush
@endsection
