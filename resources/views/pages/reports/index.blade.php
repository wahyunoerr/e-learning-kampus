@extends('layouts.app')

@section('title', 'Laporan & Statistik')

@section('breadcrumb')
    <li class="breadcrumb-item active" aria-current="page">Laporan</li>
@endsection

@section('content')
    <div class="app-content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-4">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title">Statistik Mata Kuliah</h5>
                        </div>
                        <div class="card-body">
                            <table class="table table-sm">
                                <thead>
                                    <tr>
                                        <th>Mata Kuliah</th>
                                        <th>Mahasiswa</th>
                                    </tr>
                                </thead>
                                <tbody id="courseStats"></tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title">Statistik Tugas</h5>
                        </div>
                        <div class="card-body">
                            <table class="table table-sm">
                                <thead>
                                    <tr>
                                        <th>Tugas</th>
                                        <th>Dinilai</th>
                                        <th>Belum</th>
                                    </tr>
                                </thead>
                                <tbody id="assignmentStats"></tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title">Info</h5>
                        </div>
                        <div class="card-body">
                            <p>Statistik dan laporan sistem E-Learning</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            (function() {
                'use strict';

                document.addEventListener('DOMContentLoaded', () => {
                    const waitForAxios = () => {
                        if (typeof window.axios !== 'undefined') {
                            loadCourseStats();
                            loadAssignmentStats();
                        } else {
                            setTimeout(waitForAxios, 50);
                        }
                    };
                    waitForAxios();
                });

                async function loadCourseStats() {
                    try {
                        const response = await window.axios.get('/reports/courses');
                        const tbody = document.getElementById('courseStats');
                        tbody.innerHTML = '';
                        response.data.courses.forEach(course => {
                            tbody.innerHTML += `
                    <tr>
                        <td>${course.name}</td>
                        <td>${course.students_count}</td>
                    </tr>
                `;
                        });
                    } catch (error) {
                        Swal.fire('Error', 'Gagal memuat statistik mata kuliah', 'error');
                    }
                }

                async function loadAssignmentStats() {
                    try {
                        const response = await window.axios.get('/reports/assignments');
                        const tbody = document.getElementById('assignmentStats');
                        tbody.innerHTML = '';
                        response.data.assignments.forEach(assignment => {
                            tbody.innerHTML += `
                    <tr>
                        <td>${assignment.title}</td>
                        <td>${assignment.graded}</td>
                        <td>${assignment.ungraded}</td>
                    </tr>
                `;
                        });
                    } catch (error) {
                        Swal.fire('Error', 'Gagal memuat statistik tugas', 'error');
                    }
                }
            })();
        </script>
    @endpush
@endsection
