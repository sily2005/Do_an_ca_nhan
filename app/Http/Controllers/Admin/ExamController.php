<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Exam;
use App\Services\GeminiService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use RuntimeException;
use Throwable;

class ExamController extends Controller
{
    /**
     * Hiển thị danh sách các bộ đề thi thử JLPT N5.
     */
    public function index(): View
    {
        $exams = Exam::query()
            ->withCount(['questions', 'results'])
            ->latest('id')
            ->get();

        return view('admin.exams.index', [
            'exams' => $exams,
        ]);
    }

    /**
     * Hiển thị trang tạo đề thi mới (tích hợp Gemini AI hoặc thêm thủ công).
     */
    public function create(): View
    {
        return view('admin.exams.create');
    }

    /**
     * Gọi Gemini AI sinh bộ câu hỏi N5 để Admin kiểm duyệt trước khi xuất bản.
     */
    public function generateAi(Request $request, GeminiService $geminiService): JsonResponse
    {
        $validated = $request->validate([
            'count' => ['nullable', 'integer', 'in:10,15,20'],
            'title' => ['nullable', 'string', 'max:255'],
        ], [
            'count.integer' => 'Số lượng câu hỏi phải là số nguyên.',
            'count.in' => 'Số lượng câu hỏi AI chỉ hỗ trợ 10, 15 hoặc 20 câu.',
        ]);

        $count = (int) ($validated['count'] ?? 10);
        $title = (string) ($validated['title'] ?? '');

        try {
            $questions = $geminiService->generateExamQuestions($count, $title);
        } catch (RuntimeException $e) {
            return response()->json([
                'message' => $e->getMessage(),
            ], 422);
        } catch (Throwable $e) {
            return response()->json([
                'message' => 'Đã xảy ra lỗi không mong muốn khi sinh đề bằng Gemini AI. Vui lòng thử lại.',
            ], 500);
        }

        return response()->json([
            'questions' => $questions,
        ]);
    }

    /**
     * Lưu và xuất bản đề thi thử JLPT N5 chính thức cùng danh sách câu hỏi.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateExamPayload($request);

        $exam = DB::transaction(function () use ($validated): Exam {
            $exam = Exam::create([
                'title' => $validated['title'],
                'duration_minutes' => $validated['duration_minutes'],
                'pass_score' => $validated['pass_score'],
            ]);

            $exam->questions()->createMany($validated['questions']);

            return $exam;
        });

        return redirect()
            ->route('admin.exams.show', $exam)
            ->with('success', "Đã xuất bản đề thi \"{$exam->title}\" với ".count($validated['questions']).' câu hỏi.');
    }

    /**
     * Xem chi tiết đề thi và các câu hỏi.
     */
    public function show(Exam $exam): View
    {
        $exam->load([
            'questions' => fn ($query) => $query->orderBy('id'),
        ])->loadCount('results');

        return view('admin.exams.show', [
            'exam' => $exam,
        ]);
    }

    /**
     * Hiển thị trang chỉnh sửa đề thi và câu hỏi.
     */
    public function edit(Exam $exam): View
    {
        $exam->load([
            'questions' => fn ($query) => $query->orderBy('id'),
        ]);

        return view('admin.exams.edit', [
            'exam' => $exam,
        ]);
    }

    /**
     * Cập nhật đề thi và đồng bộ danh sách câu hỏi.
     */
    public function update(Request $request, Exam $exam): RedirectResponse
    {
        $validated = $this->validateExamPayload($request);

        DB::transaction(function () use ($exam, $validated): void {
            $exam->update([
                'title' => $validated['title'],
                'duration_minutes' => $validated['duration_minutes'],
                'pass_score' => $validated['pass_score'],
            ]);

            $exam->questions()->delete();
            $exam->questions()->createMany($validated['questions']);
        });

        return redirect()
            ->route('admin.exams.show', $exam)
            ->with('success', "Đã cập nhật đề thi \"{$exam->title}\".");
    }

    /**
     * Xóa đề thi thử N5.
     */
    public function destroy(Exam $exam): RedirectResponse
    {
        $title = $exam->title;
        $exam->delete();

        return redirect()
            ->route('admin.exams.index')
            ->with('success', "Đã xóa đề thi \"{$title}\".");
    }

    /**
     * @return array<string, mixed>
     */
    private function validateExamPayload(Request $request): array
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'duration_minutes' => ['required', 'integer', 'min:1', 'max:180'],
            'pass_score' => ['required', 'integer', 'min:1', 'max:100'],
            'questions' => ['required', 'array', 'min:1'],
            'questions.*.mondai_type' => ['nullable', 'string', 'max:255'],
            'questions.*.question_text' => ['required', 'string'],
            'questions.*.option_a' => ['required', 'string', 'max:255'],
            'questions.*.option_b' => ['required', 'string', 'max:255'],
            'questions.*.option_c' => ['required', 'string', 'max:255'],
            'questions.*.option_d' => ['required', 'string', 'max:255'],
            'questions.*.correct_answer' => ['required', 'string', 'in:A,B,C,D'],
            'questions.*.explanation' => ['nullable', 'string'],
        ], [
            'title.required' => 'Vui lòng nhập tên đề thi.',
            'duration_minutes.required' => 'Vui lòng nhập thời gian làm bài.',
            'duration_minutes.min' => 'Thời gian làm bài tối thiểu là 1 phút.',
            'pass_score.required' => 'Vui lòng nhập điểm đạt (%).',
            'pass_score.min' => 'Điểm đạt phải từ 1% đến 100%.',
            'pass_score.max' => 'Điểm đạt phải từ 1% đến 100%.',
            'questions.required' => 'Đề thi phải có ít nhất 1 câu hỏi.',
            'questions.min' => 'Đề thi phải có ít nhất 1 câu hỏi.',
            'questions.*.question_text.required' => 'Nội dung câu hỏi không được để trống.',
            'questions.*.option_a.required' => 'Đáp án A không được để trống.',
            'questions.*.option_b.required' => 'Đáp án B không được để trống.',
            'questions.*.option_c.required' => 'Đáp án C không được để trống.',
            'questions.*.option_d.required' => 'Đáp án D không được để trống.',
            'questions.*.correct_answer.in' => 'Đáp án đúng phải là A, B, C hoặc D.',
        ]);

        $validated['questions'] = array_values(array_map(fn (array $q): array => [
            'mondai_type' => $q['mondai_type'] ?? null,
            'question_text' => $q['question_text'],
            'option_a' => $q['option_a'],
            'option_b' => $q['option_b'],
            'option_c' => $q['option_c'],
            'option_d' => $q['option_d'],
            'correct_answer' => strtoupper($q['correct_answer']),
            'explanation' => $q['explanation'] ?? null,
        ], $validated['questions']));

        return $validated;
    }
}
