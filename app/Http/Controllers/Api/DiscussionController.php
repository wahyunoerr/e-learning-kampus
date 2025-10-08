<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Discussion;
use App\Models\Reply;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class DiscussionController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Discussion::with(['user', 'course'])
            ->withCount('replies')
            ->orderBy('created_at', 'desc');

        if ($request->has('course_id')) {
            $query->where('course_id', $request->course_id);
        }

        $discussions = $query->get();

        return response()->json($discussions);
    }

    public function show($id): JsonResponse
    {
        $discussion = Discussion::with(['user', 'course', 'replies.user'])
            ->findOrFail($id);

        return response()->json($discussion);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'course_id' => 'required|exists:courses,id',
            'content' => 'required|string',
        ]);

        $discussion = Discussion::create([
            'course_id' => $validated['course_id'],
            'user_id' => $request->user()->id,
            'content' => $validated['content'],
        ]);

        return response()->json([
            'message' => 'Diskusi berhasil dibuat',
            'discussion' => $discussion->load('user'),
        ], 201);
    }

    public function reply(Request $request, $id): JsonResponse
    {
        $discussion = Discussion::findOrFail($id);

        $validated = $request->validate([
            'content' => 'required|string',
        ]);

        $reply = Reply::create([
            'discussion_id' => $id,
            'user_id' => $request->user()->id,
            'content' => $validated['content'],
        ]);

        return response()->json([
            'message' => 'Balasan berhasil ditambahkan',
            'reply' => $reply->load('user'),
        ], 201);
    }
}
