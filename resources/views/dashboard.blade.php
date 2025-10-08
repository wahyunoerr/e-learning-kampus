@extends('layouts.app')

@section('title', 'Dashboard')

@section('breadcrumb')
    <li class="breadcrumb-item active" aria-current="page">Dashboard</li>
@endsection

@section('content')
    <div class="app-content">
        <div class="container-fluid">
            @if (auth()->check() && auth()->user()->hasRole('dosen'))
                <div class="row">
                    <div class="col-lg-3 col-6">
                        <div class="small-box text-bg-primary">
                            <div class="inner">
                                <h3>{{ $stats['total_courses'] }}</h3>
                                <p>Mata Kuliah</p>
                            </div>
                            <svg class="small-box-icon" fill="currentColor" viewBox="0 0 24 24"
                                xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                <path
                                    d="M11.7 2.805a.75.75 0 01.6 0A60.65 60.65 0 0122.83 8.72a.75.75 0 01-.231 1.337 49.949 49.949 0 00-9.902 3.912l-.003.002-.34.18a.75.75 0 01-.707 0A50.009 50.009 0 007.5 12.174v-.224c0-.131.067-.248.172-.311a54.614 54.614 0 014.653-2.52.75.75 0 00-.65-1.352 56.129 56.129 0 00-4.78 2.589 1.858 1.858 0 00-.859 1.228 49.803 49.803 0 00-4.634-1.527.75.75 0 01-.231-1.337A60.653 60.653 0 0111.7 2.805z">
                                </path>
                                <path
                                    d="M13.06 15.473a48.45 48.45 0 017.666-3.282c.134 1.414.22 2.843.255 4.285a.75.75 0 01-.46.71 47.878 47.878 0 00-8.105 4.342.75.75 0 01-.832 0 47.877 47.877 0 00-8.104-4.342.75.75 0 01-.461-.71c.035-1.442.121-2.87.255-4.286A48.4 48.4 0 016 15.473v.001c-.001.246-.154.986-.832 1.664-.142.142-.333.277-.613.385-1.256.483-2.913.276-3.242-.97a1.916 1.916 0 01.055-1.237c.271-.548.677-.967 1.259-1.259a47.724 47.724 0 015.069-2.247c-.047.276-.088.55-.128.823a48.378 48.378 0 01-1.41 6.067 1.499 1.499 0 00.82 1.783l.003.001a49.43 49.43 0 008.29 4.438.75.75 0 00.673 0 49.43 49.43 0 008.289-4.438l.003-.001a1.499 1.499 0 00.82-1.783 48.378 48.378 0 01-1.41-6.067c-.04-.273-.081-.547-.128-.823a47.724 47.724 0 015.069 2.247c.582.292.988.711 1.259 1.259a1.916 1.916 0 01.055 1.237c-.329 1.246-1.986 1.453-3.242.97-.28-.108-.471-.243-.613-.385-.678-.678-.83-1.418-.832-1.664v-.001z">
                                </path>
                            </svg>
                            <a href="{{ route('courses.index') }}"
                                class="small-box-footer link-light link-underline-opacity-0 link-underline-opacity-50-hover">
                                Lihat Detail <i class="bi bi-link-45deg"></i>
                            </a>
                        </div>
                    </div>

                    <!-- Card 2: Total Mahasiswa -->
                    <div class="col-lg-3 col-6">
                        <div class="small-box text-bg-success">
                            <div class="inner">
                                <h3>{{ $stats['total_students'] }}</h3>
                                <p>Total Mahasiswa</p>
                            </div>
                            <svg class="small-box-icon" fill="currentColor" viewBox="0 0 24 24"
                                xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                <path
                                    d="M4.5 6.375a4.125 4.125 0 118.25 0 4.125 4.125 0 01-8.25 0zM14.25 8.625a3.375 3.375 0 116.75 0 3.375 3.375 0 01-6.75 0zM1.5 19.125a7.125 7.125 0 0114.25 0v.003l-.001.119a.75.75 0 01-.363.63 13.067 13.067 0 01-6.761 1.873c-2.472 0-4.786-.684-6.76-1.873a.75.75 0 01-.364-.63l-.001-.122zM17.25 19.128l-.001.144a2.25 2.25 0 01-.233.96 10.088 10.088 0 005.06-1.01.75.75 0 00.42-.643 4.875 4.875 0 00-6.957-4.611 8.586 8.586 0 011.71 5.157v.003z">
                                </path>
                            </svg>
                            <a href="{{ route('courses.index') }}"
                                class="small-box-footer link-light link-underline-opacity-0 link-underline-opacity-50-hover">
                                Lihat Detail <i class="bi bi-link-45deg"></i>
                            </a>
                        </div>
                    </div>

                    <!-- Card 3: Total Tugas -->
                    <div class="col-lg-3 col-6">
                        <div class="small-box text-bg-warning">
                            <div class="inner">
                                <h3>{{ $stats['total_assignments'] }}</h3>
                                <p>Total Tugas</p>
                            </div>
                            <svg class="small-box-icon" fill="currentColor" viewBox="0 0 24 24"
                                xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                <path fill-rule="evenodd"
                                    d="M5.625 1.5H9a3.75 3.75 0 013.75 3.75v1.875c0 1.036.84 1.875 1.875 1.875H16.5a3.75 3.75 0 013.75 3.75v7.875c0 1.035-.84 1.875-1.875 1.875H5.625a1.875 1.875 0 01-1.875-1.875V3.375c0-1.036.84-1.875 1.875-1.875zm6.905 9.97a.75.75 0 00-1.06 0l-3 3a.75.75 0 101.06 1.06l1.72-1.72V18a.75.75 0 001.5 0v-4.19l1.72 1.72a.75.75 0 101.06-1.06l-3-3z"
                                    clip-rule="evenodd"></path>
                                <path
                                    d="M14.25 5.25a5.23 5.23 0 00-1.279-3.434 9.768 9.768 0 016.963 6.963A5.23 5.23 0 0016.5 7.5h-1.875a.375.375 0 01-.375-.375V5.25z">
                                </path>
                            </svg>
                            <a href="{{ route('assignments.index') }}"
                                class="small-box-footer link-dark link-underline-opacity-0 link-underline-opacity-50-hover">
                                Lihat Detail <i class="bi bi-link-45deg"></i>
                            </a>
                        </div>
                    </div>

                    <!-- Card 4: Total Pengumpulan -->
                    <div class="col-lg-3 col-6">
                        <div class="small-box text-bg-danger">
                            <div class="inner">
                                <h3>{{ $stats['total_submissions'] }}</h3>
                                <p>Pengumpulan Tugas</p>
                            </div>
                            <svg class="small-box-icon" fill="currentColor" viewBox="0 0 24 24"
                                xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                <path fill-rule="evenodd"
                                    d="M7.502 6h7.128A3.375 3.375 0 0118 9.375v9.375a3 3 0 003-3V6.108c0-1.505-1.125-2.811-2.664-2.94a48.972 48.972 0 00-.673-.05A3 3 0 0015 1.5h-1.5a3 3 0 00-2.663 1.618c-.225.015-.45.032-.673.05C8.662 3.295 7.554 4.542 7.502 6zM13.5 3A1.5 1.5 0 0012 4.5h4.5A1.5 1.5 0 0015 3h-1.5z"
                                    clip-rule="evenodd"></path>
                                <path fill-rule="evenodd"
                                    d="M3 9.375C3 8.339 3.84 7.5 4.875 7.5h9.75c1.036 0 1.875.84 1.875 1.875v11.25c0 1.035-.84 1.875-1.875 1.875h-9.75A1.875 1.875 0 013 20.625V9.375zm9.586 4.594a.75.75 0 00-1.172-.938l-2.476 3.096-.908-.907a.75.75 0 00-1.06 1.06l1.5 1.5a.75.75 0 001.116-.062l3-3.75z"
                                    clip-rule="evenodd"></path>
                            </svg>
                            <a href="{{ route('assignments.index') }}"
                                class="small-box-footer link-light link-underline-opacity-0 link-underline-opacity-50-hover">
                                Lihat Detail <i class="bi bi-link-45deg"></i>
                            </a>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-lg-6">
                        <div class="card mb-4">
                            <div class="card-header">
                                <h3 class="card-title">
                                    <i class="bi bi-people-fill"></i> Mahasiswa per Mata Kuliah
                                </h3>
                            </div>
                            <div class="card-body">
                                {!! $studentsPerCourseChart->container() !!}
                            </div>
                        </div>
                    </div>

                    <!-- Chart 2: Assignments per Course -->
                    <div class="col-lg-6">
                        <div class="card mb-4">
                            <div class="card-header">
                                <h3 class="card-title">
                                    <i class="bi bi-file-earmark-text-fill"></i> Tugas per Mata Kuliah
                                </h3>
                            </div>
                            <div class="card-body">
                                {!! $assignmentsPerCourseChart->container() !!}
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-lg-4">
                        <div class="card mb-4">
                            <div class="card-header">
                                <h3 class="card-title">
                                    <i class="bi bi-pie-chart-fill"></i> Status Pengumpulan
                                </h3>
                            </div>
                            <div class="card-body">
                                {!! $submissionStatusChart->container() !!}
                                <div class="mt-3 text-center">
                                    <p class="mb-1"><strong>Rata-rata Nilai:</strong></p>
                                    <h4 class="text-primary">{{ number_format($averageScore, 2) }}</h4>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Chart 4: Discussion Activity -->
                    <div class="col-lg-8">
                        <div class="card mb-4">
                            <div class="card-header">
                                <h3 class="card-title">
                                    <i class="bi bi-chat-dots-fill"></i> Aktivitas Diskusi (7 Hari Terakhir)
                                </h3>
                            </div>
                            <div class="card-body">
                                {!! $discussionActivityChart->container() !!}
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-lg-6">
                        <div class="card mb-4">
                            <div class="card-header">
                                <h3 class="card-title">
                                    <i class="bi bi-clock-history"></i> Pengumpulan Tugas Terbaru
                                </h3>
                            </div>
                            <div class="card-body p-0">
                                <div class="table-responsive">
                                    <table class="table table-striped table-hover mb-0">
                                        <thead>
                                            <tr>
                                                <th>Mahasiswa</th>
                                                <th>Tugas</th>
                                                <th>Nilai</th>
                                                <th>Waktu</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse($recentSubmissions as $submission)
                                                <tr>
                                                    <td>{{ $submission->student->name }}</td>
                                                    <td>{{ $submission->assignment->title }}</td>
                                                    <td>
                                                        @if ($submission->score)
                                                            <span class="badge bg-success">{{ $submission->score }}</span>
                                                        @else
                                                            <span class="badge bg-warning">Belum Dinilai</span>
                                                        @endif
                                                    </td>
                                                    <td>{{ $submission->created_at->diffForHumans() }}</td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="4" class="text-center text-muted">Belum ada pengumpulan
                                                        tugas</td>
                                                </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Recent Discussions -->
                    <div class="col-lg-6">
                        <div class="card mb-4">
                            <div class="card-header">
                                <h3 class="card-title">
                                    <i class="bi bi-chat-square-dots"></i> Diskusi Terbaru
                                </h3>
                            </div>
                            <div class="card-body p-0">
                                <div class="table-responsive">
                                    <table class="table table-striped table-hover mb-0">
                                        <thead>
                                            <tr>
                                                <th>Pengguna</th>
                                                <th>Mata Kuliah</th>
                                                <th>Konten</th>
                                                <th>Waktu</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse($recentDiscussions as $discussion)
                                                <tr>
                                                    <td>{{ $discussion->user->name }}</td>
                                                    <td>{{ $discussion->course->name }}</td>
                                                    <td>{{ Str::limit($discussion->content, 50) }}</td>
                                                    <td>{{ $discussion->created_at->diffForHumans() }}</td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="4" class="text-center text-muted">Belum ada diskusi
                                                    </td>
                                                </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @else
                <div class="row">
                    <div class="col-lg-3 col-6">
                        <div class="small-box text-bg-primary">
                            <div class="inner">
                                <h3>{{ $stats['total_courses'] }}</h3>
                                <p>Mata Kuliah Saya</p>
                            </div>
                            <svg class="small-box-icon" fill="currentColor" viewBox="0 0 24 24"
                                xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                <path
                                    d="M11.7 2.805a.75.75 0 01.6 0A60.65 60.65 0 0122.83 8.72a.75.75 0 01-.231 1.337 49.949 49.949 0 00-9.902 3.912l-.003.002-.34.18a.75.75 0 01-.707 0A50.009 50.009 0 007.5 12.174v-.224c0-.131.067-.248.172-.311a54.614 54.614 0 014.653-2.52.75.75 0 00-.65-1.352 56.129 56.129 0 00-4.78 2.589 1.858 1.858 0 00-.859 1.228 49.803 49.803 0 00-4.634-1.527.75.75 0 01-.231-1.337A60.653 60.653 0 0111.7 2.805z">
                                </path>
                                <path
                                    d="M13.06 15.473a48.45 48.45 0 017.666-3.282c.134 1.414.22 2.843.255 4.285a.75.75 0 01-.46.71 47.878 47.878 0 00-8.105 4.342.75.75 0 01-.832 0 47.877 47.877 0 00-8.104-4.342.75.75 0 01-.461-.71c.035-1.442.121-2.87.255-4.286A48.4 48.4 0 016 15.473v.001c-.001.246-.154.986-.832 1.664-.142.142-.333.277-.613.385-1.256.483-2.913.276-3.242-.97a1.916 1.916 0 01.055-1.237c.271-.548.677-.967 1.259-1.259a47.724 47.724 0 015.069-2.247c-.047.276-.088.55-.128.823a48.378 48.378 0 01-1.41 6.067 1.499 1.499 0 00.82 1.783l.003.001a49.43 49.43 0 008.29 4.438.75.75 0 00.673 0 49.43 49.43 0 008.289-4.438l.003-.001a1.499 1.499 0 00.82-1.783 48.378 48.378 0 01-1.41-6.067c-.04-.273-.081-.547-.128-.823a47.724 47.724 0 015.069 2.247c.582.292.988.711 1.259 1.259a1.916 1.916 0 01.055 1.237c-.329 1.246-1.986 1.453-3.242.97-.28-.108-.471-.243-.613-.385-.678-.678-.83-1.418-.832-1.664v-.001z">
                                </path>
                            </svg>
                            <a href="{{ route('courses.index') }}"
                                class="small-box-footer link-light link-underline-opacity-0 link-underline-opacity-50-hover">
                                Lihat Detail <i class="bi bi-link-45deg"></i>
                            </a>
                        </div>
                    </div>

                    <div class="col-lg-3 col-6">
                        <div class="small-box text-bg-warning">
                            <div class="inner">
                                <h3>{{ $stats['total_assignments'] }}</h3>
                                <p>Total Tugas</p>
                            </div>
                            <svg class="small-box-icon" fill="currentColor" viewBox="0 0 24 24"
                                xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                <path fill-rule="evenodd"
                                    d="M5.625 1.5H9a3.75 3.75 0 013.75 3.75v1.875c0 1.036.84 1.875 1.875 1.875H16.5a3.75 3.75 0 013.75 3.75v7.875c0 1.035-.84 1.875-1.875 1.875H5.625a1.875 1.875 0 01-1.875-1.875V3.375c0-1.036.84-1.875 1.875-1.875zm6.905 9.97a.75.75 0 00-1.06 0l-3 3a.75.75 0 101.06 1.06l1.72-1.72V18a.75.75 0 001.5 0v-4.19l1.72 1.72a.75.75 0 101.06-1.06l-3-3z"
                                    clip-rule="evenodd"></path>
                                <path
                                    d="M14.25 5.25a5.23 5.23 0 00-1.279-3.434 9.768 9.768 0 016.963 6.963A5.23 5.23 0 0016.5 7.5h-1.875a.375.375 0 01-.375-.375V5.25z">
                                </path>
                            </svg>
                            <a href="{{ route('assignments.index') }}"
                                class="small-box-footer link-dark link-underline-opacity-0 link-underline-opacity-50-hover">
                                Lihat Detail <i class="bi bi-link-45deg"></i>
                            </a>
                        </div>
                    </div>

                    <div class="col-lg-3 col-6">
                        <div class="small-box text-bg-success">
                            <div class="inner">
                                <h3>{{ $stats['completed_assignments'] }}</h3>
                                <p>Tugas Selesai</p>
                            </div>
                            <svg class="small-box-icon" fill="currentColor" viewBox="0 0 24 24"
                                xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                <path fill-rule="evenodd"
                                    d="M2.25 12c0-5.385 4.365-9.75 9.75-9.75s9.75 4.365 9.75 9.75-4.365 9.75-9.75 9.75S2.25 17.385 2.25 12zm13.36-1.814a.75.75 0 10-1.22-.872l-3.236 4.53L9.53 12.22a.75.75 0 00-1.06 1.06l2.25 2.25a.75.75 0 001.14-.094l3.75-5.25z"
                                    clip-rule="evenodd"></path>
                            </svg>
                            <a href="{{ route('assignments.index') }}"
                                class="small-box-footer link-light link-underline-opacity-0 link-underline-opacity-50-hover">
                                Lihat Detail <i class="bi bi-link-45deg"></i>
                            </a>
                        </div>
                    </div>

                    <div class="col-lg-3 col-6">
                        <div class="small-box text-bg-info">
                            <div class="inner">
                                <h3>{{ $stats['total_discussions'] }}</h3>
                                <p>Diskusi</p>
                            </div>
                            <svg class="small-box-icon" fill="currentColor" viewBox="0 0 24 24"
                                xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                <path fill-rule="evenodd"
                                    d="M4.804 21.644A6.707 6.707 0 006 21.75a6.721 6.721 0 003.583-1.029c.774.182 1.584.279 2.417.279 5.322 0 9.75-3.97 9.75-9 0-5.03-4.428-9-9.75-9s-9.75 3.97-9.75 9c0 2.409 1.025 4.587 2.674 6.192.232.226.277.428.254.543a3.73 3.73 0 01-.814 1.686.75.75 0 00.44 1.223zM8.25 10.875a1.125 1.125 0 100 2.25 1.125 1.125 0 000-2.25zM10.875 12a1.125 1.125 0 112.25 0 1.125 1.125 0 01-2.25 0zm4.875-1.125a1.125 1.125 0 100 2.25 1.125 1.125 0 000-2.25z"
                                    clip-rule="evenodd"></path>
                            </svg>
                            <a href="{{ route('discussions.index') }}"
                                class="small-box-footer link-light link-underline-opacity-0 link-underline-opacity-50-hover">
                                Lihat Detail <i class="bi bi-link-45deg"></i>
                            </a>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title">Selamat Datang di E-Learning Kampus</h3>
                            </div>
                            <div class="card-body">
                                <p>Gunakan menu di sidebar untuk mengakses:</p>
                                <ul>
                                    <li>Mata Kuliah - Lihat daftar mata kuliah yang Anda ikuti</li>
                                    <li>Materi - Akses materi pembelajaran</li>
                                    <li>Tugas - Lihat dan kumpulkan tugas</li>
                                    <li>Diskusi - Berpartisipasi dalam forum diskusi</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>
@endsection

@if (auth()->check() && auth()->user()->hasRole('dosen'))
    @push('scripts')
        <script src="{{ asset('vendor/larapex-charts/apexcharts.js') }}"></script>
        {!! $studentsPerCourseChart->script() !!}
        {!! $assignmentsPerCourseChart->script() !!}
        {!! $submissionStatusChart->script() !!}
        {!! $discussionActivityChart->script() !!}
    @endpush
@endif
