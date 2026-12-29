<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Grammar;
use App\Models\Lesson;
use App\Models\Vocabulary;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class LessonController extends Controller
{
    /**
     * Hiển thị danh sách các bài học Minna no Nihongo N5.
     */
    public function index(): View
    {
        $lessons = Lesson::query()
            ->withCount(['vocabularies', 'grammars'])
            ->orderBy('lesson_number')
            ->get();

        return view('admin.lessons.index', [
            'lessons' => $lessons,
        ]);
    }

    /**
     * Tạo bài học mới.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateLesson($request);

        Lesson::create($validated);

        return redirect()
            ->route('admin.lessons.index')
            ->with('success', "Đã thêm Bài {$validated['lesson_number']}: {$validated['title']}.");
    }

    /**
     * Hiển thị chi tiết bài học để CRUD từ vựng và mẫu ngữ pháp.
     */
    public function show(Lesson $lesson): View
    {
        $lesson->load([
            'vocabularies' => fn ($query) => $query->orderBy('id'),
            'grammars' => fn ($query) => $query->orderBy('id'),
        ]);

        return view('admin.lessons.show', [
            'lesson' => $lesson,
        ]);
    }

    /**
     * Cập nhật thông tin bài học và link video YouTube.
     */
    public function update(Request $request, Lesson $lesson): RedirectResponse
    {
        $validated = $this->validateLesson($request, $lesson);

        $lesson->update($validated);

        return back()->with('success', "Đã cập nhật Bài {$lesson->lesson_number}: {$lesson->title}.");
    }

    /**
     * Xóa bài học.
     */
    public function destroy(Lesson $lesson): RedirectResponse
    {
        $label = "Bài {$lesson->lesson_number}: {$lesson->title}";
        $lesson->delete();

        return redirect()
            ->route('admin.lessons.index')
            ->with('success', "Đã xóa {$label}.");
    }

    /**
     * Thêm từ vựng mới vào bài học.
     */
    public function storeVocabulary(Request $request, Lesson $lesson): RedirectResponse
    {
        $validated = $this->validateVocabulary($request);

        $lesson->vocabularies()->create($validated);

        return back()->with('success', "Đã thêm từ vựng \"{$validated['word']}\".");
    }

    /**
     * Cập nhật từ vựng.
     */
    public function updateVocabulary(Request $request, Vocabulary $vocabulary): RedirectResponse
    {
        $validated = $this->validateVocabulary($request);

        $vocabulary->update($validated);

        return back()->with('success', "Đã cập nhật từ vựng \"{$vocabulary->word}\".");
    }

    /**
     * Xóa từ vựng.
     */
    public function destroyVocabulary(Vocabulary $vocabulary): RedirectResponse
    {
        $word = $vocabulary->word;
        $vocabulary->delete();

        return back()->with('success', "Đã xóa từ vựng \"{$word}\".");
    }

    /**
     * Thêm mẫu ngữ pháp mới vào bài học.
     */
    public function storeGrammar(Request $request, Lesson $lesson): RedirectResponse
    {
        $validated = $this->validateGrammar($request);

        $lesson->grammars()->create($validated);

        return back()->with('success', "Đã thêm mẫu ngữ pháp \"{$validated['pattern']}\".");
    }

    /**
     * Cập nhật mẫu ngữ pháp.
     */
    public function updateGrammar(Request $request, Grammar $grammar): RedirectResponse
    {
        $validated = $this->validateGrammar($request);

        $grammar->update($validated);

        return back()->with('success', "Đã cập nhật mẫu ngữ pháp \"{$grammar->pattern}\".");
    }

    /**
     * Xóa mẫu ngữ pháp.
     */
    public function destroyGrammar(Grammar $grammar): RedirectResponse
    {
        $pattern = $grammar->pattern;
        $grammar->delete();

        return back()->with('success', "Đã xóa mẫu ngữ pháp \"{$pattern}\".");
    }

    /**
     * @return array<string, mixed>
     */
    private function validateLesson(Request $request, ?Lesson $lesson = null): array
    {
        return $request->validate([
            'lesson_number' => [
                'required',
                'integer',
                'min:1',
                'max:255',
                Rule::unique('lessons', 'lesson_number')->ignore($lesson?->id),
            ],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'vocab_youtube_url' => ['nullable', 'url', 'max:255'],
            'grammar_youtube_url' => ['nullable', 'url', 'max:255'],
        ], [
            'lesson_number.required' => 'Vui lòng nhập số bài học.',
            'lesson_number.integer' => 'Số bài học phải là số nguyên.',
            'lesson_number.unique' => 'Số bài học này đã tồn tại.',
            'title.required' => 'Vui lòng nhập tiêu đề bài học.',
            'vocab_youtube_url.url' => 'Link YouTube từ vựng phải là một URL hợp lệ.',
            'grammar_youtube_url.url' => 'Link YouTube ngữ pháp phải là một URL hợp lệ.',
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    private function validateVocabulary(Request $request): array
    {
        return $request->validate([
            'word' => ['required', 'string', 'max:255'],
            'reading' => ['required', 'string', 'max:255'],
            'sino_vietnamese' => ['nullable', 'string', 'max:255'],
            'meaning' => ['required', 'string', 'max:255'],
            'example' => ['nullable', 'string'],
        ], [
            'word.required' => 'Vui lòng nhập từ tiếng Nhật.',
            'reading.required' => 'Vui lòng nhập cách đọc (Hiragana/Katakana).',
            'meaning.required' => 'Vui lòng nhập nghĩa tiếng Việt.',
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    private function validateGrammar(Request $request): array
    {
        return $request->validate([
            'pattern' => ['required', 'string', 'max:255'],
            'connection' => ['nullable', 'string', 'max:255'],
            'meaning' => ['required', 'string'],
            'usage_notes' => ['nullable', 'string'],
            'examples' => ['nullable', 'string'],
        ], [
            'pattern.required' => 'Vui lòng nhập mẫu ngữ pháp.',
            'meaning.required' => 'Vui lòng nhập ý nghĩa mẫu ngữ pháp.',
        ]);
    }
}
