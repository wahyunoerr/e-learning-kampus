<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Assignment;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AssignmentController extends Controller
{
    public function index(): JsonResponse
    {
        $assignments = Assignment::with('course')->get();

        return response()->json($assignments);
    }

    public function show($id): JsonResponse
    {
        $assignment = Assignment::with('course')->findOrFail($id);

        return response()->json($assignment);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'course_id' => 'required|exists:courses,id',
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'deadline' => 'required|date',
        ]);

        $assignment = Assignment::create($validated);

        return response()->json([
            'message' => 'Tugas berhasil dibuat',
            'assignment' => $assignment,
        ], 201);
    }

    public function update(Request $request, $id): JsonResponse
    {
        $assignment = Assignment::findOrFail($id);

        $validated = $request->validate([
            'course_id' => 'sometimes|exists:courses,id',
            'title' => 'sometimes|string|max:255',
            'description' => 'sometimes|string',
            'deadline' => 'sometimes|date',
        ]);

        $assignment->update($validated);

        return response()->json([
            'message' => 'Tugas berhasil diperbarui',
            'assignment' => $assignment,
        ]);
    }

    public function destroy($id): JsonResponse
    {
        $assignment = Assignment::findOrFail($id);
        $assignment->delete();

        return response()->json([
            'message' => 'Tugas berhasil dihapus',
        ]);
    }
}
