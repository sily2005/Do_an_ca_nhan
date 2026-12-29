<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Lesson;
use Illuminate\View\View;

class HomeController extends Controller
{
    /**
     * Hiển thị không gian học 25 bài Minna no Nihongo (mặc định mở Bài 1).
     */
    public function index(LessonController $lessonController): View
    {
        $firstLesson = Lesson::query()
            ->orderBy('lesson_number')
            ->firstOrFail();

        return $lessonController->show($firstLesson);
    }

    /**
     * Hiển thị trang Bảng chữ cái Hiragana & Katakana.
     */
    public function alphabet(): View
    {
        return view('user.alphabet');
    }
}
