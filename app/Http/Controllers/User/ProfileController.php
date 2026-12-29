<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Vocabulary;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class ProfileController extends Controller
{
    /**
     * Hiển thị trang Hồ sơ cá nhân, thống kê thành tích và biểu đồ tiến bộ học tập.
     */
    public function show(Request $request): View
    {
        $user = $request->user();

        $totalVocabularies = Vocabulary::query()->count();
        $starredCount = $user->starredVocabularies()->count();
        $masteredCount = max(0, $totalVocabularies - $starredCount);

        $examStats = $user->examResults()
            ->selectRaw('COUNT(*) as total_taken')
            ->selectRaw('COALESCE(MAX(score), 0) as highest_score')
            ->selectRaw('SUM(CASE WHEN is_passed = 1 THEN 1 ELSE 0 END) as passed_count')
            ->first();

        $totalExamsTaken = (int) ($examStats?->total_taken ?? 0);
        $highestScore = (int) ($examStats?->highest_score ?? 0);
        $passedExamsCount = (int) ($examStats?->passed_count ?? 0);
        $passRate = $totalExamsTaken > 0 ? round(($passedExamsCount / $totalExamsTaken) * 100, 1) : 0.0;

        $recentResults = $user->examResults()
            ->with('exam:id,title')
            ->latest('id')
            ->limit(10)
            ->get()
            ->reverse()
            ->values();

        $chartLabels = $recentResults->map(function ($result, int $index): string {
            $date = $result->created_at?->format('d/m') ?? '';

            return 'Lần '.($index + 1).($date !== '' ? " ({$date})" : '');
        })->all();

        $chartScores = $recentResults->pluck('score')->map(fn ($s): int => (int) $s)->all();
        $chartExamTitles = $recentResults->map(fn ($r): string => $r->exam?->title ?? 'Đề thi thử N5')->all();

        return view('user.profile', [
            'user' => $user,
            'totalVocabularies' => $totalVocabularies,
            'starredCount' => $starredCount,
            'masteredCount' => $masteredCount,
            'totalExamsTaken' => $totalExamsTaken,
            'highestScore' => $highestScore,
            'passedExamsCount' => $passedExamsCount,
            'passRate' => $passRate,
            'chartLabels' => $chartLabels,
            'chartScores' => $chartScores,
            'chartExamTitles' => $chartExamTitles,
        ]);
    }

    /**
     * Cập nhật tên hiển thị của học viên.
     */
    public function updateInfo(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
        ], [
            'name.required' => 'Vui lòng nhập họ và tên hiển thị.',
            'name.max' => 'Họ và tên không được vượt quá 255 ký tự.',
        ]);

        $request->user()->update([
            'name' => $validated['name'],
        ]);

        return redirect()
            ->route('profile.show')
            ->with('success', 'Đã cập nhật tên hiển thị thành công.');
    }

    /**
     * Đổi mật khẩu tài khoản (kiểm tra mật khẩu hiện tại và xác nhận mật khẩu mới).
     */
    public function updatePassword(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'current_password' => ['required', 'string', 'current_password'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'current_password.required' => 'Vui lòng nhập mật khẩu hiện tại.',
            'current_password.current_password' => 'Mật khẩu hiện tại không chính xác.',
            'password.required' => 'Vui lòng nhập mật khẩu mới.',
            'password.min' => 'Mật khẩu mới phải có ít nhất 8 ký tự.',
            'password.confirmed' => 'Xác nhận mật khẩu mới không khớp.',
        ]);

        $request->user()->update([
            'password' => Hash::make($validated['password']),
        ]);

        return redirect()
            ->route('profile.show')
            ->with('success', 'Đã đổi mật khẩu tài khoản thành công.');
    }
}
