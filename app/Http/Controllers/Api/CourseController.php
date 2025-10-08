<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Course;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    public function index(): JsonResponse
    {
        $courses = Course::with('lecturer')->get();
        return response()->json($courses);
    }

    public function show($id): JsonResponse
    {
        $course = Course::with('lecturer')->findOrFail($id);
        return response()->json($course);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $course = Course::create([
            'name' => $validated['name'],
            'description' => $validated['description'] ?? null,
            'lecturer_id' => $request->user()->id,
        ]);

        return response()->json([
            'message' => 'Mata kuliah berhasil ditambahkan',
            'course' => $course,
        ], 201);
    }

    public function update(Request $request, $id): JsonResponse
    {
        $course = Course::findOrFail($id);

        if ($course->lecturer_id !== $request->user()->id) {
            return response()->json([
                'message' => 'Anda tidak memiliki akses untuk mengubah mata kuliah ini',
            ], 403);
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $course->update($validated);

        return response()->json([
            'message' => 'Mata kuliah berhasil diupdate',
            'course' => $course,
        ]);
    }

    public function destroy(Request $request, $id): JsonResponse
    {
        $course = Course::findOrFail($id);

        if ($course->lecturer_id !== $request->user()->id) {
            return response()->json([
                'message' => 'Anda tidak memiliki akses untuk menghapus mata kuliah ini',
            ], 403);
        }

        $course->delete();

        return response()->json([
            'message' => 'Mata kuliah berhasil dihapus',
        ]);
    }

    public function enroll(Request $request, $id): JsonResponse
    {
        $course = Course::findOrFail($id);
        $user = $request->user();

        if ($user->courses()->where('course_id', $id)->exists()) {
            return response()->json([
                'message' => 'Anda sudah terdaftar di mata kuliah ini',
            ], 400);
        }

        $user->courses()->attach($id);

        return response()->json([
            'message' => 'Berhasil mendaftar mata kuliah',
            'course' => $course,
        ]);
    }
}
