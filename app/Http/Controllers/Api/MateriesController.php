<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Materies;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class MateriesController extends Controller
{
    public function index(): JsonResponse
    {
        $materials = Materies::with('course')->get();
        return response()->json($materials);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'course_id' => 'required|exists:courses,id',
            'title' => 'required|string|max:255',
            'file' => 'required|file|max:10240',
        ]);

        $file = $request->file('file');
        $path = $file->store('materials', 'public');

        $material = Materies::create([
            'course_id' => $validated['course_id'],
            'title' => $validated['title'],
            'file_path' => $path,
        ]);

        return response()->json([
            'message' => 'Materi berhasil diupload',
            'material' => $material,
        ], 201);
    }

    public function download($id)
    {
        $material = Materies::findOrFail($id);

        $filePath = storage_path('app/public/' . $material->file_path);

        if (!file_exists($filePath)) {
            return response()->json([
                'message' => 'File tidak ditemukan',
            ], 404);
        }

        return response()->download($filePath);
    }

    public function destroy($id): JsonResponse
    {
        $material = Materies::findOrFail($id);
        $material->delete();

        return response()->json([
            'message' => 'Materi berhasil dihapus',
        ]);
    }
}
