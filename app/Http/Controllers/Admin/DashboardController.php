<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Exam;
use App\Models\ExamResult;
use App\Models\Grammar;
use App\Models\User;
use App\Models\Vocabulary;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Hiển thị Dashboard thống kê tổng quan và biểu đồ Chart.js cho Quản trị viên.
     */
    public function index(Request $request): View|JsonResponse
    {
        $selectedExamId = $request->integer('exam_id') ?: null;
        $selectedExam = $selectedExamId ? Exam::query()->find($selectedExamId) : null;

        $filteredResultsQuery = ExamResult::query()
            ->when($selectedExam, fn ($query) => $query->where('exam_id', $selectedExam->id));

        $passedCount = (clone $filteredResultsQuery)->where('is_passed', true)->count();
        $failedCount = (clone $filteredResultsQuery)->where('is_passed', false)->count();
        $filteredAttempts = $passedCount + $failedCount;

        $passRate = $filteredAttempts > 0 ? round(($passedCount / $filteredAttempts) * 100, 1) : 0.0;
        $failRate = $filteredAttempts > 0 ? round(100 - $passRate, 1) : 0.0;
        $averageScore = $filteredAttempts > 0 ? round((float) (clone $filteredResultsQuery)->avg('score'), 1) : 0.0;

        if ($request->expectsJson()) {
            return response()->json([
                'selected_exam_id' => $selectedExam?->id,
                'exam_title' => $selectedExam?->title ?? 'Tất cả đề thi N5',
                'total_attempts' => $filteredAttempts,
                'passed_count' => $passedCount,
                'failed_count' => $failedCount,
                'pass_rate' => $passRate,
                'fail_rate' => $failRate,
                'average_score' => $averageScore,
            ]);
        }

        $totalUsers = User::query()->where('role', 'user')->count();
        $vocabCount = Vocabulary::query()->count();
        $grammarCount = Grammar::query()->count();
        $totalMaterials = $vocabCount + $grammarCount;
        $totalExams = Exam::query()->count();

        $examsWithAttempts = Exam::query()
            ->withCount('results')
            ->orderBy('id')
            ->get();

        $globalTotalAttempts = ExamResult::query()->count();

        return view('admin.dashboard', [
            'totalUsers' => $totalUsers,
            'vocabCount' => $vocabCount,
            'grammarCount' => $grammarCount,
            'totalMaterials' => $totalMaterials,
            'totalExams' => $totalExams,
            'exams' => $examsWithAttempts,
            'selectedExamId' => $selectedExam?->id,
            'selectedExamTitle' => $selectedExam?->title ?? 'Tất cả đề thi N5',
            'examLabels' => $examsWithAttempts->pluck('title')->values()->all(),
            'examAttemptCounts' => $examsWithAttempts->pluck('results_count')->values()->all(),
            'passedCount' => $passedCount,
            'failedCount' => $failedCount,
            'totalAttempts' => $globalTotalAttempts,
            'filteredAttempts' => $filteredAttempts,
            'passRate' => $passRate,
            'failRate' => $failRate,
            'averageScore' => $averageScore,
        ]);
    }
}
