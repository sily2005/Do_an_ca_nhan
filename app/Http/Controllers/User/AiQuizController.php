<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Lesson;
use App\Services\GeminiService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use RuntimeException;
use Throwable;

class AiQuizController extends Controller
{
    /**
     * Sinh bộ câu hỏi trắc nghiệm bằng Gemini AI theo bài học và lưu lịch sử chống trùng lặp.
     */
    public function generate(Request $request, Lesson $lesson, GeminiService $geminiService): JsonResponse
    {
        $validated = $request->validate([
            'count' => ['nullable', 'integer', 'in:5,10'],
        ], [
            'count.integer' => 'Số lượng câu hỏi phải là số nguyên.',
            'count.in' => 'Số lượng câu hỏi chỉ hỗ trợ 5 hoặc 10 câu.',
        ]);

        $count = (int) ($validated['count'] ?? 5);
        $historyKey = "ai_quiz_history_{$lesson->id}";
        $excludeQuestions = session($historyKey, []);

        try {
            $questions = $geminiService->generateLessonQuiz($lesson, $count, $excludeQuestions);
        } catch (RuntimeException $e) {
            return response()->json([
                'message' => $e->getMessage(),
            ], 422);
        } catch (Throwable $e) {
            return response()->json([
                'message' => 'Đã xảy ra lỗi không mong muốn khi gọi Gemini AI. Vui lòng thử lại sau.',
            ], 500);
        }

        $newTexts = array_column($questions, 'question_text');
        $updatedHistory = array_values(array_unique(array_merge($excludeQuestions, $newTexts)));
        session([$historyKey => $updatedHistory]);

        return response()->json([
            'questions' => $questions,
            'history_count' => count($updatedHistory),
        ]);
    }
}
