<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Exam;
use App\Models\ExamResult;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ExamController extends Controller
{
    /**
     * Hiển thị danh sách đề thi thử JLPT N5 và lịch sử thi của học viên.
     */
    public function index(): View
    {
        $exams = Exam::query()
            ->withCount('questions')
            ->latest('id')
            ->get();

        $results = auth()->user()
            ->examResults()
            ->with('exam:id,title,pass_score')
            ->latest('id')
            ->get();

        return view('user.exams.index', [
            'exams' => $exams,
            'results' => $results,
        ]);
    }

    /**
     * Hiển thị phòng thi trực tuyến có đồng hồ đếm ngược.
     */
    public function take(Exam $exam): View|RedirectResponse
    {
        $exam->load([
            'questions' => fn ($query) => $query->orderBy('id'),
        ]);

        if ($exam->questions->isEmpty()) {
            return redirect()
                ->route('exams.index')
                ->with('error', 'Đề thi này hiện chưa có câu hỏi nào.');
        }

        return view('user.exams.take', [
            'exam' => $exam,
        ]);
    }

    /**
     * Chấm điểm tự động và lưu kết quả thi thử N5 vào cơ sở dữ liệu.
     */
    public function submit(Request $request, Exam $exam): RedirectResponse
    {
        $validated = $request->validate([
            'answers' => ['nullable', 'array'],
            'answers.*' => ['nullable', 'string'],
        ]);

        $exam->load([
            'questions' => fn ($query) => $query->orderBy('id'),
        ]);

        if ($exam->questions->isEmpty()) {
            return redirect()
                ->route('exams.index')
                ->with('error', 'Đề thi này hiện chưa có câu hỏi để chấm điểm.');
        }

        $submitted = $validated['answers'] ?? [];
        $recordedAnswers = [];
        $correctCount = 0;

        foreach ($exam->questions as $question) {
            $chosen = strtoupper(trim((string) ($submitted[$question->id] ?? '')));
            if (! in_array($chosen, ['A', 'B', 'C', 'D'], true)) {
                $chosen = null;
            }

            $recordedAnswers[(string) $question->id] = $chosen;

            if ($chosen !== null && $chosen === strtoupper($question->correct_answer)) {
                $correctCount++;
            }
        }

        $totalQuestions = $exam->questions->count();
        $score = $totalQuestions > 0 ? (int) round(($correctCount / $totalQuestions) * 100) : 0;
        $isPassed = $score >= $exam->pass_score;

        $result = ExamResult::create([
            'user_id' => auth()->id(),
            'exam_id' => $exam->id,
            'score' => $score,
            'correct_count' => $correctCount,
            'total_questions' => $totalQuestions,
            'is_passed' => $isPassed,
            'answers' => $recordedAnswers,
        ]);

        return redirect()->route('exams.result', $result);
    }

    /**
     * Hiển thị kết quả chi tiết từng câu hỏi sau khi nộp bài thi.
     */
    public function result(ExamResult $result): View
    {
        if ($result->user_id !== auth()->id() && ! auth()->user()->isAdmin()) {
            abort(403, 'Bạn không có quyền xem kết quả bài thi này.');
        }

        $result->load([
            'exam.questions' => fn ($query) => $query->orderBy('id'),
        ]);

        return view('user.exams.result', [
            'result' => $result,
            'exam' => $result->exam,
            'correctCount' => $result->resolvedCorrectCount(),
            'userAnswers' => $result->answers ?? [],
        ]);
    }
}
