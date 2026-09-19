<?php

namespace App\Http\Controllers;

use App\Models\Aspiration;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class AspirationController extends Controller
{
    /**
     * Store a newly created aspiration from a student.
     */
    public function store(Request $request): JsonResponse|RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['nullable', 'string', 'max:100'],
            'is_anonymous' => ['nullable'],
            'study_program' => ['required', 'string', 'max:100'],
            'category' => ['required', 'string', 'max:100'],
            'message' => ['required', 'string', 'min:5', 'max:1500'],
        ]);

        $isAnonymous = $request->boolean('is_anonymous');
        $name = $isAnonymous ? null : ($validated['name'] ?? null);

        $aspiration = Aspiration::create([
            'name' => $name,
            'is_anonymous' => $isAnonymous,
            'study_program' => $validated['study_program'],
            'category' => $validated['category'],
            'message' => $validated['message'],
            'status' => 'Diterima',
            'likes_count' => 0,
            'response' => null,
        ]);

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Aspirasi Anda berhasil dikirim! Terima kasih atas kontribusi Anda untuk HIMADIKOM.',
                'data' => [
                    'id' => $aspiration->id,
                    'display_name' => $aspiration->display_name,
                    'is_anonymous' => $aspiration->is_anonymous,
                    'study_program' => $aspiration->study_program,
                    'category' => $aspiration->category,
                    'message' => $aspiration->message,
                    'status' => $aspiration->status,
                    'likes_count' => $aspiration->likes_count,
                    'created_at_human' => 'Baru saja',
                    'response' => null,
                ],
            ], 201);
        }

        return back()->with('success', 'Aspirasi Anda berhasil dikirim! Terima kasih atas kontribusi Anda untuk HIMADIKOM.');
    }

    /**
     * Increment the like count for a specific aspiration.
     */
    public function like(int $id): JsonResponse
    {
        $aspiration = Aspiration::findOrFail($id);
        $aspiration->increment('likes_count');

        return response()->json([
            'success' => true,
            'likes_count' => $aspiration->likes_count,
        ]);
    }
}
