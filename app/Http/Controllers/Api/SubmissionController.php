<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Submission;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SubmissionController extends Controller
{
    public function getByAssignment($assignmentId): JsonResponse
    {
        $user = Auth::user()->id;
        $submission = Submission::where('assignment_id', $assignmentId)
            ->where('student_id', $user)
            ->first();

        return response()->json($submission);
    }

    public function getAllByAssignment($assignmentId): JsonResponse
    {
        $submissions = Submission::where('assignment_id', $assignmentId)
            ->with('student')
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json($submissions);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'assignment_id' => 'required|exists:assignments,id',
            'file' => 'required|file|max:10240',
        ]);

        $file = $request->file('file');
        $path = $file->store('submissions', 'public');

        $submission = Submission::create([
            'assignment_id' => $validated['assignment_id'],
            'student_id' => $request->user()->id,
            'file_path' => $path,
        ]);

        return response()->json([
            'message' => 'Jawaban berhasil diupload',
            'submission' => $submission,
        ], 201);
    }

    public function grade(Request $request, $id): JsonResponse
    {
        $submission = Submission::findOrFail($id);

        $validated = $request->validate([
            'score' => 'required|integer|min:0|max:100',
        ]);

        $submission->update(['score' => $validated['score']]);

        return response()->json([
            'message' => 'Nilai berhasil diberikan',
            'submission' => $submission,
        ]);
    }

    public function download($id)
    {
        $submission = Submission::findOrFail($id);
        $filePath = storage_path('app/public/' . $submission->file_path);

        if (!file_exists($filePath)) {
            return response()->json(['message' => 'File tidak ditemukan'], 404);
        }

        return response()->download($filePath);
    }
}
