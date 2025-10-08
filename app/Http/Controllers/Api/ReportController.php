<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Assignment;
use App\Models\Course;
use App\Models\User;
use Illuminate\Http\JsonResponse;

class ReportController extends Controller
{
    public function courses(): JsonResponse
    {
        $courses = Course::withCount('students')->get();

        return response()->json([
            'courses' => $courses,
        ]);
    }

    public function assignments(): JsonResponse
    {
        $assignments = Assignment::with('submissions')->get()->map(function ($assignment) {
            $totalSubmissions = $assignment->submissions->count();
            $gradedSubmissions = $assignment->submissions->whereNotNull('score')->count();
            $ungradedSubmissions = $totalSubmissions - $gradedSubmissions;

            return [
                'id' => $assignment->id,
                'title' => $assignment->title,
                'total_submissions' => $totalSubmissions,
                'graded' => $gradedSubmissions,
                'ungraded' => $ungradedSubmissions,
            ];
        });

        return response()->json([
            'assignments' => $assignments,
        ]);
    }

    public function student($id): JsonResponse
    {
        $student = User::findOrFail($id);

        $submissions = $student->submissions()->with('assignment')->get()->map(function ($submission) {
            return [
                'assignment' => $submission->assignment->title,
                'submitted_at' => $submission->created_at,
                'score' => $submission->score,
            ];
        });

        $averageScore = $student->submissions()->whereNotNull('score')->avg('score');

        return response()->json([
            'student' => $student->only(['id', 'name', 'email']),
            'submissions' => $submissions,
            'average_score' => round($averageScore, 2),
        ]);
    }
}
