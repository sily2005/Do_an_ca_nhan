<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Lesson;
use App\Models\Vocabulary;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LessonController extends Controller
{
    /**
     * Hiển thị không gian học tập chi tiết của một bài Minna no Nihongo.
     */
    public function show(Lesson $lesson): View
    {
        $lessons = Lesson::query()
            ->select(['id', 'lesson_number', 'title'])
            ->withCount(['vocabularies', 'grammars'])
            ->orderBy('lesson_number')
            ->get();

        $lesson->load([
            'vocabularies' => fn ($query) => $query->orderBy('id'),
            'grammars' => fn ($query) => $query->orderBy('id'),
        ]);

        $starredIds = auth()->user()
            ->starredVocabularies()
            ->pluck('vocabularies.id')
            ->all();

        $previousLesson = $lessons
            ->where('lesson_number', '<', $lesson->lesson_number)
            ->sortByDesc('lesson_number')
            ->first();

        $nextLesson = $lessons
            ->where('lesson_number', '>', $lesson->lesson_number)
            ->sortBy('lesson_number')
            ->first();

        $vocabItems = $lesson->vocabularies->map(fn (Vocabulary $vocab): array => [
            'id' => $vocab->id,
            'word' => $vocab->word,
            'reading' => $vocab->reading,
            'sino_vietnamese' => $vocab->sino_vietnamese,
            'meaning' => $vocab->meaning,
            'example' => $vocab->example,
            'starred' => in_array($vocab->id, $starredIds, true),
        ])->values()->all();

        return view('user.lessons.show', [
            'lessons' => $lessons,
            'lesson' => $lesson,
            'starredIds' => $starredIds,
            'vocabItems' => $vocabItems,
            'previousLesson' => $previousLesson,
            'nextLesson' => $nextLesson,
            'vocabEmbedUrl' => Lesson::youtubeEmbedUrl($lesson->vocab_youtube_url),
            'grammarEmbedUrl' => Lesson::youtubeEmbedUrl($lesson->grammar_youtube_url),
        ]);
    }

    /**
     * Đánh dấu sao hoặc bỏ đánh dấu sao từ vựng cho học viên hiện tại.
     */
    public function toggleStar(Vocabulary $vocabulary): JsonResponse
    {
        $user = auth()->user();
        $result = $user->starredVocabularies()->toggle($vocabulary->id);
        $isStarred = count($result['attached']) > 0;

        return response()->json([
            'starred' => $isStarred,
            'vocabulary_id' => $vocabulary->id,
            'starred_count' => $user->starredVocabularies()->count(),
            'message' => $isStarred
                ? 'Đã thêm vào Từ vựng chưa nhớ.'
                : 'Đã bỏ khỏi Từ vựng chưa nhớ.',
        ]);
    }

    /**
     * Hiển thị danh sách từ vựng chưa nhớ (đã gắn sao) của học viên.
     */
    public function starred(Request $request): View
    {
        $selectedLessonId = $request->integer('lesson_id') ?: null;

        $lessons = Lesson::query()
            ->select(['id', 'lesson_number', 'title'])
            ->orderBy('lesson_number')
            ->get();

        $vocabularies = auth()->user()
            ->starredVocabularies()
            ->with('lesson:id,lesson_number,title')
            ->when($selectedLessonId, fn ($query) => $query->where('vocabularies.lesson_id', $selectedLessonId))
            ->orderBy('vocabularies.lesson_id')
            ->orderBy('vocabularies.id')
            ->get();

        $vocabItems = $vocabularies->map(fn (Vocabulary $vocab): array => [
            'id' => $vocab->id,
            'lesson_id' => $vocab->lesson_id,
            'lesson_number' => $vocab->lesson?->lesson_number,
            'lesson_title' => $vocab->lesson?->title,
            'word' => $vocab->word,
            'reading' => $vocab->reading,
            'sino_vietnamese' => $vocab->sino_vietnamese,
            'meaning' => $vocab->meaning,
            'example' => $vocab->example,
            'starred' => true,
        ])->values()->all();

        return view('user.starred', [
            'lessons' => $lessons,
            'vocabularies' => $vocabularies,
            'vocabItems' => $vocabItems,
            'selectedLessonId' => $selectedLessonId,
        ]);
    }
}
