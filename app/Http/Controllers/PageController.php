<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Assignment;
use App\Models\Discussion;
use App\Models\Submission;
use App\Models\User;
use ArielMejiaDev\LarapexCharts\LarapexChart;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class PageController extends Controller
{
    public function dashboard(): View
    {
        $stats = [
            'total_courses' => 0,
            'total_students' => 0,
            'total_assignments' => 0,
            'total_submissions' => 0,
            'completed_assignments' => 0,
            'total_discussions' => 0,
        ];

        if (!Auth::check()) {
            return view('dashboard', compact('stats'));
        }

        /** @var User $user */
        $user = Auth::user();
        $isDosen = $user->hasRole('dosen');

        if (!$isDosen) {
            $stats = [
                'total_courses' => $user->courses()->count(),
                'total_assignments' => Assignment::whereHas('course.students', function ($q) use ($user) {
                    $q->where('users.id', $user->id);
                })->count(),
                'completed_assignments' => Submission::where('student_id', $user->id)->count(),
                'total_discussions' => Discussion::whereHas('course.students', function ($q) use ($user) {
                    $q->where('users.id', $user->id);
                })->count(),
            ];

            return view('dashboard', compact('stats'));
        }

        $stats = [
            'total_courses' => Course::where('lecturer_id', $user->id)->count(),
            'total_students' => DB::table('course_user')
                ->whereIn('course_id', Course::where('lecturer_id', $user->id)->pluck('id'))
                ->distinct('user_id')
                ->count('user_id'),
            'total_assignments' => Assignment::whereHas('course', function ($q) use ($user) {
                $q->where('lecturer_id', $user->id);
            })->count(),
            'total_submissions' => Submission::whereHas('assignment.course', function ($q) use ($user) {
                $q->where('lecturer_id', $user->id);
            })->count(),
        ];

        $courseStudents = Course::where('lecturer_id', $user->id)
            ->withCount('students')
            ->get();

        $studentsPerCourseChart = (new LarapexChart)->setType('bar')
            ->setTitle('Jumlah Mahasiswa per Mata Kuliah')
            ->setXAxis($courseStudents->pluck('name')->toArray())
            ->setDataset([
                [
                    'name' => 'Mahasiswa',
                    'data' => $courseStudents->pluck('students_count')->toArray()
                ]
            ])
            ->setColors(['#4e73df']);

        $courseAssignments = Course::where('lecturer_id', $user->id)
            ->withCount('assignments')
            ->get();

        $assignmentsPerCourseChart = (new LarapexChart)->setType('bar')
            ->setTitle('Jumlah Tugas per Mata Kuliah')
            ->setXAxis($courseAssignments->pluck('name')->toArray())
            ->setDataset([
                [
                    'name' => 'Tugas',
                    'data' => $courseAssignments->pluck('assignments_count')->toArray()
                ]
            ])
            ->setColors(['#1cc88a']);

        $assignmentIds = Assignment::whereHas('course', function ($q) use ($user) {
            $q->where('lecturer_id', $user->id);
        })->pluck('id');

        $totalAssignments = $assignmentIds->count();
        $totalSubmissions = Submission::whereIn('assignment_id', $assignmentIds)->count();
        $averageScore = Submission::whereIn('assignment_id', $assignmentIds)
            ->whereNotNull('score')
            ->avg('score') ?? 0;

        $submissionStatusChart = (new LarapexChart)->setType('donut')
            ->setTitle('Status Pengumpulan Tugas')
            ->setLabels(['Terkumpul', 'Belum Dikumpul'])
            ->setDataset([$totalSubmissions, $totalAssignments - $totalSubmissions])
            ->setColors(['#36b9cc', '#e74a3b']);

        $discussionsData = [];
        $labels = [];

        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i);
            $labels[] = $date->format('d M');

            $count = Discussion::whereHas('course', function ($q) use ($user) {
                $q->where('lecturer_id', $user->id);
            })
                ->whereDate('created_at', $date)
                ->count();

            $discussionsData[] = $count;
        }

        $discussionActivityChart = (new LarapexChart)->setType('area')
            ->setTitle('Aktivitas Diskusi (7 Hari Terakhir)')
            ->setXAxis($labels)
            ->setDataset([
                [
                    'name' => 'Diskusi',
                    'data' => $discussionsData
                ]
            ])
            ->setColors(['#f6c23e']);

        $recentSubmissions = Submission::whereHas('assignment.course', function ($q) use ($user) {
            $q->where('lecturer_id', $user->id);
        })
            ->with(['student', 'assignment'])
            ->latest()
            ->limit(5)
            ->get();

        $recentDiscussions = Discussion::whereHas('course', function ($q) use ($user) {
            $q->where('lecturer_id', $user->id);
        })
            ->with(['user', 'course'])
            ->latest()
            ->limit(5)
            ->get();

        return view('dashboard', compact(
            'stats',
            'studentsPerCourseChart',
            'assignmentsPerCourseChart',
            'submissionStatusChart',
            'discussionActivityChart',
            'averageScore',
            'recentSubmissions',
            'recentDiscussions'
        ));
    }

    public function courses(): View
    {
        return view('pages.courses.index');
    }

    public function materies(): View
    {
        return view('pages.materies.index');
    }

    public function assignments(): View
    {
        return view('pages.assignments.index');
    }

    public function submissions(): View
    {
        return view('pages.submissions.index');
    }

    public function discussions(): View
    {
        return view('pages.discussions.index');
    }

    public function reports(): View
    {
        return view('pages.reports.index');
    }
}
